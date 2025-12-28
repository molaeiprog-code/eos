<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
        'total',
        'tax_rate',
        'tax_amount',
        'discount_rate',
        'discount_amount',
        'notes'
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'discount_amount' => 'decimal:2'
    ];

    protected $appends = [
        'formatted_unit_price',
        'formatted_total'
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format($this->unit_price) . ' تومان';
    }

    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total) . ' تومان';
    }

    public function calculateTotal(): void
    {
        $subtotal = $this->quantity * $this->unit_price;
        $discount = $subtotal * ($this->discount_rate / 100);
        $taxable = $subtotal - $discount;
        $tax = $taxable * ($this->tax_rate / 100);

        $this->total = $taxable + $tax;
        $this->discount_amount = $discount;
        $this->tax_amount = $tax;

        $this->save();
    }
}
