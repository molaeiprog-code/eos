<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'technician_id',
        'maintenance_date',
        'next_maintenance_date',
        'type',
        'description',
        'cost',
        'parts_used',
        'status_before',
        'status_after',
        'hours_spent',
        'warranty_applied',
        'notes',
        'customer_approved',
        'approved_at'
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'cost' => 'decimal:2',
        'parts_used' => 'array',
        'hours_spent' => 'decimal:2',
        'warranty_applied' => 'boolean',
        'customer_approved' => 'boolean',
        'approved_at' => 'datetime'
    ];

    protected $appends = [
        'formatted_maintenance_date',
        'formatted_next_maintenance_date',
        'formatted_cost',
        'parts_list',
        'duration_since_maintenance',
        'is_warranty_work'
    ];

    // انواع تعمیرات
    const TYPE_ROUTINE = 'routine';
    const TYPE_REPAIR = 'repair';
    const TYPE_INSTALLATION = 'installation';
    const TYPE_UPGRADE = 'upgrade';
    const TYPE_INSPECTION = 'inspection';
    const TYPE_CALIBRATION = 'calibration';

    // روابط
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function invoice()
    {
        return $this->morphOne(Invoice::class, 'invoiceable');
    }

    // اسکوپ‌ها
    public function scopeByDevice($query, $deviceId)
    {
        return $query->where('device_id', $deviceId);
    }

    public function scopeByTechnician($query, $technicianId)
    {
        return $query->where('technician_id', $technicianId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeWarrantyWork($query)
    {
        return $query->where('warranty_applied', true);
    }

    public function scopePaidWork($query)
    {
        return $query->where('warranty_applied', false);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('maintenance_date', '>=', now()->subDays($days));
    }

    public function scopeUpcoming($query)
    {
        return $query->where('next_maintenance_date', '>=', now())
            ->orderBy('next_maintenance_date');
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('maintenance_date', [$startDate, $endDate]);
    }

    // اتریبیوت‌های سفارشی
    public function getFormattedMaintenanceDateAttribute(): string
    {
        if (!$this->maintenance_date) return '';
        return verta($this->maintenance_date)->format('Y/m/d');
    }

    public function getFormattedNextMaintenanceDateAttribute(): ?string
    {
        if (!$this->next_maintenance_date) return null;
        return verta($this->next_maintenance_date)->format('Y/m/d');
    }

    public function getFormattedCostAttribute(): string
    {
        return number_format($this->cost) . ' تومان';
    }

    public function getPartsListAttribute(): array
    {
        $parts = $this->parts_used ?? [];
        $result = [];

        foreach ($parts as $part) {
            $result[] = [
                'name' => $part['name'] ?? 'نامشخص',
                'quantity' => $part['quantity'] ?? 1,
                'unit_price' => $part['unit_price'] ?? 0,
                'total' => ($part['quantity'] ?? 1) * ($part['unit_price'] ?? 0)
            ];
        }

        return $result;
    }

    public function getDurationSinceMaintenanceAttribute(): int
    {
        if (!$this->maintenance_date) return 0;
        return now()->diffInDays($this->maintenance_date);
    }

    public function getIsWarrantyWorkAttribute(): bool
    {
        return $this->warranty_applied === true;
    }

    public function getTypeLabelAttribute(): string
    {
        $labels = [
            self::TYPE_ROUTINE => 'سرویس دوره‌ای',
            self::TYPE_REPAIR => 'تعمیر',
            self::TYPE_INSTALLATION => 'نصب',
            self::TYPE_UPGRADE => 'ارتقاء',
            self::TYPE_INSPECTION => 'بازرسی',
            self::TYPE_CALIBRATION => 'کالیبراسیون'
        ];

        return $labels[$this->type] ?? $this->type;
    }

    public function getTotalPartsCost(): float
    {
        $total = 0;

        foreach ($this->parts_list as $part) {
            $total += $part['total'];
        }

        return $total;
    }

    public function getLaborCost(): float
    {
        return $this->cost - $this->getTotalPartsCost();
    }

    public function getStatusChangeLabel(): string
    {
        if (!$this->status_before && !$this->status_after) {
            return 'بدون تغییر وضعیت';
        }

        $statusLabels = [
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'maintenance' => 'در حال تعمیر',
            'defective' => 'خراب',
            'retired' => 'از رده خارج'
        ];

        $before = $statusLabels[$this->status_before] ?? $this->status_before;
        $after = $statusLabels[$this->status_after] ?? $this->status_after;

        return "{$before} → {$after}";
    }

    public function isOverdue(): bool
    {
        if (!$this->next_maintenance_date) return false;
        return now()->gt($this->next_maintenance_date);
    }

    public function getDaysUntilNextMaintenance(): int
    {
        if (!$this->next_maintenance_date) return 0;
        return now()->diffInDays($this->next_maintenance_date, false);
    }

    public function approve($approvedBy = null): bool
    {
        return $this->update([
            'customer_approved' => true,
            'approved_at' => now(),
            'approved_by' => $approvedBy
        ]);
    }

    public function addPart(array $partData): void
    {
        $parts = $this->parts_used ?? [];
        $parts[] = $partData;

        $this->update([
            'parts_used' => $parts,
            'cost' => $this->cost + ($partData['quantity'] * $partData['unit_price'])
        ]);
    }

    public static function createFromTemplate(Device $device, array $data): self
    {
        return self::create(array_merge($data, [
            'device_id' => $device->id,
            'status_before' => $device->status,
            'maintenance_date' => $data['maintenance_date'] ?? now(),
            'warranty_applied' => $device->is_under_warranty
        ]));
    }

    public function generateReport(): array
    {
        return [
            'id' => $this->id,
            'device' => $this->device->name,
            'serial_number' => $this->device->serial_number,
            'customer' => $this->device->customer->company_name ?? $this->device->customer->user->name,
            'technician' => $this->technician->name ?? 'نامشخص',
            'maintenance_date' => $this->formatted_maintenance_date,
            'type' => $this->type_label,
            'description' => $this->description,
            'status_change' => $this->getStatusChangeLabel(),
            'cost_breakdown' => [
                'parts' => $this->getTotalPartsCost(),
                'labor' => $this->getLaborCost(),
                'total' => $this->cost
            ],
            'parts_used' => $this->parts_list,
            'hours_spent' => $this->hours_spent,
            'next_maintenance_date' => $this->formatted_next_maintenance_date,
            'warranty_applied' => $this->warranty_applied,
            'customer_approved' => $this->customer_approved,
            'notes' => $this->notes
        ];
    }
}
