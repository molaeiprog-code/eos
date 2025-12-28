<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Device extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'device_model_id',
        'serial_number',
        'name',
        'type',
        'status',
        'installation_date',
        'warranty_expiry',
        'last_maintenance_date',
        'next_maintenance_date',
        'location',
        'specifications',
        'notes'
    ];

    protected $casts = [
        'installation_date' => 'date',
        'warranty_expiry' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'specifications' => 'array'
    ];

    protected $appends = [
        'is_under_warranty',
        'requires_maintenance',
        'age_in_days'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function documents(): HasMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function getIsUnderWarrantyAttribute(): bool
    {
        if (!$this->warranty_expiry) return false;
        return Carbon::now()->lte($this->warranty_expiry);
    }

    public function getRequiresMaintenanceAttribute(): bool
    {
        if (!$this->next_maintenance_date) return false;
        return Carbon::now()->gte($this->next_maintenance_date);
    }

    public function getAgeInDaysAttribute(): int
    {
        return Carbon::now()->diffInDays($this->installation_date);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'attendance' => 'دستگاه حضور و غیاب',
            'access_control' => 'کنترل تردد',
            'software' => 'نرم‌افزار',
            'other' => 'سایر',
            default => $this->type
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'maintenance' => 'در حال تعمیر',
            'defective' => 'خراب',
            'retired' => 'از رده خارج',
            default => $this->status
        };
    }

    public function scopeNeedsMaintenance($query)
    {
        return $query->where('status', 'active')
            ->whereDate('next_maintenance_date', '<=', Carbon::now());
    }

    public function scopeUnderWarranty($query)
    {
        return $query->whereDate('warranty_expiry', '>=', Carbon::now());
    }
}
