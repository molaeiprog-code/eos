<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Customer;
use App\Models\DeviceModel;
use App\Models\MaintenanceRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeviceService
{
    /**
     * ایجاد دستگاه جدید
     */
    public function createDevice(array $data): Device
    {
        return DB::transaction(function () use ($data) {
            $device = Device::create($data);

            // ایجاد رکورد تعمیر اولیه
            if ($device->installation_date) {
                MaintenanceRecord::create([
                    'device_id' => $device->id,
                    'maintenance_date' => $device->installation_date,
                    'type' => 'installation',
                    'description' => 'نصب اولیه دستگاه',
                    'technician_id' => auth()->id(),
                    'cost' => 0,
                    'notes' => 'دستگاه با موفقیت نصب شد.'
                ]);
            }

            // ارسال نوتیفیکیشن به کارشناس مسئول
            if ($device->customer->technician) {
                \App\Models\Notification::createForUser(
                    $device->customer->technician->id,
                    'دستگاه جدید نصب شد',
                    "دستگاه {$device->name} برای مشتری {$device->customer->company_name} نصب شد.",
                    \App\Models\Notification::TYPE_SYSTEM,
                    ['action_url' => route('admin.devices.show', $device)]
                );
            }

            return $device;
        });
    }

    /**
     * بروزرسانی دستگاه
     */
    public function updateDevice(Device $device, array $data): bool
    {
        return DB::transaction(function () use ($device, $data) {
            $oldStatus = $device->status;

            $updated = $device->update($data);

            // اگر وضعیت تغییر کرد
            if ($updated && $oldStatus !== $device->status) {
                $this->logStatusChange($device, $oldStatus, $device->status);

                // ارسال نوتیفیکیشن برای تغییرات مهم
                if (in_array($device->status, ['defective', 'maintenance'])) {
                    $this->notifyTechnicianAboutDeviceStatus($device);
                }
            }

            return $updated;
        });
    }

    /**
     * حذف دستگاه
     */
    public function deleteDevice(Device $device): bool
    {
        return DB::transaction(function () use ($device) {
            // حذف مدارک مرتبط
            $device->documents()->delete();

            // حذف تاریخچه تعمیرات
            $device->maintenanceRecords()->delete();

            return $device->delete();
        });
    }

    /**
     * ثبت سرویس تعمیرات
     */
    public function logMaintenance(Device $device, array $data): MaintenanceRecord
    {
        return DB::transaction(function () use ($device, $data) {
            $record = MaintenanceRecord::create(array_merge($data, [
                'device_id' => $device->id,
                'technician_id' => $data['technician_id'] ?? auth()->id()
            ]));

            // بروزرسانی اطلاعات دستگاه
            $device->update([
                'last_maintenance_date' => $record->maintenance_date,
                'next_maintenance_date' => $record->next_maintenance_date,
                'status' => $record->status_after ?? 'active'
            ]);

            // ارسال نوتیفیکیشن
            $this->notifyMaintenanceCompleted($device, $record);

            return $record;
        });
    }

    /**
     * دریافت دستگاه‌های نیاز به تعمیر
     */
    public function getDevicesNeedingMaintenance($daysThreshold = 7): array
    {
        return Device::with('customer')
            ->where('status', 'active')
            ->whereNotNull('next_maintenance_date')
            ->where('next_maintenance_date', '<=', now()->addDays($daysThreshold))
            ->orderBy('next_maintenance_date')
            ->get()
            ->map(function ($device) {
                return [
                    'device' => $device,
                    'days_until_maintenance' => now()->diffInDays($device->next_maintenance_date, false),
                    'customer' => $device->customer,
                    'technician' => $device->customer->technician
                ];
            })
            ->toArray();
    }

    /**
     * دریافت دستگاه‌های تحت گارانتی
     */
    public function getDevicesUnderWarranty(): array
    {
        return Device::with('customer')
            ->whereNotNull('warranty_expiry')
            ->where('warranty_expiry', '>', now())
            ->orderBy('warranty_expiry')
            ->get()
            ->map(function ($device) {
                return [
                    'device' => $device,
                    'days_until_warranty_expiry' => now()->diffInDays($device->warranty_expiry, false),
                    'customer' => $device->customer
                ];
            })
            ->toArray();
    }

    /**
     * گزارش آماری دستگاه‌ها
     */
    public function getDeviceStatistics(): array
    {
        $totalDevices = Device::count();
        $activeDevices = Device::where('status', 'active')->count();
        $needingMaintenance = Device::needsMaintenance()->count();
        $underWarranty = Device::underWarranty()->count();
        $defectiveDevices = Device::where('status', 'defective')->count();

        // توزیع بر اساس نوع
        $byType = Device::groupBy('type')
            ->selectRaw('type, count(*) as count')
            ->get()
            ->pluck('count', 'type')
            ->toArray();

        // توزیع بر اساس مدل
        $byModel = Device::with('deviceModel')
            ->selectRaw('device_model_id, count(*) as count')
            ->groupBy('device_model_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->deviceModel->name ?? 'نامشخص' => $item->count];
            })
            ->toArray();

        // میانگین عمر دستگاه‌ها
        $averageAge = Device::whereNotNull('installation_date')
            ->selectRaw('AVG(DATEDIFF(NOW(), installation_date)) as avg_days')
            ->first()
            ->avg_days ?? 0;

        return [
            'total_devices' => $totalDevices,
            'active_devices' => $activeDevices,
            'inactive_devices' => $totalDevices - $activeDevices,
            'needing_maintenance' => $needingMaintenance,
            'under_warranty' => $underWarranty,
            'defective_devices' => $defectiveDevices,
            'by_type' => $byType,
            'by_model' => $byModel,
            'average_age_days' => round($averageAge),
            'maintenance_rate' => $totalDevices > 0 ?
                round(($needingMaintenance / $totalDevices) * 100, 1) : 0,
            'warranty_coverage' => $totalDevices > 0 ?
                round(($underWarranty / $totalDevices) * 100, 1) : 0
        ];
    }

    /**
     * برنامه‌ریزی سرویس دوره‌ای
     */
    public function schedulePeriodicMaintenance(Device $device, int $monthsInterval = 6): bool
    {
        $nextDate = now()->addMonths($monthsInterval);

        return $device->update([
            'last_maintenance_date' => now(),
            'next_maintenance_date' => $nextDate,
            'status' => 'active'
        ]);
    }

    /**
     * ثبت تغییر وضعیت
     */
    private function logStatusChange(Device $device, string $oldStatus, string $newStatus): void
    {
        \App\Models\Interaction::create([
            'customer_id' => $device->customer_id,
            'type' => 'note',
            'subject' => 'تغییر وضعیت دستگاه',
            'content' => "وضعیت دستگاه {$device->name} از {$this->getStatusLabel($oldStatus)} به {$this->getStatusLabel($newStatus)} تغییر یافت.",
            'user_id' => auth()->id(),
            'interaction_date' => now()
        ]);
    }

    /**
     * ارسال نوتیفیکیشن تغییر وضعیت
     */
    private function notifyTechnicianAboutDeviceStatus(Device $device): void
    {
        if ($device->customer->technician) {
            $statusLabel = $device->status_label;

            \App\Models\Notification::createForUser(
                $device->customer->technician->id,
                "تغییر وضعیت دستگاه - {$statusLabel}",
                "دستگاه {$device->name} مشتری {$device->customer->company_name} به وضعیت {$statusLabel} تغییر کرد.",
                \App\Models\Notification::TYPE_WARNING,
                [
                    'action_url' => route('admin.devices.show', $device),
                    'device_id' => $device->id,
                    'status' => $device->status
                ],
                \App\Models\Notification::PRIORITY_HIGH
            );
        }
    }

    /**
     * ارسال نوتیفیکیشن تکمیل تعمیر
     */
    private function notifyMaintenanceCompleted(Device $device, MaintenanceRecord $record): void
    {
        $technicians = User::where('role', 'technician')->active()->get();

        foreach ($technicians as $technician) {
            \App\Models\Notification::createForUser(
                $technician->id,
                'تعمیر دستگاه تکمیل شد',
                "تعمیر دستگاه {$device->name} برای مشتری {$device->customer->company_name} تکمیل شد.",
                \App\Models\Notification::TYPE_SYSTEM,
                [
                    'action_url' => route('admin.devices.show', $device),
                    'record_id' => $record->id,
                    'cost' => $record->cost
                ]
            );
        }

        // اطلاع به مشتری
        if ($device->customer->user) {
            \App\Models\Notification::createForUser(
                $device->customer->user->id,
                'سرویس دستگاه تکمیل شد',
                "سرویس دستگاه {$device->name} شما تکمیل شد. هزینه: " . number_format($record->cost) . " تومان",
                \App\Models\Notification::TYPE_SYSTEM,
                ['action_url' => route('customer.devices.show', $device)]
            );
        }
    }

    /**
     * دریافت برچسب وضعیت
     */
    private function getStatusLabel(string $status): string
    {
        $labels = [
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'maintenance' => 'در حال تعمیر',
            'defective' => 'خراب',
            'retired' => 'از رده خارج'
        ];

        return $labels[$status] ?? $status;
    }

    /**
     * بررسی تاریخ گارانتی دستگاه
     */
    public function checkWarrantyExpiry(Device $device): array
    {
        if (!$device->warranty_expiry) {
            return [
                'under_warranty' => false,
                'days_remaining' => 0,
                'status' => 'no_warranty'
            ];
        }

        $daysRemaining = now()->diffInDays($device->warranty_expiry, false);
        $underWarranty = $daysRemaining > 0;

        $status = $underWarranty ?
            ($daysRemaining <= 30 ? 'expiring_soon' : 'active') :
            'expired';

        return [
            'under_warranty' => $underWarranty,
            'days_remaining' => $daysRemaining,
            'expiry_date' => $device->warranty_expiry,
            'status' => $status
        ];
    }

    /**
     * گرفتن تاریخچه کامل دستگاه
     */
    public function getDeviceHistory(Device $device): array
    {
        $history = [];

        // تاریخ نصب
        if ($device->installation_date) {
            $history[] = [
                'date' => $device->installation_date,
                'event' => 'نصب دستگاه',
                'description' => 'دستگاه برای اولین بار نصب شد.',
                'type' => 'installation'
            ];
        }

        // تاریخچه تعمیرات
        $maintenanceRecords = $device->maintenanceRecords()
            ->orderBy('maintenance_date', 'desc')
            ->get();

        foreach ($maintenanceRecords as $record) {
            $history[] = [
                'date' => $record->maintenance_date,
                'event' => 'سرویس و تعمیر',
                'description' => $record->description,
                'type' => 'maintenance',
                'cost' => $record->cost,
                'technician' => $record->technician->name ?? null
            ];
        }

        // تغییرات وضعیت از تعاملات
        $statusChanges = \App\Models\Interaction::where('customer_id', $device->customer_id)
            ->where('content', 'like', "%{$device->name}%")
            ->where('content', 'like', '%وضعیت%')
            ->orderBy('interaction_date', 'desc')
            ->get();

        foreach ($statusChanges as $change) {
            $history[] = [
                'date' => $change->interaction_date,
                'event' => 'تغییر وضعیت',
                'description' => $change->content,
                'type' => 'status_change',
                'user' => $change->user->name ?? null
            ];
        }

        // مرتب‌سازی بر اساس تاریخ
        usort($history, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return $history;
    }
}
