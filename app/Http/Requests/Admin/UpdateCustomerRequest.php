<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update_customers');
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')->id;

        return [
            'user_id' => ['required', 'exists:users,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'technician_id' => ['nullable', 'exists:users,id'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'regex:/^09[0-9]{9}$/',
                Rule::unique('customers', 'phone')->ignore($customerId)
            ],
            'national_code' => [
                'nullable',
                'string',
                'regex:/^[0-9]{10}$/',
                Rule::unique('customers', 'national_code')->ignore($customerId)
            ],
            'address' => ['nullable', 'string', 'max:1000'],
            'postal_code' => ['nullable', 'string', 'regex:/^[0-9]{10}$/'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'credit_balance' => ['nullable', 'numeric', 'min:0'],
            'total_debt' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000']
        ];
    }
}
