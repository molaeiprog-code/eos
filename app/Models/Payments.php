<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payments extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'customer_id',
        'contract_id',
        'amount',
        'payment_method',
        'payment_date',
        'transaction_id',
        'reference_number',
        'bank_name',
        'account_number',
        'check_number',
        'check_date',
        'check_due_date',
        'status',
        'confirmed_by',
        'confirmed_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'check_date' => 'date',
        'check_due_date' => 'date',
        'confirmed_at' => 'datetime',
        'rejected_at' => 'datetime'
    ];

    protected $appends = [
        'formatted_amount',
        'formatted_payment_date',
        'payment_status_label'
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_REJECTED = 'rejected';
    const STATUS_REFUNDED = 'refunded';

    const METHOD_CASH = 'cash';
    const METHOD_CARD = 'card';
    const METHOD_BANK_TRANSFER = 'bank_transfer';
    const METHOD_CHECK = 'check';
    const METHOD_ONLINE = 'online';

    // روابط
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // اسکوپ‌ها
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('payment_date', $date);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    // اتریبیوت‌های سفارشی
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount) . ' تومان';
    }

    public function getFormattedPaymentDateAttribute(): string
    {
        return verta($this->payment_date)->format('Y/m/d H:i');
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        $labels = [
            self::STATUS_PENDING => 'در انتظار تأیید',
            self::STATUS_CONFIRMED => 'تأیید شده',
            self::STATUS_REJECTED => 'رد شده',
            self::STATUS_REFUNDED => 'عودت داده شده'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        $labels = [
            self::METHOD_CASH => 'نقدی',
            self::METHOD_CARD => 'کارت بانکی',
            self::METHOD_BANK_TRANSFER => 'واریز بانکی',
            self::METHOD_CHECK => 'چک',
            self::METHOD_ONLINE => 'آنلاین'
        ];

        return $labels[$this->payment_method] ?? $this->payment_method;
    }

    // متدهای عملیاتی
    public function confirm($userId): bool
    {
        if ($this->status === self::STATUS_PENDING) {
            $this->update([
                'status' => self::STATUS_CONFIRMED,
                'confirmed_by' => $userId,
                'confirmed_at' => now()
            ]);

            // بروزرسانی فاکتور
            if ($this->invoice) {
                $this->invoice->addPayment($this->amount, $this->payment_method, [
                    'transaction_id' => $this->transaction_id,
                    'reference_number' => $this->reference_number
                ]);
            }

            return true;
        }

        return false;
    }

    public function reject($userId, string $reason): bool
    {
        if ($this->status === self::STATUS_PENDING) {
            $this->update([
                'status' => self::STATUS_REJECTED,
                'rejected_by' => $userId,
                'rejected_at' => now(),
                'rejection_reason' => $reason
            ]);

            return true;
        }

        return false;
    }

    public function isCheck(): bool
    {
        return $this->payment_method === self::METHOD_CHECK;
    }

    public function isCheckOverdue(): bool
    {
        if (!$this->isCheck() || !$this->check_due_date) {
            return false;
        }

        return now()->gt($this->check_due_date);
    }

    public function getDaysUntilCheckDue(): int
    {
        if (!$this->isCheck() || !$this->check_due_date) {
            return 0;
        }

        return now()->diffInDays($this->check_due_date, false);
    }
}
