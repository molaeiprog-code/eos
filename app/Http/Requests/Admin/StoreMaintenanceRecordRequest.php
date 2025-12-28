<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create_maintenance_records');
    }

    public function rules(): array
    {
        return [
            'device_id' => ['required', 'exists:devices,id'],
            'technician_id' => ['required', 'exists:users,id'],
            'maintenance_date' => ['required', 'date', 'before_or_equal:today'],
            'next_maintenance_date' => ['nullable', 'date', 'after:maintenance_date'],
            'type' => ['required', 'in:routine,repair,installation,upgrade,inspection,calibration'],
            'description' => ['required', 'string', 'max:2000'],
            'cost' => ['required', 'numeric', 'min:0'],
            'parts_used' => ['nullable', 'array'],
            'parts_used.*.name' => ['required_with:parts_used', 'string', 'max:255'],
            'parts_used.*.quantity' => ['required_with:parts_used', 'integer', 'min:1'],
            'parts_used.*.unit_price' => ['required_with:parts_used', 'numeric', 'min:0'],
            'status_before' => ['nullable', 'in:active,inactive,maintenance,defective,retired'],
            'status_after' => ['required', 'in:active,inactive,maintenance,defective,retired'],
            'hours_spent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'warranty_applied' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000']
        ];
    }

    public function messages(): array
    {
        return [
            'maintenance_date.before_or_equal' => 'تاریخ تعمیر نمی‌تواند در آینده باشد.',
            'next_maintenance_date.after' => 'تاریخ سرویس بعدی باید بعد از تاریخ تعمیر باشد.',
            'parts_used.*.name.required_with' => 'نام قطعه الزامی است.',
            'parts_used.*.quantity.min' => 'تعداد قطعه باید حداقل ۱ باشد.',
            'hours_spent.max' => 'ساعات کار نمی‌تواند بیشتر از ۱۰۰ ساعت باشد.'
        ];
    }

    public function attributes(): array
    {
        return [
            'device_id' => 'دستگاه',
            'technician_id' => 'کارشناس',
            'maintenance_date' => 'تاریخ تعمیر',
            'next_maintenance_date' => 'تاریخ سرویس بعدی',
            'type' => 'نوع سرویس',
            'description' => 'شرح کار',
            'cost' => 'هزینه',
            'parts_used' => 'قطعات مصرفی',
            'status_before' => 'وضعیت قبل',
            'status_after' => 'وضعیت بعد',
            'hours_spent' => 'ساعات کار',
            'warranty_applied' => 'تحت گارانتی',
            'notes' => 'یادداشت'
        ];
    }
}
