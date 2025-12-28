<?php

namespace App\Services;

use App\Models\Appointment;

use App\Enums\AppointmentStatus;
use Illuminate\Support\Facades\DB;
use App\Events\AppointmentCreated;
use App\Events\AppointmentUpdated;

class AppointmentService
{
    public function createAppointment(array $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            $appointment = Appointment::create([
                'customer_id' => $data['customer_id'],
                'technician_id' => $data['technician_id'],
                'service_id' => $data['service_id'],
                'branch_id' => $data['branch_id'] ?? null,
                'scheduled_at' => $data['scheduled_at'],
                'estimated_duration' => $data['estimated_duration'] ?? 60,
                'notes' => $data['notes'] ?? null,
                'status' => AppointmentStatus::PENDING,
                'type' => $data['type'] ?? 'onsite',
                'address' => $data['address'] ?? null,
            ]);

            // ارسال نوتیفیکیشن
            AppointmentCreated::dispatch($appointment);

            // ارسال پیامک
            $this->sendSmsNotification($appointment);

            return $appointment;
        });
    }

    public function updateAppointmentStatus(Appointment $appointment, string $status): void
    {
        $appointment->update(['status' => $status]);
        AppointmentUpdated::dispatch($appointment, $status);
    }

    public function getTechnicianAvailability(int $technicianId, string $date): array
    {
        // منطق بررسی زمان‌های خالی کارشناس
        $bookedSlots = Appointment::where('technician_id', $technicianId)
            ->whereDate('scheduled_at', $date)
            ->whereIn('status', [AppointmentStatus::PENDING, AppointmentStatus::CONFIRMED])
            ->pluck('scheduled_at')
            ->toArray();

        // تولید زمان‌های خالی
        return $this->generateAvailableSlots($bookedSlots);
    }

    private function sendSmsNotification(Appointment $appointment): void
    {
        // استفاده از سرویس پیامک
        $smsService = app(SmsService::class);
        $customer = $appointment->customer;

        $message = "نوبت شما برای تاریخ " .
            verta($appointment->scheduled_at)->format('Y/m/d H:i') .
            " ثبت شد. کد پیگیری: " . $appointment->id;

        $smsService->send($customer->phone, $message);
    }

    private function generateAvailableSlots(array $bookedSlots): array
    {
        // پیاده‌سازی منطق تولید زمان‌های خالی
        return [];
    }
}
