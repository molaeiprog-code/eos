<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update_devices');
    }

    public function rules(): array
    {
        $deviceId = $this->route('device')->id;

        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'device_model_id' => ['required', 'exists:device_models,id'],
            'serial_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('devices', 'serial_number')->ignore($deviceId)
            ],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:attendance,access_control,software,other'],
            'status' => ['required', 'in:active,inactive,maintenance,defective,retired'],
            'installation_date' => ['required', 'date'],
            'warranty_expiry' => ['nullable', 'date', 'after:installation_date'],
            'last_maintenance_date' => ['nullable', 'date'],
            'next_maintenance_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:500'],
            'specifications' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:1000']
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->next_maintenance_date && $this->last_maintenance_date) {
                $next = \Carbon\Carbon::parse($this->next_maintenance_date);
                $last = \Carbon\Carbon::parse($this->last_maintenance_date);

                if ($next->lte($last)) {
                    $validator->errors()->add(
                        'next_maintenance_date',
                        'تاریخ سرویس بعدی باید بعد از تاریخ سرویس قبلی باشد.'
                    );
                }
            }
        });
    }
}
