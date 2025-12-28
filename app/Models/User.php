<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\TechnicianTrait;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, TechnicianTrait;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'specialties',
        'working_hours',
        'avatar',
        'branch_id',
        'email_verified_at',
        'last_login_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'working_hours' => 'array',
        'specialties' => 'array',
        'last_login_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $appends = [
        'role_label',
        'avatar_url',
        'status_label'
    ];

    // ثابت‌های نقش‌ها
    const ROLE_ADMIN = 'admin';
    const ROLE_TECHNICIAN = 'technician';
    const ROLE_CUSTOMER = 'customer';
    const ROLE_MANAGER = 'manager';

    // ثابت‌های وضعیت
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_SUSPENDED = 'suspended';

    // روابط
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'technician_id');
    }

    public function appointmentsAsTechnician()
    {
        return $this->hasMany(Appointment::class, 'technician_id');
    }

    public function appointmentsAsCustomer()
    {
        return $this->hasMany(Appointment::class, 'customer_id');
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class, 'technician_id');
    }

    public function interactions()
    {
        return $this->hasMany(Interaction::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function sentNotifications()
    {
        return $this->hasMany(Notification::class, 'sent_by');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'customer_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }

    // اسکوپ‌ها
    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    public function scopeTechnicians($query)
    {
        return $query->where('role', self::ROLE_TECHNICIAN);
    }

    public function scopeCustomers($query)
    {
        return $query->where('role', self::ROLE_CUSTOMER);
    }

    public function scopeManagers($query)
    {
        return $query->where('role', self::ROLE_MANAGER);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%");
    }

    public function scopeWithoutTrashed($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeWithTrashed($query)
    {
        return $query->withTrashed();
    }

    public function scopeOnlyTrashed($query)
    {
        return $query->onlyTrashed();
    }

    // اتریبیوت‌های سفارشی
    public function getRoleLabelAttribute(): string
    {
        $labels = [
            self::ROLE_ADMIN => 'مدیر سیستم',
            self::ROLE_MANAGER => 'مدیر شعبه',
            self::ROLE_TECHNICIAN => 'کارشناس',
            self::ROLE_CUSTOMER => 'مشتری',
        ];

        return $labels[$this->role] ?? $this->role;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) {
            return null;
        }

        if (filter_var($this->avatar, FILTER_VALIDATE_URL)) {
            return $this->avatar;
        }

        return asset('storage/' . $this->avatar);
    }

    public function getDefaultAvatarUrl(): string
    {
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=random&color=fff&size=128";
    }

    public function getFullAvatarUrl(): string
    {
        return $this->avatar_url ?? $this->getDefaultAvatarUrl();
    }

    // متدهای مجوز
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTechnician(): bool
    {
        return $this->role === self::ROLE_TECHNICIAN;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function canAccessAdminPanel(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_MANAGER]);
    }

    public function isActive(): bool
    {
        return $this->is_active && $this->email_verified_at !== null;
    }

    // متدهای soft delete
    public function softDelete(): bool
    {
        return $this->delete();
    }

    public function restoreUser(): bool
    {
        return $this->restore();
    }

    public function forceDeleteUser(): bool
    {
        return $this->forceDelete();
    }

    public function isTrashed(): bool
    {
        return $this->trashed();
    }

    // ایجاد توکن API
    public function createApiToken(string $name = 'auth-token', array $abilities = ['*']): string
    {
        $token = $this->createToken($name, $abilities);
        return $token->plainTextToken;
    }

    // دریافت همه توکن‌ها
    public function getApiTokens()
    {
        return $this->tokens()->get();
    }

    // حذف همه توکن‌ها
    public function revokeAllTokens(): void
    {
        $this->tokens()->delete();
    }

    // حذف توکن خاص
    public function revokeToken($tokenId): bool
    {
        return $this->tokens()->where('id', $tokenId)->delete();
    }

    // ایجاد توکن برای موبایل اپ
    public function createMobileToken(): string
    {
        return $this->createApiToken('mobile-app', [
            'view-profile',
            'view-appointments',
            'create-appointments',
            'view-contracts',
            'view-payments',
            'view-tickets'
        ]);
    }

    // دریافت کاربران بر اساس نقش
    public static function getByRole(string $role)
    {
        return self::where('role', $role)->active()->get();
    }

    // بروزرسانی آخرین ورود
    public function updateLastLogin(): void
    {
        $this->update(['last_login_at' => now()]);
    }

    // فعال/غیرفعال کردن کاربر
    public function toggleStatus(): bool
    {
        return $this->update(['is_active' => !$this->is_active]);
    }

    // تغییر نقش
    public function changeRole(string $newRole): bool
    {
        $validRoles = [self::ROLE_ADMIN, self::ROLE_MANAGER, self::ROLE_TECHNICIAN, self::ROLE_CUSTOMER];

        if (!in_array($newRole, $validRoles)) {
            return false;
        }

        return $this->update(['role' => $newRole]);
    }

    // بررسی دسترسی
    public function hasPermission(string $permission): bool
    {
        // اینجا می‌توانید منطق دسترسی‌ها را پیاده‌سازی کنید
        // مثلاً با استفاده از Spatie Permissions

        return true; // نمونه ساده
    }
}
