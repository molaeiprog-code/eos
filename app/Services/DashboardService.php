<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Contract;
use App\Models\Appointment;
use App\Models\Device;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getAdminStats(): array
    {
        $totalCustomers = Customer::count();
        $activeContracts = Contract::active()->count();
        $todayAppointments = Appointment::today()->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $devices = Device::count();
        $devicesNeedingMaintenance = Device::needsMaintenance()->count();
        $totalRevenue = Payment::sum('amount');
        $unpaidInvoices = Invoice::unpaid()->count();

        return [
            'total_customers' => $totalCustomers,
            'active_contracts' => $activeContracts,
            'today_appointments' => $todayAppointments,
            'pending_appointments' => $pendingAppointments,
            'total_devices' => $devices,
            'devices_needing_maintenance' => $devicesNeedingMaintenance,
            'total_revenue' => $totalRevenue,
            'unpaid_invoices' => $unpaidInvoices
        ];
    }

    public function getMonthlyAppointmentsChart(): array
    {
        $data = Appointment::select(
            DB::raw('DATE(scheduled_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('scheduled_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $data->pluck('date')->map(fn($date) => verta($date)->format('Y/m/d')),
            'data' => $data->pluck('count')
        ];
    }

    public function getMonthlyRevenueChart(): array
    {
        $data = Payment::select(
            DB::raw('DATE(payment_date) as date'),
            DB::raw('SUM(amount) as total')
        )
            ->where('payment_date', '>=', now()->subDays(30))
            ->where('status', 'confirmed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $data->pluck('date')->map(fn($date) => verta($date)->format('Y/m/d')),
            'data' => $data->pluck('total')
        ];
    }

    public function getSystemAlerts(): array
    {
        $alerts = [];

        // قراردادهای در حال اتمام
        $expiringContracts = Contract::active()
            ->expiringSoon(7)
            ->count();

        if ($expiringContracts > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'قراردادهای در حال اتمام',
                'message' => "{$expiringContracts} قرارداد در 7 روز آینده منقضی می‌شود.",
                'link' => route('admin.contracts.expiring-soon')
            ];
        }

        // دستگاه‌های نیاز به تعمیر
        $maintenanceDevices = Device::needsMaintenance()->count();

        if ($maintenanceDevices > 0) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'دستگاه‌های نیاز به تعمیر',
                'message' => "{$maintenanceDevices} دستگاه نیاز به سرویس و تعمیر دارد.",
                'link' => route('admin.devices.needs-maintenance')
            ];
        }

        // فاکتورهای معوق
        $overdueInvoices = Invoice::overdue()->count();

        if ($overdueInvoices > 0) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'فاکتورهای معوق',
                'message' => "{$overdueInvoices} فاکتور پرداخت نشده وجود دارد.",
                'link' => route('admin.payments.unpaid-invoices')
            ];
        }

        // نوبت‌های در انتظار تأیید
        $pendingAppointments = Appointment::where('status', 'pending')->count();

        if ($pendingAppointments > 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'نوبت‌های در انتظار',
                'message' => "{$pendingAppointments} نوبت در انتظار تأیید است.",
                'link' => route('admin.appointments.index', ['status' => 'pending'])
            ];
        }

        return $alerts;
    }

    public function getRecentActivities(): array
    {
        // این متد می‌تواند فعالیت‌های اخیر سیستم را برگرداند
        return [];
    }
}
