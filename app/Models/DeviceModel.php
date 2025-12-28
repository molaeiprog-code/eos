<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'manufacturer',
        'category',
        'type',
        'description',
        'specifications',
        'default_warranty_months',
        'is_active',
        'support_documentation',
        'image_url'
    ];

    protected $casts = [
        'specifications' => 'array',
        'default_warranty_months' => 'integer',
        'is_active' => 'boolean',
        'support_documentation' => 'array'
    ];

    protected $appends = [
        'full_name',
        'category_label'
    ];

    // روابط
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    // اسکوپ‌ها
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('manufacturer', 'like', "%{$search}%");
    }

    // اتریبیوت‌های سفارشی
    public function getFullNameAttribute(): string
    {
        return "{$this->manufacturer} - {$this->name}";
    }

    public function getCategoryLabelAttribute(): string
    {
        $categories = [
            'attendance' => 'حضور و غیاب',
            'access_control' => 'کنترل تردد',
            'time_clock' => 'دستگاه ساعت زنی',
            'biometric' => 'بیومتریک',
            'software' => 'نرم‌افزار',
            'other' => 'سایر'
        ];

        return $categories[$this->category] ?? $this->category;
    }

    public function getTypeLabelAttribute(): string
    {
        $types = [
            'fingerprint' => 'اثر انگشت',
            'face' => 'تشخیص چهره',
            'card' => 'کارتی',
            'mobile' => 'موبایل',
            'desktop' => 'دسکتاپ',
            'cloud' => 'ابری'
        ];

        return $types[$this->type] ?? $this->type;
    }

    public function getDefaultWarrantyDate()
    {
        return now()->addMonths($this->default_warranty_months);
    }

    public function hasDocumentation(): bool
    {
        return !empty($this->support_documentation);
    }

    public function getDocumentationUrls(): array
    {
        return $this->support_documentation ?? [];
    }
}
