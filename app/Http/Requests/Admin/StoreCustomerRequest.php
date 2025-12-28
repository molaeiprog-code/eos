<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create_customers');
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'technician_id' => ['nullable', 'exists:users,id'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:customers,phone'],
            'national_code' => ['nullable', 'string', 'regex:/^[0-9]{10}$/', 'unique:customers,national_code'],
            'address' => ['nullable', 'string', 'max:1000'],
            'postal_code' => ['nullable', 'string', 'regex:/^[0-9]{10}$/'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'credit_balance' => ['nullable', 'numeric', 'min:0'],
            'total_debt' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000']
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'شماره تلفن الزامی است.',
            'phone.regex' => 'فرمت شماره تلفن صحیح نیست (مثال: 09123456789).',
            'phone.unique' => 'این شماره تلفن قبلاً ثبت شده است.',
            'national_code.regex' => 'کد ملی باید 10 رقم باشد.',
            'national_code.unique' => 'این کد ملی قبلاً ثبت شده است.',
            'postal_code.regex' => 'کد پستی باید 10 رقم باشد.'
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'کاربر',
            'branch_id' => 'شعبه',
            'technician_id' => 'کارشناس مسئول',
            'company_name' => 'نام شرکت',
            'phone' => 'تلفن',
            'national_code' => 'کد ملی',
            'address' => 'آدرس',
            'postal_code' => 'کد پستی',
            'status' => 'وضعیت',
            'credit_balance' => 'موجودی اعتبار',
            'total_debt' => 'مجموع بدهی',
            'notes' => 'یادداشت'
        ];
    }
}
