<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Device;
use App\Models\Interaction;
use App\Models\Document;
use App\Enums\InteractionType;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CustomerService
{
    /**
     * افزودن تعامل جدید برای مشتری
     */
    public function addInteraction(Customer $customer, array $data, ?int $userId = null): Interaction
    {
        return DB::transaction(function () use ($customer, $data, $userId) {
            $interaction = Interaction::create([
                'customer_id' => $customer->id,
                'user_id' => $userId,
                'type' => $data['type'],
                'subject' => $data['subject'],
                'content' => $data['content'],
                'metadata' => $data['metadata'] ?? null,
                'interaction_date' => now()
            ]);

            // بروزرسانی تاریخ آخرین تعامل مشتری
            $customer->touch();

            return $interaction;
        });
    }

    /**
     * آپلود مدرک برای مشتری
     */
    public function uploadDocument(Customer $customer, array $data, ?int $userId = null): Document
    {
        return DB::transaction(function () use ($customer, $data, $userId) {
            /** @var UploadedFile $file */
            $file = $data['file'];

            $path = $file->store('documents/customers/' . $customer->id, 'public');

            $document = Document::create([
                'documentable_type' => Customer::class,
                'documentable_id' => $customer->id,
                'user_id' => $userId,
                'title' => $data['title'],
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
                'is_public' => $data['is_public'] ?? false,
                'expiry_date' => $data['expiry_date'] ?? null
            ]);

            return $document;
        });
    }

    /**
     * حذف مدرک
     */
    public function deleteDocument(Document $document): bool
    {
        return DB::transaction(function () use ($document) {
            // حذف فایل از storage
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            return $document->delete();
        });
    }

    /**
     * دریافت خلاصه وضعیت پرداخت مشتری
     */
    public function getPaymentSummary(Customer $customer): array
    {
        $totalPaid = $customer->payments()->sum('amount');
        $totalInvoiced = $customer->invoices()->sum('total_amount');
        $totalDue = $customer->invoices()->where('status', 'unpaid')->sum('total_amount');

        return [
            'total_paid' => $totalPaid,
            'total_invoiced' => $totalInvoiced,
            'total_due' => $totalDue,
            'payment_progress' => $totalInvoiced > 0 ? ($totalPaid / $totalInvoiced) * 100 : 0,
            'last_payment_date' => $customer->payments()->latest()->first()?->created_at,
            'last_payment_amount' => $customer->payments()->latest()->first()?->amount
        ];
    }

    /**
     * دریافت مشتریان با قراردادهای در حال اتمام
     */
    public function getCustomersWithExpiringContracts(int $days = 30): array
    {
        return Customer::whereHas('contracts', function ($query) use ($days) {
            $query->active()->expiringSoon($days);
        })
            ->with(['contracts' => function ($query) use ($days) {
                $query->active()->expiringSoon($days);
            }])
            ->get()
            ->map(function ($customer) {
                return [
                    'customer' => $customer,
                    'expiring_contracts' => $customer->contracts,
                    'days_until_expiry' => $customer->contracts->min('days_remaining')
                ];
            })
            ->toArray();
    }

    /**
     * دریافت دستگاه‌های نیاز به تعمیر
     */
    public function getDevicesNeedingMaintenance(): array
    {
        return Device::needsMaintenance()
            ->with('customer')
            ->get()
            ->groupBy('customer_id')
            ->map(function ($devices, $customerId) {
                return [
                    'customer' => $devices->first()->customer,
                    'devices' => $devices,
                    'count' => $devices->count()
                ];
            })
            ->values()
            ->toArray();
    }
}
