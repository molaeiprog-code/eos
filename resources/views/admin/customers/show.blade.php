@extends('admin.layouts.app')

@section('title', 'جزئیات مشتری - ' . ($customer->company_name ?? $customer->user->name))

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/customers.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/contracts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/devices.css') }}">
@endsection

@section('content')
    <div class="customer-detail-page">
        <!-- Header -->
        <div class="page-header">
            <div class="header-left">
                <h1 class="page-title">
                    <i class="icon-user"></i>
                    {{ $customer->company_name ?? $customer->user->name }}
                </h1>
                <div class="customer-badges">
                <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'warning' }}">
                    {{ $customer->status === 'active' ? 'فعال' : 'غیرفعال' }}
                </span>
                    @if($customer->has_active_contract)
                        <span class="badge bg-info">
                    <i class="icon-contract"></i> قرارداد فعال
                </span>
                    @endif
                    @if($customer->total_debt > 0)
                        <span class="badge bg-danger">
                    <i class="icon-alert-circle"></i> بدهکار
                </span>
                    @endif
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning">
                    <i class="icon-edit"></i> ویرایش
                </a>
                <a href="{{ route('admin.appointments.create', ['customer' => $customer->id]) }}"
                   class="btn btn-primary">
                    <i class="icon-calendar"></i> نوبت جدید
                </a>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown">
                        <i class="icon-more-vertical"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="icon-message-square"></i> ارسال پیام
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.invoices.create', ['customer' => $customer->id]) }}">
                                <i class="icon-file-text"></i> ایجاد فاکتور
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#"
                               onclick="confirmDelete('{{ route('admin.customers.destroy', $customer) }}')">
                                <i class="icon-trash"></i> حذف مشتری
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- اطلاعات کلی -->
        <div class="customer-summary">
            <div class="row">
                <div class="col-md-3">
                    <div class="info-card">
                        <div class="info-card-icon bg-primary">
                            <i class="icon-phone"></i>
                        </div>
                        <div class="info-card-content">
                            <h4>تلفن</h4>
                            <p>{{ $customer->phone }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card">
                        <div class="info-card-icon bg-success">
                            <i class="icon-home"></i>
                        </div>
                        <div class="info-card-content">
                            <h4>شعبه</h4>
                            <p>{{ $customer->branch?->name ?? 'تعیین نشده' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card">
                        <div class="info-card-icon bg-warning">
                            <i class="icon-credit-card"></i>
                        </div>
                        <div class="info-card-content">
                            <h4>موجودی اعتبار</h4>
                            <p>{{ number_format($customer->credit_balance) }} تومان</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card">
                        <div class="info-card-icon bg-danger">
                            <i class="icon-alert-triangle"></i>
                        </div>
                        <div class="info-card-content">
                            <h4>مجموع بدهی</h4>
                            <p>{{ number_format($customer->total_debt) }} تومان</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- تب‌های اصلی -->
        <div class="customer-tabs">
            <ul class="nav nav-tabs" id="customerTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab"
                            data-bs-target="#overview" type="button">
                        <i class="icon-eye"></i> خلاصه
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contracts-tab" data-bs-toggle="tab"
                            data-bs-target="#contracts" type="button">
                        <i class="icon-file-contract"></i> قراردادها
                        @if($expiringContracts->count() > 0)
                            <span class="badge bg-warning">{{ $expiringContracts->count() }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="devices-tab" data-bs-toggle="tab"
                            data-bs-target="#devices" type="button">
                        <i class="icon-hard-drive"></i> دستگاه‌ها
                        @if($devicesNeedingMaintenance->count() > 0)
                            <span class="badge bg-danger">{{ $devicesNeedingMaintenance->count() }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="interactions-tab" data-bs-toggle="tab"
                            data-bs-target="#interactions" type="button">
                        <i class="icon-message-square"></i> تعاملات
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="documents-tab" data-bs-toggle="tab"
                            data-bs-target="#documents" type="button">
                        <i class="icon-folder"></i> مدارک
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="financial-tab" data-bs-toggle="tab"
                            data-bs-target="#financial" type="button">
                        <i class="icon-dollar-sign"></i> مالی
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="customerTabsContent">
                <!-- تب خلاصه -->
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    @include('admin.customers.tabs.overview')
                </div>

                <!-- تب قراردادها -->
                <div class="tab-pane fade" id="contracts" role="tabpanel">
                    @include('admin.customers.tabs.contracts')
                </div>

                <!-- تب دستگاه‌ها -->
                <div class="tab-pane fade" id="devices" role="tabpanel">
                    @include('admin.customers.tabs.devices')
                </div>

                <!-- تب تعاملات -->
                <div class="tab-pane fade" id="interactions" role="tabpanel">
                    @include('admin.customers.tabs.interactions')
                </div>

                <!-- تب مدارک -->
                <div class="tab-pane fade" id="documents" role="tabpanel">
                    @include('admin.customers.tabs.documents')
                </div>

                <!-- تب مالی -->
                <div class="tab-pane fade" id="financial" role="tabpanel">
                    @include('admin.customers.tabs.financial')
                </div>
            </div>
        </div>
    </div>

    <!-- مودال افزودن تعامل -->
    @include('admin.customers.modals.add-interaction')

    <!-- مودال آپلود مدرک -->
    @include('admin.customers.modals.upload-document')
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/customers.js') }}"></script>
    <script>
        // مدیریت تب‌ها
        document.addEventListener('DOMContentLoaded', function() {
            const hash = window.location.hash;
            if (hash) {
                const triggerEl = document.querySelector(`[data-bs-target="${hash}"]`);
                if (triggerEl) {
                    new bootstrap.Tab(triggerEl).show();
                }
            }
        });

        // تایید حذف
        function confirmDelete(url) {
            if (confirm('آیا از حذف این مشتری اطمینان دارید؟ این عمل غیرقابل بازگشت است.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection
