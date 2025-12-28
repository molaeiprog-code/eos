<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use App\Http\Requests\Admin\StoreAppointmentRequest;
use App\Http\Requests\Admin\UpdateAppointmentRequest;
use App\Services\AppointmentService;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService
    ) {
        $this->middleware('can:view_appointments');
    }

    public function index(Request $request): View
    {
        $query = Appointment::with(['customer', 'technician', 'service']);

        // فیلترها
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($technician = $request->query('technician_id')) {
            $query->where('technician_id', $technician);
        }

        if ($customer = $request->query('customer_id')) {
            $query->where('customer_id', $customer);
        }

        if ($date = $request->query('date')) {
            $query->whereDate('scheduled_at', $date);
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $appointments = $query->orderBy('scheduled_at', 'desc')
            ->paginate(30)
            ->appends($request->query());

        $technicians = User::where('role', 'technician')->active()->get();
        $customers = Customer::active()->get();

        return view('admin.appointments.index', compact('appointments', 'technicians', 'customers'));
    }

    public function calendar(Request $request): View
    {
        $technicians = User::where('role', 'technician')->active()->get();
        $customers = Customer::active()->get();
        $services = Service::active()->get();

        $selectedTechnician = $request->query('technician_id');
        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        return view('admin.appointments.calendar', compact(
            'technicians',
            'customers',
            'services',
            'selectedTechnician',
            'selectedDate'
        ));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()->get();
        $technicians = User::where('role', 'technician')->active()->get();
        $services = Service::active()->get();

        $customerId = $request->query('customer');
        $technicianId = $request->query('technician');
        $date = $request->query('date');

        return view('admin.appointments.create', compact(
            'customers',
            'technicians',
            'services',
            'customerId',
            'technicianId',
            'date'
        ));
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $appointment = $this->appointmentService->createAppointment($request->validated());

        return redirect()
            ->route('admin.appointments.show', $appointment)
            ->with('success', 'نوبت با موفقیت ایجاد شد.');
    }

    public function show(Appointment $appointment): View
    {
        $appointment->load([
            'customer',
            'technician',
            'service',
            'branch',
            'materials.material'
        ]);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment): View
    {
        $appointment->load(['customer', 'technician', 'service']);
        $customers = Customer::active()->get();
        $technicians = User::where('role', 'technician')->active()->get();
        $services = Service::active()->get();

        return view('admin.appointments.edit', compact(
            'appointment',
            'customers',
            'technicians',
            'services'
        ));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update($request->validated());

        return redirect()
            ->route('admin.appointments.show', $appointment)
            ->with('success', 'نوبت با موفقیت بروزرسانی شد.');
    }

    public function checkin(Appointment $appointment): RedirectResponse
    {
        if ($appointment->checkin()) {
            return back()->with('success', 'ورود کارشناس ثبت شد.');
        }

        return back()->with('error', 'امکان ثبت ورود وجود ندارد.');
    }

    public function checkout(Appointment $appointment, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_feedback' => ['nullable', 'string', 'max:1000'],
            'customer_rating' => ['nullable', 'integer', 'min:1', 'max:5']
        ]);

        if ($appointment->checkout($data)) {
            return back()->with('success', 'خروج کارشناس ثبت شد.');
        }

        return back()->with('error', 'امکان ثبت خروج وجود ندارد.');
    }

    public function cancel(Appointment $appointment, Request $request): RedirectResponse
    {
        $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:500']
        ]);

        if ($appointment->cancel(auth()->id(), $request->cancellation_reason)) {
            return back()->with('success', 'نوبت لغو شد.');
        }

        return back()->with('error', 'امکان لغو نوبت وجود ندارد.');
    }

    public function reschedule(Appointment $appointment, Request $request): RedirectResponse
    {
        $request->validate([
            'new_date_time' => ['required', 'date', 'after:now']
        ]);

        if ($appointment->reschedule($request->new_date_time)) {
            return back()->with('success', 'نوبت مجدداً زمان‌بندی شد.');
        }

        return back()->with('error', 'امکان تغییر زمان نوبت وجود ندارد.');
    }

    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'technician_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'duration' => ['nullable', 'integer', 'min:15', 'max:480']
        ]);

        $technician = User::find($request->technician_id);

        // بررسی آیا کاربر کارشناس است
        if (!$technician->isTechnician()) {
            return response()->json([
                'success' => false,
                'message' => 'کاربر انتخاب شده کارشناس نیست.'
            ], 400);
        }

        $duration = $request->duration ?? 60;

        $slots = $technician->getAvailableSlots($request->date, $duration);

        return response()->json(['slots' => $slots]);
    }
}
