<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ContractStatus;

class RenewContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('renew_contracts');
    }

    public function rules(): array
    {
        return [
            'contract_type_id' => ['required', 'exists:contract_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'payment_period' => ['required', 'in:monthly,quarterly,yearly,one_time'],
            'renewal_notice_days' => ['nullable', 'integer', 'min:1', 'max:90'],
            'included_services' => ['nullable', 'array'],
            'terms' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'auto_renewal' => ['nullable', 'boolean']
        ];
    }
}
