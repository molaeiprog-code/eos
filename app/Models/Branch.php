<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'manager_id',
        'is_active',
        'opening_hours',
        'latitude',
        'longitude',
        'description'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'opening_hours' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    protected $appends = [
        'full_address',
        'status_label'
    ];

    // روابط
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // اسکوپ‌ها
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('address', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%");
    }

    // اتریبیوت‌های سفارشی
    public function getFullAddressAttribute(): string
    {
        $parts = [];
        if ($this->address) $parts[] = $this->address;
        if ($this->phone) $parts[] = "تلفن: {$this->phone}";

        return implode(' - ', $parts);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getManagerNameAttribute(): string
    {
        return $this->manager ? $this->manager->name : 'تعیین نشده';
    }

    public function getOpeningHoursFormatted(): array
    {
        $hours = $this->opening_hours ?? [];
        $days = [
            'saturday' => 'شنبه',
            'sunday' => 'یکشنبه',
            'monday' => 'دوشنبه',
            'tuesday' => 'سه‌شنبه',
            'wednesday' => 'چهارشنبه',
            'thursday' => 'پنجشنبه',
            'friday' => 'جمعه'
        ];

        $formatted = [];
        foreach ($days as $key => $day) {
            $formatted[$day] = $hours[$key] ?? 'تعطیل';
        }

        return $formatted;
    }
}
