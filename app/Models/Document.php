<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'documentable_type',
        'documentable_id',
        'user_id',
        'title',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'type',
        'description',
        'is_public',
        'expiry_date'
    ];

    protected $casts = [
        'file_size' => 'integer',
        'is_public' => 'boolean',
        'expiry_date' => 'datetime'
    ];

    protected $appends = [
        'file_url',
        'file_icon',
        'is_expired'
    ];

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function getFileIconAttribute(): string
    {
        $extension = pathinfo($this->file_name, PATHINFO_EXTENSION);

        return match(strtolower($extension)) {
            'pdf' => 'file-pdf',
            'doc', 'docx' => 'file-word',
            'xls', 'xlsx' => 'file-excel',
            'jpg', 'jpeg', 'png', 'gif', 'bmp' => 'file-image',
            'zip', 'rar', '7z' => 'file-archive',
            default => 'file'
        };
    }

    public function getIsExpiredAttribute(): bool
    {
        if (!$this->expiry_date) return false;
        return now()->gt($this->expiry_date);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'contract' => 'قرارداد',
            'receipt' => 'رسید پرداخت',
            'invoice' => 'فاکتور',
            'warranty' => 'گارانتی',
            'installation_certificate' => 'گواهی نصب',
            'maintenance_report' => 'گزارش تعمیرات',
            'identity' => 'مدارک هویتی',
            'legal' => 'مدارک حقوقی',
            'other' => 'سایر',
            default => $this->type
        };
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now());
    }

    public function scopeValid($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expiry_date')
                ->orWhere('expiry_date', '>=', now());
        });
    }
}
