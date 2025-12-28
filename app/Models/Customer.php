<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'branch_id',
        'technician_id',
        'company_name',
        'phone',
        'national_code',
        'address',
        'postal_code',
        'status',
        'credit_balance',
        'total_debt',
        'notes',
        'has_active_contract',
        'last_contract_update'
    ];

    protected $casts = [
        'credit_balance' => 'decimal:2',
        'total_debt' => 'decimal:2',
        'has_active_contract' => 'boolean',
        'last_contract_update' => 'datetime'
    ];

    protected $appends = [
        'status_label',
        'full_address',
        'total_spent'
    ];

    // روابط
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function activeContract(): HasOne
    {
        return $this->hasOne(Contract::class)
            ->where('status', 'active')
            ->latest();
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payments::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    // اسکوپ‌ها
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeHasDebt($query)
    {
        return $query->where('total_debt', '>', 0);
    }

    public function scopeHasActiveContract($query)
    {
        return $query->where('has_active_contract', true);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('national_code', 'like', "%{$search}%")
                ->orWhereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        });
    }

    // اتریبیوت‌های سفارشی
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'suspended' => 'تعلیق شده',
            default => $this->status
        };
    }

    public function getFullAddressAttribute(): string
    {
        $parts = [];
        if ($this->address) $parts[] = $this->address;
        if ($this->postal_code) $parts[] = "کد پستی: {$this->postal_code}";

        return implode(' - ', $parts);
    }

    public function getTotalSpentAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

    public function getHasOverdueInvoicesAttribute(): bool
    {
        return $this->invoices()->where('due_date', '<', now())
            ->where('status', 'unpaid')
            ->exists();
    }

    // متدهای کمکی
    public function addCredit(float $amount): void
    {
        $this->increment('credit_balance', $amount);
    }

    public function deductCredit(float $amount): bool
    {
        if ($this->credit_balance >= $amount) {
            $this->decrement('credit_balance', $amount);
            return true;
        }
        return false;
    }

    public function addDebt(float $amount): void
    {
        $this->increment('total_debt', $amount);
    }

    public function reduceDebt(float $amount): void
    {
        $this->decrement('total_debt', $amount);
    }

    public function updateContractStatus(): void
    {
        $hasActiveContract = $this->contracts()
            ->where('status', 'active')
            ->exists();

        $this->update([
            'has_active_contract' => $hasActiveContract,
            'last_contract_update' => now()
        ]);
    }
}
