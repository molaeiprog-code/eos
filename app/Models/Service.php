<?php

namespace App\Models;

use App\Services\ContractService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'duration_minutes',
        'base_price',
        'is_active',
        'requires_technician',
        'can_be_remote',
        'sort_order',
        'features'
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'base_price' => 'decimal:2',
        'is_active' => 'boolean',
        'requires_technician' => 'boolean',
        'can_be_remote' => 'boolean',
        'sort_order' => 'integer',
        'features' => 'array'
    ];

    protected $appends = [
        'formatted_price',
        'formatted_duration'
    ];

    // روابط
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function contractServices(): HasMany
    {
        return $this->hasMany(ContractService::class);
    }

    // اسکوپ‌ها
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRemote($query)
    {
        return $query->where('can_be_remote', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // اتریبیوت‌های سفارشی
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->base_price) . ' تومان';
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0) {
            return "{$hours} ساعت" . ($minutes > 0 ? " و {$minutes} دقیقه" : "");
        }

        return "{$minutes} دقیقه";
    }

    public function getCategoryLabelAttribute(): string
    {
        $categories = [
            'installation' => 'نصب و راه‌اندازی',
            'maintenance' => 'نگهداری و تعمیر',
            'support' => 'پشتیبانی',
            'training' => 'آموزش',
            'consultation' => 'مشاوره',
            'other' => 'سایر'
        ];

        return $categories[$this->category] ?? $this->category;
    }
}
