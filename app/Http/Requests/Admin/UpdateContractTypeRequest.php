<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContractTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update_contract_types');
    }

    public function rules(): array
    {
        $contractTypeId = $this->route('contract_type')->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('contract_types', 'name')->ignore($contractTypeId)
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'features' => ['nullable', 'array'],
            'default_duration_days' => ['required', 'integer', 'min:30', 'max:3650'],
            'default_amount' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0']
        ];
    }
}
