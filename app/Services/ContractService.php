<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Customer;
use App\Models\ContractType;
use App\Enums\ContractStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContractService
{
    /**
     * ایجاد قرارداد جدید
     */
    public function createContract(array $data): Contract
    {
        return DB::transaction(function () use ($data) {
            $contractNumber = $this->generateContractNumber();

            $contract = Contract::create([
                'customer_id' => $data['customer_id'],
                'contract_type_id' => $data['contract_type_id'],
                'contract_number' => $contractNumber,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'monthly_amount' => $data['monthly_amount'] ?? 0,
                'total_amount' => $data['total_amount'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => ContractStatus::PENDING,
                'payment_period' => $data['payment_period'],
                'renewal_notice_days' => $data['renewal_notice_days'] ?? 30,
                'included_services' => $data['included_services'] ?? null,
                'terms' => $data['terms'] ?? null,
                'notes' => $data['notes'] ?? null,
                'auto_renewal' => $data['auto_renewal'] ?? false
            ]);

            // اگر قرارداد فعال است، بروزرسانی وضعیت مشتری
            if ($contract->status === ContractStatus::ACTIVE) {
                $this->updateCustomerContractStatus($contract->customer, true);
            }

            return $contract;
        });
    }

    /**
     * تمدید قرارداد
     */
    public function renewContract(Contract $contract, array $data): Contract
    {
        return DB::transaction(function () use ($contract, $data) {
            // بستن قرارداد قبلی
            $contract->update([
                'status' => ContractStatus::EXPIRED,
                'terminated_at' => now()
            ]);

            // ایجاد قرارداد جدید
            $newContract = $this->createContract(array_merge(
                $contract->toArray(),
                $data,
                [
                    'customer_id' => $contract->customer_id,
                    'contract_type_id' => $data['contract_type_id'] ?? $contract->contract_type_id,
                    'start_date' => $data['start_date'] ?? $contract->end_date->addDay(),
                    'end_date' => $data['end_date'] ?? $contract->end_date->addYear(),
                    'last_renewal_at' => now()
                ]
            ));

            // بروزرسانی تاریخ آخرین تمدید در قرارداد قبلی
            $contract->update(['last_renewal_at' => now()]);

            return $newContract;
        });
    }

    /**
     * فسخ قرارداد
     */
    public function terminateContract(Contract $contract, string $reason, int $terminatedById): bool
    {
        return DB::transaction(function () use ($contract, $reason, $terminatedById) {
            $contract->update([
                'status' => ContractStatus::TERMINATED,
                'terminated_at' => now(),
                'terminated_by' => $terminatedById,
                'termination_reason' => $reason
            ]);

            // بررسی آیا مشتری قرارداد فعال دیگری دارد
            $hasOtherActiveContract = $contract->customer->contracts()
                ->where('id', '!=', $contract->id)
                ->where('status', ContractStatus::ACTIVE)
                ->exists();

            // بروزرسانی وضعیت مشتری
            $this->updateCustomerContractStatus($contract->customer, $hasOtherActiveContract);

            return true;
        });
    }

    /**
     * تولید شماره قرارداد
     */
    private function generateContractNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $random = Str::upper(Str::random(6));

        return "CONTRACT-{$year}{$month}-{$random}";
    }

    /**
     * بروزرسانی وضعیت قراردادی مشتری
     */
    private function updateCustomerContractStatus(Customer $customer, bool $hasActiveContract): void
    {
        $customer->update([
            'has_active_contract' => $hasActiveContract,
            'last_contract_update' => now()
        ]);
    }

    /**
     * دریافت قراردادهای در حال اتمام
     */
    public function getExpiringContracts(int $days = 30): array
    {
        return Contract::active()
            ->expiringSoon($days)
            ->with(['customer', 'contractType'])
            ->get()
            ->map(function ($contract) {
                return [
                    'contract' => $contract,
                    'customer' => $contract->customer,
                    'days_remaining' => $contract->days_remaining,
                    'requires_renewal' => $contract->canRenew()
                ];
            })
            ->toArray();
    }

    /**
     * محاسبه درآمد پیش‌بینی شده از قراردادها
     */
    public function calculateProjectedRevenue(array $filters = []): array
    {
        $query = Contract::active();

        if (isset($filters['start_date'])) {
            $query->where('start_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('end_date', '<=', $filters['end_date']);
        }

        $contracts = $query->get();

        $monthlyRevenue = $contracts->sum('monthly_amount');
        $totalContractValue = $contracts->sum('total_amount');

        $revenueByType = $contracts->groupBy('contractType.name')
            ->map(function ($contracts, $type) {
                return [
                    'type' => $type,
                    'count' => $contracts->count(),
                    'monthly_revenue' => $contracts->sum('monthly_amount'),
                    'total_value' => $contracts->sum('total_amount')
                ];
            })
            ->values();

        return [
            'total_contracts' => $contracts->count(),
            'monthly_revenue' => $monthlyRevenue,
            'total_contract_value' => $totalContractValue,
            'revenue_by_type' => $revenueByType,
            'average_contract_value' => $contracts->avg('total_amount'),
            'average_contract_duration' => $contracts->avg(function ($contract) {
                return $contract->start_date->diffInDays($contract->end_date);
            })
        ];
    }
}
