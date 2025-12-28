<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Customer;
use App\Models\DeviceModel;
use App\Http\Requests\Admin\StoreDeviceRequest;
use App\Http\Requests\Admin\UpdateDeviceRequest;
use App\Services\DeviceService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function __construct(
        protected DeviceService $deviceService
    ) {
        $this->middleware('can:view_devices');
    }

    public function index(Request $request): View
    {
        $query = Device::with(['customer', 'deviceModel']);

        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search) {
                $q->where('serial_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhereHas('customer', function($q) use ($search) {
                        $q->where('company_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $devices = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->appends($request->query());

        return view('admin.devices.index', compact('devices'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()->get();
        $deviceModels = DeviceModel::active()->get();
        $customerId = $request->query('customer');

        return view('admin.devices.create', compact('customers', 'deviceModels', 'customerId'));
    }

    public function store(StoreDeviceRequest $request): RedirectResponse
    {
        $device = $this->deviceService->createDevice($request->validated());

        return redirect()
            ->route('admin.devices.show', $device)
            ->with('success', 'دستگاه با موفقیت ثبت شد.');
    }

    public function show(Device $device): View
    {
        $device->load([
            'customer',
            'deviceModel',
            'maintenanceRecords' => function($q) {
                $q->orderBy('maintenance_date', 'desc');
            },
            'documents'
        ]);

        return view('admin.devices.show', compact('device'));
    }

    public function edit(Device $device): View
    {
        $device->load(['customer', 'deviceModel']);
        $customers = Customer::active()->get();
        $deviceModels = DeviceModel::active()->get();

        return view('admin.devices.edit', compact('device', 'customers', 'deviceModels'));
    }

    public function update(UpdateDeviceRequest $request, Device $device): RedirectResponse
    {
        $device->update($request->validated());

        return redirect()
            ->route('admin.devices.show', $device)
            ->with('success', 'اطلاعات دستگاه با موفقیت بروزرسانی شد.');
    }

    public function destroy(Device $device): RedirectResponse
    {
        $this->authorize('delete', $device);

        $device->delete();

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'دستگاه با موفقیت حذف شد.');
    }

    public function maintenanceHistory(Device $device): View
    {
        $maintenanceRecords = $device->maintenanceRecords()
            ->orderBy('maintenance_date', 'desc')
            ->paginate(15);

        return view('admin.devices.maintenance-history', compact('device', 'maintenanceRecords'));
    }

    public function scheduleMaintenance(Device $device): RedirectResponse
    {
        $nextDate = now()->addMonths(6); // سرویس هر 6 ماه

        $device->update([
            'next_maintenance_date' => $nextDate,
            'last_maintenance_date' => now()
        ]);

        return back()->with('success', 'تاریخ سرویس بعدی تنظیم شد.');
    }

    public function needsMaintenance(): View
    {
        $devices = Device::needsMaintenance()
            ->with('customer')
            ->paginate(20);

        return view('admin.devices.needs-maintenance', compact('devices'));
    }
}
