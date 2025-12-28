<?php

namespace App\Traits; // تغییر namespace به Traits

use App\Enums\AppointmentStatus;
use Carbon\Carbon; // اضافه کردن Carbon

trait TechnicianTrait
{
    /**
     * اسکوپ برای گرفتن کاربران با نقش کارشناس
     */
    public function scopeTechnicians($query)
    {
        return $query->where('role', 'technician');
    }

    /**
     * اسکوپ برای کارشناسان فعال
     */
    public function scopeActiveTechnicians($query)
    {
        return $query->technicians()->where('is_active', true);
    }

    /**
     * اسکوپ برای کارشناسان بر اساس تخصص
     */
    public function scopeBySpecialty($query, $specialty)
    {
        return $query->technicians()->where('specialties', 'like', "%{$specialty}%");
    }

    /**
     * بررسی آیا کاربر کارشناس است
     */
    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    /**
     * گرفتن نوبت‌های امروز کارشناس
     */
    public function todayAppointments()
    {
        return $this->appointmentsAsTechnician()->today();
    }

    /**
     * گرفتن نوبت‌های آینده کارشناس
     */
    public function upcomingAppointments()
    {
        return $this->appointmentsAsTechnician()->upcoming();
    }

    /**
     * بررسی دسترسی کارشناس در زمان مشخص
     */
    public function isAvailableAt($dateTime, $durationMinutes = 60): bool
    {
        $startTime = Carbon::parse($dateTime);
        $endTime = $startTime->copy()->addMinutes($durationMinutes);

        $conflictingAppointments = $this->appointmentsAsTechnician()
            ->where(function($query) use ($durationMinutes, $startTime, $endTime) {
                $query->whereBetween('scheduled_at', [$startTime, $endTime])
                    ->orWhereBetween('scheduled_at', [
                        $startTime->copy()->subMinutes($durationMinutes),
                        $endTime->copy()->addMinutes($durationMinutes)
                    ]);
            })
            ->whereIn('status', AppointmentStatus::activeStatuses())
            ->exists();

        return !$conflictingAppointments;
    }

    /**
     * گرفتن آمار کارشناس
     */
    public function getTechnicianStats($startDate = null, $endDate = null): array
    {
        $query = $this->appointmentsAsTechnician();

        if ($startDate && $endDate) {
            $query->whereBetween('scheduled_at', [$startDate, $endDate]);
        }

        $totalAppointments = $query->count();
        $completedAppointments = $query->where('status', 'completed')->count();
        $cancelledAppointments = $query->where('status', 'cancelled')->count();
        $averageRating = $query->whereNotNull('customer_rating')
            ->avg('customer_rating');
        $totalHours = $query->whereNotNull('actual_duration')
                ->sum('actual_duration') / 60;

        return [
            'total_appointments' => $totalAppointments,
            'completed_appointments' => $completedAppointments,
            'cancelled_appointments' => $cancelledAppointments,
            'completion_rate' => $totalAppointments > 0
                ? ($completedAppointments / $totalAppointments) * 100
                : 0,
            'average_rating' => round($averageRating, 1),
            'total_hours' => round($totalHours, 1),
            'efficiency' => $totalHours > 0
                ? $completedAppointments / $totalHours
                : 0
        ];
    }

    /**
     * گرفتن زمان‌های خالی کارشناس
     */
    public function getAvailableSlots($date, $durationMinutes = 60): array
    {
        $date = Carbon::parse($date)->startOfDay();
        $workingHours = $this->working_hours ?? config('app.default_working_hours', ['start' => 8, 'end' => 17]);

        $slots = [];
        $currentTime = $date->copy()->setTime($workingHours['start'], 0);
        $endTime = $date->copy()->setTime($workingHours['end'], 0);

        while ($currentTime->lt($endTime)) {
            $slotEnd = $currentTime->copy()->addMinutes($durationMinutes);

            if ($slotEnd->lte($endTime) && $this->isAvailableAt($currentTime, $durationMinutes)) {
                $slots[] = [
                    'start' => $currentTime->format('Y-m-d H:i:s'),
                    'end' => $slotEnd->format('Y-m-d H:i:s'),
                    'formatted' => $currentTime->format('H:i') . ' - ' . $slotEnd->format('H:i')
                ];
            }

            $currentTime->addMinutes(15); // فواصل 15 دقیقه‌ای
        }

        return $slots;
    }

    /**
     * رابطه با نوبت‌ها به عنوان کارشناس
     */
    public function appointmentsAsTechnician()
    {
        return $this->hasMany(\App\Models\Appointment::class, 'technician_id');
    }

    /**
     * دریافت مشتریان تحت پوشش
     */
    public function assignedCustomers()
    {
        return $this->hasMany(\App\Models\Customer::class, 'technician_id');
    }

    /**
     * بررسی فعال بودن کارشناس
     */
    public function isAvailable(): bool
    {
        return $this->is_active && $this->isTechnician();
    }

    /**
     * دریافت کارهای امروز
     */
    public function getTodayTasks(): array
    {
        $appointments = $this->todayAppointments()->get();
        $tasks = [];

        foreach ($appointments as $appointment) {
            $tasks[] = [
                'id' => $appointment->id,
                'title' => $appointment->service->name ?? 'سرویس',
                'customer' => $appointment->customer->company_name ?? $appointment->customer->user->name,
                'time' => $appointment->scheduled_at->format('H:i'),
                'address' => $appointment->address,
                'status' => $appointment->status,
                'type' => $appointment->type
            ];
        }

        return $tasks;
    }

    /**
     * دریافت امتیاز کارشناس
     */
    public function getAverageRating(): float
    {
        return $this->appointmentsAsTechnician()
            ->whereNotNull('customer_rating')
            ->avg('customer_rating') ?? 0;
    }

    /**
     * دریافت تعداد مشتریان راضی
     */
    public function getSatisfiedCustomersCount(): int
    {
        return $this->appointmentsAsTechnician()
            ->where('customer_rating', '>=', 4)
            ->distinct('customer_id')
            ->count('customer_id');
    }
}
