<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreContractTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create_contract_types');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:contract_types,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'features' => ['nullable', 'array'],
            'default_duration_days' => ['required', 'integer', 'min:30', 'max:3650'],
            'default_amount' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0']
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'این نام قبلاً استفاده شده است.',
            'default_duration_days.min' => 'مدت قرارداد باید حداقل 30 روز باشد.',
            'default_duration_days.max' => 'مدت قرارداد نمی‌تواند بیشتر از 10 سال باشد.'
        ];
    }
}
