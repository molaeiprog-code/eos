<div class="devices-tab">
    <!-- هشدار دستگاه‌های نیاز به تعمیر -->
    @if($devicesNeedingMaintenance->count() > 0)
        <div class="alert alert-danger">
            <div class="alert-title">
                <i class="icon-alert-triangle"></i>
                دستگاه‌های نیاز به تعمیر
            </div>
            <p>
                {{ $devicesNeedingMaintenance->count() }} دستگاه نیاز به سرویس و نگهداری دارند.
            </p>
            <ul class="mt-2">
                @foreach($devicesNeedingMaintenance as $device)
                    <li>
                        <strong>{{ $device->name }}</strong> -
                        {{ $device->serial_number }}
                        <small class="text-muted">
                            (تاریخ سرویس بعدی: {{ verta($device->next_maintenance_date)->format('Y/m/d') }})
                        </small>
                        <a href="{{ route('admin.devices.schedule-maintenance', $device) }}"
                           class="btn btn-sm btn-outline-danger ms-2">
                            زمان‌بندی تعمیر
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- اقدامات -->
    <div class="tab-actions mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#addDeviceModal">
            <i class="icon-plus"></i> افزودن دستگاه
        </button>
        <a href="{{ route('admin.customers.devices', $customer) }}"
           class="btn btn-outline-secondary">
            مشاهده همه دستگاه‌ها
        </a>
    </div>

    <!-- جدول دستگاه‌ها -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
            <tr>
                <th>نام دستگاه</th>
                <th>شماره سریال</th>
                <th>نوع</th>
                <th>مدل</th>
                <th>تاریخ نصب</th>
                <th>گارانتی</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($customer->devices->take(5) as $device)
                <tr class="{{ $device->requires_maintenance ? 'table-danger' : '' }}">
                    <td>
                        <strong>{{ $device->name }}</strong>
                        @if($device->requires_maintenance)
                            <span class="badge bg-danger">نیاز به تعمیر</span>
                        @endif
                    </td>
                    <td>{{ $device->serial_number }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $device->type_label }}
                        </span>
                    </td>
                    <td>{{ $device->deviceModel->name ?? '-' }}</td>
                    <td>{{ verta($device->installation_date)->format('Y/m/d') }}</td>
                    <td>
                        @if($device->warranty_expiry)
                            @if($device->is_under_warranty)
                                <span class="badge bg-success">
                                تا {{ verta($device->warranty_expiry)->format('Y/m/d') }}
                            </span>
                            @else
                                <span class="badge bg-secondary">اتمام یافته</span>
                            @endif
                        @else
                            <span class="text-muted">ندارد</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $device->status === 'active' ? 'success' : 'warning' }}">
                            {{ $device->status_label }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.devices.show', $device) }}"
                               class="btn btn-outline-info">
                                <i class="icon-eye"></i>
                            </a>
                            <a href="{{ route('admin.devices.edit', $device) }}"
                               class="btn btn-outline-warning">
                                <i class="icon-edit"></i>
                            </a>
                            <a href="{{ route('admin.devices.maintenance-history', $device) }}"
                               class="btn btn-outline-primary">
                                <i class="icon-tool"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        هیچ دستگاهی ثبت نشده است.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- آمار دستگاه‌ها -->
    @if($customer->devices->count() > 0)
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-icon bg-primary">
                        <i class="icon-hard-drive"></i>
                    </div>
                    <div class="stat-card-content">
                        <h3>{{ $customer->devices->count() }}</h3>
                        <p>تعداد کل دستگاه‌ها</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-icon bg-success">
                        <i class="icon-check-circle"></i>
                    </div>
                    <div class="stat-card-content">
                        <h3>{{ $customer->devices->where('status', 'active')->count() }}</h3>
                        <p>دستگاه‌های فعال</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-icon bg-warning">
                        <i class="icon-alert-triangle"></i>
                    </div>
                    <div class="stat-card-content">
                        <h3>{{ $customer->devices->where('requires_maintenance', true)->count() }}</h3>
                        <p>نیاز به تعمیر</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-icon bg-info">
                        <i class="icon-shield"></i>
                    </div>
                    <div class="stat-card-content">
                        <h3>{{ $customer->devices->where('is_under_warranty', true)->count() }}</h3>
                        <p>تحت گارانتی</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- مودال افزودن دستگاه -->
@include('admin.customers.modals.add-device')
