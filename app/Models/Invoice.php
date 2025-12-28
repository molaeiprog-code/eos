<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'invoiceable_type',
        'invoiceable_id',
        'customer_id',
        'branch_id',
        'issue_date',
        'due_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'payment_method',
        'payment_date',
        'transaction_id',
        'notes',
        'terms',
        'sent_at',
        'paid_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime'
    ];

    protected $appends = [
        'formatted_issue_date',
        'formatted_due_date',
        'formatted_total_amount',
        'is_overdue',
        'days_until_due',
        'payment_status'
    ];

    const STATUS_DRAFT = 'draft';
    const STATUS_SENT = 'sent';
    const STATUS_PARTIAL = 'partial';
    const STATUS_PAID = 'paid';
    const STATUS_OVERDUE = 'overdue';
    const STATUS_CANCELLED = 'cancelled';

    const PAYMENT_CASH = 'cash';
    const PAYMENT_CARD = 'card';
    const PAYMENT_BANK_TRANSFER = 'bank_transfer';
    const PAYMENT_CHECK = 'check';
    const PAYMENT_ONLINE = 'online';

    // روابط
    public function invoiceable(): MorphTo
    {
        return $this->morphTo();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payments::class);
    }

    // اسکوپ‌ها
    public function scopeUnpaid($query)
    {
        return $query->where('status', '!=', self::STATUS_PAID)
            ->where('status', '!=', self::STATUS_CANCELLED);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->where('status', '!=', self::STATUS_PAID)
            ->where('status', '!=', self::STATUS_CANCELLED);
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('issue_date', [$startDate, $endDate]);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('issue_date', '>=', now()->subDays($days));
    }

    // اتریبیوت‌های سفارشی
    public function getFormattedIssueDateAttribute(): string
    {
        return verta($this->issue_date)->format('Y/m/d');
    }

    public function getFormattedDueDateAttribute(): string
    {
        return verta($this->due_date)->format('Y/m/d');
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return number_format($this->total_amount) . ' تومان';
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date < now() &&
            $this->status !== self::STATUS_PAID &&
            $this->status !== self::STATUS_CANCELLED;
    }

    public function getDaysUntilDueAttribute(): int
    {
        return now()->diffInDays($this->due_date, false);
    }

    public function getPaymentStatusAttribute(): string
    {
        if ($this->status === self::STATUS_CANCELLED) {
            return 'لغو شده';
        }

        if ($this->total_amount <= $this->paid_amount) {
            return 'پرداخت کامل';
        }

        if ($this->paid_amount > 0) {
            return 'پرداخت جزئی';
        }

        if ($this->is_overdue) {
            return 'معوق';
        }

        return 'در انتظار پرداخت';
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            self::STATUS_DRAFT => 'پیش‌نویس',
            self::STATUS_SENT => 'ارسال شده',
            self::STATUS_PARTIAL => 'پرداخت جزئی',
            self::STATUS_PAID => 'پرداخت شده',
            self::STATUS_OVERDUE => 'معوق',
            self::STATUS_CANCELLED => 'لغو شده'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        $labels = [
            self::PAYMENT_CASH => 'نقدی',
            self::PAYMENT_CARD => 'کارت بانکی',
            self::PAYMENT_BANK_TRANSFER => 'واریز بانکی',
            self::PAYMENT_CHECK => 'چک',
            self::PAYMENT_ONLINE => 'آنلاین'
        ];

        return $labels[$this->payment_method] ?? $this->payment_method;
    }

    // متدهای عملیاتی
    public function addPayment(float $amount, string $method, array $data = []): Payments
    {
        $payment = Payments::create(array_merge($data, [
            'invoice_id' => $this->id,
            'customer_id' => $this->customer_id,
            'amount' => $amount,
            'payment_method' => $method,
            'payment_date' => now()
        ]));

        $this->updatePaymentStatus();

        return $payment;
    }

    public function updatePaymentStatus(): void
    {
        $totalPaid = $this->payments()->sum('amount');

        $this->paid_amount = $totalPaid;
        $this->remaining_amount = $this->total_amount - $totalPaid;

        if ($totalPaid >= $this->total_amount) {
            $this->status = self::STATUS_PAID;
            $this->paid_at = now();
        } elseif ($totalPaid > 0) {
            $this->status = self::STATUS_PARTIAL;
        } elseif ($this->due_date < now() && $this->status !== self::STATUS_CANCELLED) {
            $this->status = self::STATUS_OVERDUE;
        }

        $this->save();
    }

    public function cancel($userId, $reason): bool
    {
        if ($this->status !== self::STATUS_CANCELLED) {
            $this->update([
                'status' => self::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancelled_by' => $userId,
                'cancellation_reason' => $reason
            ]);

            return true;
        }

        return false;
    }

    public function send(): bool
    {
        if ($this->status === self::STATUS_DRAFT) {
            $this->update([
                'status' => self::STATUS_SENT,
                'sent_at' => now()
            ]);

            return true;
        }

        return false;
    }

    public function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $sequence = Invoice::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count() + 1;

        return "INV-{$year}{$month}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function calculateTotals(): void
    {
        $subtotal = $this->items()->sum('total');
        $tax = $subtotal * 0.09; // 9% مالیات
        $total = $subtotal + $tax - $this->discount_amount;

        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'total_amount' => $total,
            'remaining_amount' => $total - $this->paid_amount
        ]);
    }

    public static function createForModel($model, array $data): self
    {
        $invoice = self::create(array_merge($data, [
            'invoice_number' => (new self)->generateInvoiceNumber(),
            'invoiceable_type' => get_class($model),
            'invoiceable_id' => $model->id,
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
            'status' => self::STATUS_DRAFT
        ]));

        return $invoice;
    }
}
