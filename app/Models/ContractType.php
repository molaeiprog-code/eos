<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'features',
        'default_duration_days',
        'default_amount',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'features' => 'array',
        'default_duration_days' => 'integer',
        'default_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    protected $appends = [
        'features_list'
    ];

    // روابط
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    // اسکوپ‌ها
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // اتریبیوت‌های سفارشی
    public function getFeaturesListAttribute(): array
    {
        $features = $this->features ?? [];
        $featureLabels = [
            'remote_support' => 'پشتیبانی از راه دور',
            'onsite_support' => 'پشتیبانی حضوری',
            'hardware_maintenance' => 'نگهداری سخت‌افزار',
            'software_updates' => 'آپدیت نرم‌افزار',
            'emergency_support' => 'پشتیبانی اضطراری',
            'training' => 'آموزش',
            'reports' => 'گزارش‌دهی',
            'customization' => 'سفارشی‌سازی',
        ];

        $result = [];
        foreach ($features as $feature) {
            if (isset($featureLabels[$feature])) {
                $result[] = $featureLabels[$feature];
            }
        }

        return $result;
    }

    public function getDefaultEndDate()
    {
        return now()->addDays($this->default_duration_days);
    }
}
