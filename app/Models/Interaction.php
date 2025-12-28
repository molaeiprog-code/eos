<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'user_id',
        'type',
        'subject',
        'content',
        'metadata',
        'interaction_date'
    ];

    protected $casts = [
        'metadata' => 'array',
        'interaction_date' => 'datetime'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'call' => 'تماس تلفنی',
            'sms' => 'پیامک',
            'email' => 'ایمیل',
            'ticket' => 'تیکت پشتیبانی',
            'note' => 'یادداشت',
            'appointment' => 'نوبت',
            'payment' => 'پرداخت',
            'contract' => 'قرارداد',
            default => $this->type
        };
    }

    public function getIconAttribute(): string
    {
        return match($this->type) {
            'call' => 'phone',
            'sms' => 'message-square',
            'email' => 'mail',
            'ticket' => 'help-circle',
            'note' => 'file-text',
            'appointment' => 'calendar',
            'payment' => 'credit-card',
            'contract' => 'file-contract',
            default => 'info'
        };
    }
}
