<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaintenanceRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update_maintenance_records');
    }

    public function rules(): array
    {
        return [
            'device_id' => ['required', 'exists:devices,id'],
            'technician_id' => ['required', 'exists:users,id'],
            'maintenance_date' => ['required', 'date'],
            'next_maintenance_date' => ['nullable', 'date'],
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

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->next_maintenance_date && $this->maintenance_date) {
                $next = \Carbon\Carbon::parse($this->next_maintenance_date);
                $maintenance = \Carbon\Carbon::parse($this->maintenance_date);

                if ($next->lte($maintenance)) {
                    $validator->errors()->add(
                        'next_maintenance_date',
                        'تاریخ سرویس بعدی باید بعد از تاریخ تعمیر باشد.'
                    );
                }
            }
        });
    }
}
