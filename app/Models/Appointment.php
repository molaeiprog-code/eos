<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\AppointmentStatus;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'technician_id',
        'service_id',
        'branch_id',
        'scheduled_at',
        'estimated_duration',
        'actual_duration',
        'notes',
        'status',
        'type',
        'address',
        'latitude',
        'longitude',
        'checkin_at',
        'checkout_at',
        'customer_feedback',
        'customer_rating',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'estimated_duration' => 'integer',
        'actual_duration' => 'integer',
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'customer_rating' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    protected $appends = [
        'status_label',
        'status_color',
        'is_past',
        'is_upcoming',
        'is_today',
        'duration_formatted',
        'can_checkin',
        'can_checkout'
    ];

    // روابط
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(AppointmentMaterial::class);
    }

    // اسکوپ‌ها
    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_at', today());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())
            ->whereIn('status', AppointmentStatus::activeStatuses());
    }

    public function scopePast($query)
    {
        return $query->where('scheduled_at', '<', now())
            ->orWhereIn('status', AppointmentStatus::completedStatuses());
    }

    public function scopeByTechnician($query, $technicianId)
    {
        return $query->where('technician_id', $technicianId);
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('scheduled_at', [$startDate, $endDate]);
    }

    // اتریبیوت‌های سفارشی
    public function getStatusLabelAttribute(): string
    {
        return AppointmentStatus::from($this->status)->label();
    }

    public function getStatusColorAttribute(): string
    {
        return AppointmentStatus::from($this->status)->color();
    }

    public function getIsPastAttribute(): bool
    {
        return $this->scheduled_at->isPast() ||
            in_array($this->status, AppointmentStatus::completedStatuses());
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->scheduled_at->isFuture() &&
            in_array($this->status, AppointmentStatus::activeStatuses());
    }

    public function getIsTodayAttribute(): bool
    {
        return $this->scheduled_at->isToday();
    }

    public function getDurationFormattedAttribute(): string
    {
        $duration = $this->actual_duration ?? $this->estimated_duration;
        $hours = floor($duration / 60);
        $minutes = $duration % 60;

        if ($hours > 0) {
            return "{$hours} ساعت و {$minutes} دقیقه";
        }

        return "{$minutes} دقیقه";
    }

    public function getCanCheckinAttribute(): bool
    {
        return $this->status === AppointmentStatus::CONFIRMED->value &&
            $this->scheduled_at->subMinutes(30)->isPast() &&
            $this->scheduled_at->addHours(2)->isFuture() &&
            !$this->checkin_at;
    }

    public function getCanCheckoutAttribute(): bool
    {
        return $this->checkin_at && !$this->checkout_at;
    }

    // متدهای عملیاتی
    public function checkin(): bool
    {
        if ($this->can_checkin) {
            $this->update([
                'status' => AppointmentStatus::IN_PROGRESS->value,
                'checkin_at' => now()
            ]);

            return true;
        }

        return false;
    }

    public function checkout(array $data = []): bool
    {
        if ($this->can_checkout) {
            $this->update(array_merge([
                'status' => AppointmentStatus::COMPLETED->value,
                'checkout_at' => now(),
                'actual_duration' => $this->checkin_at->diffInMinutes(now())
            ], $data));

            return true;
        }

        return false;
    }

    public function cancel($userId, $reason): bool
    {
        if (in_array($this->status, AppointmentStatus::activeStatuses())) {
            $this->update([
                'status' => AppointmentStatus::CANCELLED->value,
                'cancelled_at' => now(),
                'cancelled_by' => $userId,
                'cancellation_reason' => $reason
            ]);

            return true;
        }

        return false;
    }

    public function reschedule($newDateTime): bool
    {
        if (in_array($this->status, AppointmentStatus::activeStatuses())) {
            $this->update([
                'scheduled_at' => $newDateTime,
                'status' => AppointmentStatus::PENDING->value
            ]);

            return true;
        }

        return false;
    }
}
