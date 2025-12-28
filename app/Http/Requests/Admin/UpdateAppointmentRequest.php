<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\AppointmentStatus;


class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update_appointments');
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'technician_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'scheduled_at' => ['required', 'date'],
            'estimated_duration' => ['nullable', 'integer', 'min:15', 'max:480'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:' . implode(',', AppointmentStatus::values())],
            'type' => ['required', 'in:onsite,remote'],
            'address' => ['required_if:type,onsite', 'nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180']
        ];
    }
}
