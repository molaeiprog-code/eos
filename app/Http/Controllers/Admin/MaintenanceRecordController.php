<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use App\Models\Device;
use App\Models\Customer;
use App\Http\Requests\Admin\StoreMaintenanceRecordRequest;
use App\Http\Requests\Admin\UpdateMaintenanceRecordRequest;
use App\Models\User;
use App\Services\DeviceService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaintenanceRecordController extends Controller
{
    public function __construct(
        protected DeviceService $deviceService
    ) {
        $this->middleware('can:view_maintenance_records');
    }

    public function index(Request $request): View
    {
        $query = MaintenanceRecord::with(['device.customer', 'technician']);

        // فیلترها
        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('device', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('serial_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', function($q) use ($search) {
                                $q->where('company_name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($deviceId = $request->query('device_id')) {
            $query->where('device_id', $deviceId);
        }

        if ($technicianId = $request->query('technician_id')) {
            $query->where('technician_id', $technicianId);
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        if ($warranty = $request->query('warranty_applied')) {
            $query->where('warranty_applied', $warranty === 'true');
        }

        if ($approved = $request->query('customer_approved')) {
            $query->where('customer_approved', $approved === 'true');
        }

        // فیلتر تاریخ
        if ($startDate = $request->query('start_date')) {
            $query->where('maintenance_date', '>=', $startDate);
        }

        if ($endDate = $request->query('end_date')) {
            $query->where('maintenance_date', '<=', $endDate);
        }

        $records = $query->orderBy('maintenance_date', 'desc')
            ->paginate(30)
            ->appends($request->query());

        $devices = Device::active()->get();
        $technicians = User::where('role', 'technician')->active()->get();

        return view('admin.maintenance-records.index', compact('records', 'devices', 'technicians'));
    }

    public function create(Request $request): View
    {
        $devices = Device::active()->with('customer')->get();
        $technicians = User::where('role', 'technician')->active()->get();

        $deviceId = $request->query('device');
        $technicianId = $request->query('technician');

        $selectedDevice = $deviceId ? Device::find($deviceId) : null;

        return view('admin.maintenance-records.create', compact(
            'devices',
            'technicians',
            'selectedDevice',
            'deviceId',
            'technicianId'
        ));
    }

    public function store(StoreMaintenanceRecordRequest $request): RedirectResponse
    {
        $device = Device::findOrFail($request->device_id);

        $record = $this->deviceService->logMaintenance($device, $request->validated());

        return redirect()
            ->route('admin.maintenance-records.show', $record)
            ->with('success', 'رکورد تعمیرات با موفقیت ثبت شد.');
    }

    public function show(MaintenanceRecord $maintenanceRecord): View
    {
        $maintenanceRecord->load([
            'device.customer',
            'technician',
            'device.maintenanceRecords' => function($query) use ($maintenanceRecord) {
                $query->where('id', '!=', $maintenanceRecord->id)
                    ->orderBy('maintenance_date', 'desc')
                    ->limit(5);
            }
        ]);

        return view('admin.maintenance-records.show', compact('maintenanceRecord'));
    }

    public function edit(MaintenanceRecord $maintenanceRecord): View
    {
        $maintenanceRecord->load(['device', 'technician']);
        $devices = Device::active()->get();
        $technicians = User::where('role', 'technician')->active()->get();

        return view('admin.maintenance-records.edit', compact(
            'maintenanceRecord',
            'devices',
            'technicians'
        ));
    }

    public function update(UpdateMaintenanceRecordRequest $request, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $maintenanceRecord->update($request->validated());

        // بروزرسانی اطلاعات دستگاه اگر نیاز باشد
        if ($maintenanceRecord->status_after) {
            $maintenanceRecord->device()->update([
                'status' => $maintenanceRecord->status_after,
                'last_maintenance_date' => $maintenanceRecord->maintenance_date,
                'next_maintenance_date' => $maintenanceRecord->next_maintenance_date
            ]);
        }

        return redirect()
            ->route('admin.maintenance-records.show', $maintenanceRecord)
            ->with('success', 'رکورد تعمیرات با موفقیت بروزرسانی شد.');
    }

    public function destroy(MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $this->authorize('delete', $maintenanceRecord);

        $deviceId = $maintenanceRecord->device_id;
        $maintenanceRecord->delete();

        return redirect()
            ->route('admin.devices.show', $deviceId)
            ->with('success', 'رکورد تعمیرات با موفقیت حذف شد.');
    }

    public function approve(MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $this->authorize('update', $maintenanceRecord);

        $maintenanceRecord->approve(auth()->id());

        return back()->with('success', 'رکورد تعمیرات تأیید شد.');
    }

    public function report(Request $request): View
    {
        $query = MaintenanceRecord::with(['device.customer', 'technician']);

        // فیلتر تاریخ
        $startDate = $request->query('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->format('Y-m-d'));

        $query->whereBetween('maintenance_date', [$startDate, $endDate]);

        // فیلتر نوع
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $records = $query->orderBy('maintenance_date', 'desc')->get();

        // آمار
        $totalCost = $records->sum('cost');
        $totalHours = $records->sum('hours_spent');
        $warrantyCost = $records->where('warranty_applied', true)->sum('cost');
        $paidCost = $records->where('warranty_applied', false)->sum('cost');

        // گروه‌بندی بر اساس نوع
        $byType = $records->groupBy('type')
            ->map(function ($group, $type) {
                return [
                    'count' => $group->count(),
                    'cost' => $group->sum('cost'),
                    'hours' => $group->sum('hours_spent')
                ];
            });

        // گروه‌بندی بر اساس کارشناس
        $byTechnician = $records->groupBy('technician_id')
            ->map(function ($group) {
                $technician = $group->first()->technician;
                return [
                    'technician' => $technician->name ?? 'نامشخص',
                    'count' => $group->count(),
                    'cost' => $group->sum('cost'),
                    'hours' => $group->sum('hours_spent'),
                    'avg_cost_per_hour' => $group->sum('hours_spent') > 0 ?
                        $group->sum('cost') / $group->sum('hours_spent') : 0
                ];
            });

        return view('admin.maintenance-records.report', compact(
            'records',
            'startDate',
            'endDate',
            'totalCost',
            'totalHours',
            'warrantyCost',
            'paidCost',
            'byType',
            'byTechnician'
        ));
    }

    public function upcoming(): View
    {
        $records = MaintenanceRecord::with(['device.customer'])
            ->where('next_maintenance_date', '>=', now())
            ->orderBy('next_maintenance_date')
            ->paginate(20);

        return view('admin.maintenance-records.upcoming', compact('records'));
    }

    public function warranty(): View
    {
        $records = MaintenanceRecord::with(['device.customer', 'technician'])
            ->where('warranty_applied', true)
            ->orderBy('maintenance_date', 'desc')
            ->paginate(20);

        $totalCost = MaintenanceRecord::where('warranty_applied', true)->sum('cost');

        return view('admin.maintenance-records.warranty', compact('records', 'totalCost'));
    }
}
