<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\AppointmentStatus;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create_appointments');
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'technician_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'scheduled_at' => ['required', 'date', 'after_or_equal:now'],
            'estimated_duration' => ['nullable', 'integer', 'min:15', 'max:480'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:' . implode(',', AppointmentStatus::values())],
            'type' => ['required', 'in:onsite,remote'],
            'address' => ['required_if:type,onsite', 'nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180']
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // بررسی عدم تداخل زمان برای کارشناس
            if ($this->technician_id && $this->scheduled_at) {
                $existingAppointment = \App\Models\Appointment::where('technician_id', $this->technician_id)
                    ->where('scheduled_at', '>=', now()->subHours(2))
                    ->where('scheduled_at', '<=', now()->addHours(2))
                    ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                    ->exists();

                if ($existingAppointment) {
                    $validator->errors()->add(
                        'scheduled_at',
                        'کارشناس در این زمان مشغول است. لطفاً زمان دیگری انتخاب کنید.'
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'scheduled_at.after_or_equal' => 'زمان نوبت نمی‌تواند در گذشته باشد.',
            'address.required_if' => 'برای نوبت حضوری، آدرس الزامی است.',
            'estimated_duration.min' => 'مدت زمان باید حداقل 15 دقیقه باشد.'
        ];
    }
}
