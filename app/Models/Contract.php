<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'contract_type_id',
        'contract_number',
        'title',
        'description',
        'monthly_amount',
        'total_amount',
        'start_date',
        'end_date',
        'status',
        'payment_period',
        'renewal_notice_days',
        'included_services',
        'terms',
        'notes',
        'auto_renewal',
        'last_renewal_at',
        'terminated_at',
        'terminated_by',
        'termination_reason'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'included_services' => 'array',
        'terms' => 'array',
        'last_renewal_at' => 'datetime',
        'terminated_at' => 'datetime',
        'auto_renewal' => 'boolean'
    ];

    protected $appends = [
        'days_remaining',
        'is_expiring_soon',
        'progress_percentage'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function contractType(): BelongsTo
    {
        return $this->belongsTo(ContractType::class);
    }

    public function terminatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'terminated_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payments::class);
    }

    public function documents(): HasMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function services(): HasMany
    {
        return $this->hasMany(ContractService::class);
    }

    public function getDaysRemainingAttribute(): int
    {
        return Carbon::now()->diffInDays($this->end_date, false);
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->days_remaining <= $this->renewal_notice_days && $this->days_remaining > 0;
    }

    public function getProgressPercentageAttribute(): float
    {
        $totalDays = $this->start_date->diffInDays($this->end_date);
        $passedDays = $this->start_date->diffInDays(Carbon::now());

        if ($totalDays <= 0) return 100;

        $percentage = ($passedDays / $totalDays) * 100;
        return min(max($percentage, 0), 100);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'فعال',
            'expired' => 'منقضی شده',
            'terminated' => 'فسخ شده',
            'pending' => 'در انتظار تایید',
            default => $this->status
        };
    }

    public function getPaymentPeriodLabelAttribute(): string
    {
        return match($this->payment_period) {
            'monthly' => 'ماهانه',
            'quarterly' => 'سه ماهه',
            'yearly' => 'سالانه',
            'one_time' => 'یک‌باره',
            default => $this->payment_period
        };
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'active')
            ->whereDate('end_date', '<=', Carbon::now()->addDays($days))
            ->whereDate('end_date', '>=', Carbon::now());
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function canRenew(): bool
    {
        return $this->status === 'active' && $this->is_expiring_soon;
    }
}
