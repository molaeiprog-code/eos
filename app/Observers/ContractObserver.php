<?php

namespace App\Observers;

use App\Models\Contract;
use App\Models\Customer;
use App\Enums\ContractStatus;

class ContractObserver
{
    /**
     * Handle the Contract "created" event.
     */
    public function created(Contract $contract): void
    {
        $this->updateCustomerContractStatus($contract->customer_id);
    }

    /**
     * Handle the Contract "updated" event.
     */
    public function updated(Contract $contract): void
    {
        // اگر customer_id تغییر کرده باشد
        if ($contract->isDirty('customer_id')) {
            // بروزرسانی مشتری قدیم
            $oldCustomerId = $contract->getOriginal('customer_id');
            if ($oldCustomerId) {
                $this->updateCustomerContractStatus($oldCustomerId);
            }

            // بروزرسانی مشتری جدید
            $this->updateCustomerContractStatus($contract->customer_id);
        } else {
            // فقط مشتری فعلی را بروزرسانی کن
            $this->updateCustomerContractStatus($contract->customer_id);
        }
    }

    /**
     * Handle the Contract "deleted" event.
     */
    public function deleted(Contract $contract): void
    {
        $this->updateCustomerContractStatus($contract->customer_id);
    }

    /**
     * Handle the Contract "restored" event.
     */
    public function restored(Contract $contract): void
    {
        $this->updateCustomerContractStatus($contract->customer_id);
    }

    /**
     * Handle the Contract "force deleted" event.
     */
    public function forceDeleted(Contract $contract): void
    {
        $this->updateCustomerContractStatus($contract->customer_id);
    }

    /**
     * بروزرسانی وضعیت قرارداد مشتری
     */
    private function updateCustomerContractStatus(int $customerId): void
    {
        $hasActiveContract = Contract::where('customer_id', $customerId)
            ->where('status', ContractStatus::ACTIVE->value)
            ->whereNull('deleted_at')
            ->exists();

        Customer::where('id', $customerId)->update([
            'has_active_contract' => $hasActiveContract,
            'last_contract_update' => now()
        ]);
    }
}
