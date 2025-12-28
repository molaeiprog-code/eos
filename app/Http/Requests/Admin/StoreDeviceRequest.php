<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create_devices');
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'device_model_id' => ['required', 'exists:device_models,id'],
            'serial_number' => ['required', 'string', 'max:100', 'unique:devices,serial_number'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:attendance,access_control,software,other'],
            'status' => ['required', 'in:active,inactive,maintenance,defective,retired'],
            'installation_date' => ['required', 'date', 'before_or_equal:today'],
            'warranty_expiry' => ['nullable', 'date', 'after:installation_date'],
            'last_maintenance_date' => ['nullable', 'date', 'before_or_equal:today'],
            'next_maintenance_date' => ['nullable', 'date', 'after:last_maintenance_date'],
            'location' => ['nullable', 'string', 'max:500'],
            'specifications' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:1000']
        ];
    }

    public function messages(): array
    {
        return [
            'serial_number.unique' => 'این شماره سریال قبلاً ثبت شده است.',
            'installation_date.before_or_equal' => 'تاریخ نصب نمی‌تواند در آینده باشد.',
            'warranty_expiry.after' => 'تاریخ انقضای گارانتی باید بعد از تاریخ نصب باشد.',
            'next_maintenance_date.after' => 'تاریخ سرویس بعدی باید بعد از تاریخ سرویس قبلی باشد.'
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'مشتری',
            'device_model_id' => 'مدل دستگاه',
            'serial_number' => 'شماره سریال',
            'name' => 'نام دستگاه',
            'type' => 'نوع',
            'status' => 'وضعیت',
            'installation_date' => 'تاریخ نصب',
            'warranty_expiry' => 'تاریخ انقضای گارانتی',
            'last_maintenance_date' => 'تاریخ آخرین سرویس',
            'next_maintenance_date' => 'تاریخ سرویس بعدی',
            'location' => 'موقعیت',
            'specifications' => 'مشخصات'
        ];
    }
}
