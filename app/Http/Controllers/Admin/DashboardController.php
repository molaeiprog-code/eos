<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Contract;
use App\Models\Appointment;
use App\Models\Device;
use App\Models\Payment;
use App\Models\Branch;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index(): View
    {
        // آمار کلی
        $stats = $this->dashboardService->getAdminStats();

        // قراردادهای در حال اتمام
        $expiringContracts = Contract::active()
            ->expiringSoon()
            ->with('customer')
            ->limit(5)
            ->get();

        // نوبت‌های امروز
        $todayAppointments = Appointment::today()
            ->with(['customer', 'technician', 'service'])
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        // دستگاه‌های نیاز به تعمیر
        $devicesNeedingMaintenance = Device::needsMaintenance()
            ->with('customer')
            ->limit(5)
            ->get();

        // پرداخت‌های اخیر
        $recentPayments = Payment::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // نمودار نوبت‌های ماه جاری
        $monthlyAppointments = $this->dashboardService->getMonthlyAppointmentsChart();

        // نمودار درآمد ماهانه
        $monthlyRevenue = $this->dashboardService->getMonthlyRevenueChart();

        // اعلان‌های مهم
        $alerts = $this->dashboardService->getSystemAlerts();

        return view('admin.dashboard.index', compact(
            'stats',
            'expiringContracts',
            'todayAppointments',
            'devicesNeedingMaintenance',
            'recentPayments',
            'monthlyAppointments',
            'monthlyRevenue',
            'alerts'
        ));
    }
}
