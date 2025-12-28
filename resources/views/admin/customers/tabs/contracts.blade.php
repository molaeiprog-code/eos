<div class="contracts-tab">
    <!-- هشدار قراردادهای در حال اتمام -->
    @if($expiringContracts->count() > 0)
        <div class="alert alert-warning">
            <div class="alert-title">
                <i class="icon-alert-triangle"></i>
                هشدار قراردادهای در حال اتمام
            </div>
            <p>
                {{ $expiringContracts->count() }} قرارداد در 30 روز آینده منقضی می‌شود.
            </p>
            <ul class="mt-2">
                @foreach($expiringContracts as $contract)
                    <li>
                        <strong>{{ $contract->title }}</strong> -
                        {{ verta($contract->end_date)->format('Y/m/d') }}
                        ({{ $contract->days_remaining }} روز باقی مانده)
                        <a href="{{ route('admin.contracts.send-expiry-alert', $contract) }}"
                           class="btn btn-sm btn-outline-warning ms-2">
                            ارسال هشدار
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- اقدامات -->
    <div class="tab-actions mb-3">
        <a href="{{ route('admin.contracts.create', ['customer' => $customer->id]) }}"
           class="btn btn-primary">
            <i class="icon-plus"></i> قرارداد جدید
        </a>
        <a href="{{ route('admin.customers.contracts', $customer) }}"
           class="btn btn-outline-secondary">
            مشاهده همه قراردادها
        </a>
    </div>

    <!-- جدول قراردادها -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
            <tr>
                <th>شماره قرارداد</th>
                <th>نوع</th>
                <th>عنوان</th>
                <th>تاریخ شروع</th>
                <th>تاریخ پایان</th>
                <th>وضعیت</th>
                <th>مبلغ کل</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($customer->contracts->take(5) as $contract)
                <tr class="{{ $contract->is_expiring_soon ? 'table-warning' : '' }}">
                    <td>
                        <strong>{{ $contract->contract_number }}</strong>
                    </td>
                    <td>
                        <span class="badge bg-info">
                            {{ $contract->contractType->name }}
                        </span>
                    </td>
                    <td>{{ $contract->title }}</td>
                    <td>{{ verta($contract->start_date)->format('Y/m/d') }}</td>
                    <td>
                        <span class="{{ $contract->is_expiring_soon ? 'text-warning' : '' }}">
                            {{ verta($contract->end_date)->format('Y/m/d') }}
                        </span>
                        @if($contract->is_expiring_soon)
                            <small class="d-block text-warning">
                                {{ $contract->days_remaining }} روز باقی مانده
                            </small>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $contract->status === 'active' ? 'success' : 'secondary' }}">
                            {{ $contract->status_label }}
                        </span>
                    </td>
                    <td>{{ number_format($contract->total_amount) }} تومان</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.contracts.show', $contract) }}"
                               class="btn btn-outline-info">
                                <i class="icon-eye"></i>
                            </a>
                            <a href="{{ route('admin.contracts.edit', $contract) }}"
                               class="btn btn-outline-warning">
                                <i class="icon-edit"></i>
                            </a>
                            @if($contract->canRenew())
                                <a href="{{ route('admin.contracts.renew', $contract) }}"
                                   class="btn btn-outline-success">
                                    <i class="icon-refresh-cw"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        هیچ قراردادی ثبت نشده است.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- نمودار وضعیت قراردادها -->
    @if($customer->contracts->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">وضعیت قراردادها</h5>
            </div>
            <div class="card-body">
                <canvas id="contractsChart" height="100"></canvas>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // نمودار وضعیت قراردادها
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('contractsChart');
            if (!ctx) return;

            const contracts = @json($customer->contracts);

            // گروه‌بندی بر اساس وضعیت
            const statusCounts = contracts.reduce((acc, contract) => {
                acc[contract.status] = (acc[contract.status] || 0) + 1;
                return acc;
            }, {});

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusCounts).map(status => {
                        const labels = {
                            'active': 'فعال',
                            'expired': 'منقضی',
                            'terminated': 'فسخ شده',
                            'pending': 'در انتظار'
                        };
                        return labels[status] || status;
                    }),
                    datasets: [{
                        data: Object.values(statusCounts),
                        backgroundColor: [
                            '#10b981', // سبز
                            '#f59e0b', // زرد
                            '#ef4444', // قرمز
                            '#6b7280'  // خاکستری
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            rtl: true
                        }
                    }
                }
            });
        });
    </script>
@endpush
