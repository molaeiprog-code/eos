<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ContractStatus;
use App\Enums\PaymentPeriod;

class UpdateContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update_contracts');
    }

    public function rules(): array
    {
        $contractId = $this->route('contract')->id;

        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'contract_type_id' => ['required', 'exists:contract_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'monthly_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'in:' . implode(',', ContractStatus::values())],
            'payment_period' => ['required', 'in:' . implode(',', PaymentPeriod::values())],
            'renewal_notice_days' => ['nullable', 'integer', 'min:1', 'max:90'],
            'included_services' => ['nullable', 'array'],
            'terms' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'auto_renewal' => ['nullable', 'boolean']
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->start_date && $this->end_date) {
                $start = \Carbon\Carbon::parse($this->start_date);
                $end = \Carbon\Carbon::parse($this->end_date);

                if ($end->diffInDays($start) < 30) {
                    $validator->errors()->add(
                        'end_date',
                        'مدت قرارداد باید حداقل 30 روز باشد.'
                    );
                }
            }
        });
    }
}
