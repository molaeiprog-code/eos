<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'data',
        'read_at',
        'action_url',
        'priority'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'priority' => 'integer'
    ];

    protected $appends = [
        'is_read',
        'time_ago'
    ];

    const TYPE_SYSTEM = 'system';
    const TYPE_APPOINTMENT = 'appointment';
    const TYPE_CONTRACT = 'contract';
    const TYPE_PAYMENT = 'payment';
    const TYPE_TICKET = 'ticket';
    const TYPE_WARNING = 'warning';

    const PRIORITY_LOW = 1;
    const PRIORITY_NORMAL = 2;
    const PRIORITY_HIGH = 3;
    const PRIORITY_URGENT = 4;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', '>=', self::PRIORITY_HIGH);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function getIsReadAttribute(): bool
    {
        return !is_null($this->read_at);
    }

    public function getTimeAgoAttribute(): string
    {
        return \Carbon\Carbon::parse($this->created_at)->diffForHumans();
    }

    public function markAsRead(): bool
    {
        return $this->update(['read_at' => now()]);
    }

    public function markAsUnread(): bool
    {
        return $this->update(['read_at' => null]);
    }

    public static function createForUser($userId, $title, $message, $type = self::TYPE_SYSTEM, $data = [], $priority = self::PRIORITY_NORMAL)
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
            'priority' => $priority,
            'action_url' => $data['action_url'] ?? null
        ]);
    }

    public static function notifyAdmins($title, $message, $type = self::TYPE_SYSTEM, $data = [])
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            self::createForUser($admin->id, $title, $message, $type, $data);
        }
    }

    public static function notifyTechnicians($title, $message, $type = self::TYPE_SYSTEM, $data = [])
    {
        $technicians = User::where('role', 'technician')->active()->get();

        foreach ($technicians as $technician) {
            self::createForUser($technician->id, $title, $message, $type, $data);
        }
    }

    public function getIconAttribute(): string
    {
        return match($this->type) {
            self::TYPE_APPOINTMENT => 'calendar',
            self::TYPE_CONTRACT => 'file-contract',
            self::TYPE_PAYMENT => 'credit-card',
            self::TYPE_TICKET => 'help-circle',
            self::TYPE_WARNING => 'alert-triangle',
            default => 'bell'
        };
    }

    public function getColorAttribute(): string
    {
        return match($this->type) {
            self::TYPE_APPOINTMENT => 'primary',
            self::TYPE_CONTRACT => 'info',
            self::TYPE_PAYMENT => 'success',
            self::TYPE_TICKET => 'warning',
            self::TYPE_WARNING => 'danger',
            default => 'secondary'
        };
    }
}
