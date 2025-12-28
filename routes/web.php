<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{CustomerController,
    ContractController,
    ContractTypeController,
    DeviceController,
    AppointmentController,
    InteractionController,
    DocumentController,
    MaintenanceRecordController};

// Authentication Routes

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
/*Route::get('/forgot-password', [Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Email Verification Routes
Route::get('/email/verify', [Auth\VerificationController::class, 'show'])->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [Auth\VerificationController::class, 'verify'])->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/resend', [Auth\VerificationController::class, 'resend'])->middleware(['auth', 'throttle:6,1'])->name('verification.resend');

// Registration Routes (اگر نیاز باشد)
Route::get('/register', [Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [Auth\RegisterController::class, 'register']);*/

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Admin Routes Group
Route::middleware(['auth', 'role:admin,manager'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    //Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customer Routes
    Route::resource('customers', CustomerController::class);
    Route::get('customers/{customer}/contracts', [CustomerController::class, 'contracts'])->name('customers.contracts');
    Route::get('customers/{customer}/devices', [CustomerController::class, 'devices'])->name('customers.devices');
    Route::get('customers/{customer}/payment-report', [CustomerController::class, 'paymentReport'])->name('customers.payment-report');
    Route::post('customers/{customer}/interactions', [CustomerController::class, 'storeInteraction'])->name('customers.interactions.store');
    Route::post('customers/{customer}/documents', [CustomerController::class, 'storeDocument'])->name('customers.documents.store');
    Route::delete('documents/{document}', [CustomerController::class, 'destroyDocument'])->name('documents.destroy');
    Route::post('contracts/{contract}/send-expiry-alert', [CustomerController::class, 'sendContractExpiryAlert'])->name('contracts.send-expiry-alert');

    // Contract Routes
    Route::resource('contracts', ContractController::class)->except(['create']);
    Route::get('contracts/create/{customer?}', [ContractController::class, 'create'])->name('contracts.create');
    Route::get('contracts/expiring-soon', [ContractController::class, 'expiringSoon'])->name('contracts.expiring-soon');
    Route::post('contracts/{contract}/renew', [ContractController::class, 'renew'])->name('contracts.renew');

    // Contract Type Routes
    Route::resource('contract-types', ContractTypeController::class);
    Route::post('contract-types/{contract_type}/toggle-status', [ContractTypeController::class, 'toggleStatus'])->name('contract-types.toggle-status');

    // Device Routes
    Route::resource('devices', DeviceController::class)->except(['create']);
    Route::get('devices/create/{customer?}', [DeviceController::class, 'create'])->name('devices.create');
    Route::get('devices/{device}/maintenance-history', [DeviceController::class, 'maintenanceHistory'])->name('devices.maintenance-history');
    Route::post('devices/{device}/schedule-maintenance', [DeviceController::class, 'scheduleMaintenance'])->name('devices.schedule-maintenance');
    Route::get('devices/needs-maintenance', [DeviceController::class, 'needsMaintenance'])->name('devices.needs-maintenance');

    // Appointment Routes
    Route::resource('appointments', AppointmentController::class)->except(['create']);
    Route::get('appointments/create/{customer?}/{technician?}/{date?}', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::get('appointments/calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::post('appointments/{appointment}/checkin', [AppointmentController::class, 'checkin'])->name('appointments.checkin');
    Route::post('appointments/{appointment}/checkout', [AppointmentController::class, 'checkout'])->name('appointments.checkout');
    Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
    Route::get('appointments/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('appointments.available-slots');

    // Interaction Routes
    Route::resource('interactions', InteractionController::class)->only(['index', 'show', 'destroy']);
    Route::get('interactions/create/{customer?}', [InteractionController::class, 'create'])->name('interactions.create');
    Route::post('interactions', [InteractionController::class, 'store'])->name('interactions.store');

    // Document Routes
    Route::resource('documents', DocumentController::class)->only(['index', 'show', 'destroy']);
    Route::get('documents/create/{documentable_type?}/{documentable_id?}', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    // در بخش Admin Routes
    Route::resource('maintenance-records', MaintenanceRecordController::class)->except(['create']);
    Route::get('maintenance-records/create/{device?}/{technician?}', [MaintenanceRecordController::class, 'create'])->name('maintenance-records.create');
    Route::get('maintenance-records/report', [MaintenanceRecordController::class, 'report'])->name('maintenance-records.report');
    Route::get('maintenance-records/upcoming', [MaintenanceRecordController::class, 'upcoming'])->name('maintenance-records.upcoming');
    Route::get('maintenance-records/warranty', [MaintenanceRecordController::class, 'warranty'])->name('maintenance-records.warranty');
    Route::post('maintenance-records/{maintenance_record}/approve', [MaintenanceRecordController::class, 'approve'])->name('maintenance-records.approve');

    // Service Routes
    //Route::resource('services', ServiceController::class);

    // Technician Routes
    /*Route::resource('technicians', TechnicianController::class);
    Route::get('technicians/{technician}/schedule', [TechnicianController::class, 'schedule'])->name('technicians.schedule');
    Route::get('technicians/{technician}/stats', [TechnicianController::class, 'stats'])->name('technicians.stats');
    Route::post('technicians/{technician}/toggle-availability', [TechnicianController::class, 'toggleAvailability'])->name('technicians.toggle-availability');

    // Branch Routes
    Route::resource('branches', BranchController::class);

    // Payments Routes
    Route::resource('payments', PaymentController::class);
    Route::get('payments/report', [PaymentController::class, 'report'])->name('payments.report');
    Route::get('payments/unpaid-invoices', [PaymentController::class, 'unpaidInvoices'])->name('payments.unpaid-invoices');

    // Ticket Routes
    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::post('tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
    Route::post('tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');

    // Report Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/appointments', [ReportController::class, 'appointments'])->name('appointments');
        Route::get('/contracts', [ReportController::class, 'contracts'])->name('contracts');
        Route::get('/devices', [ReportController::class, 'devices'])->name('devices');
        Route::get('/technicians', [ReportController::class, 'technicians'])->name('technicians');
        Route::get('/customers', [ReportController::class, 'customers'])->name('customers');
        Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
    });

    // Settings Routes
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/update', [SettingsController::class, 'update'])->name('update');
        Route::post('/update-sms', [SettingsController::class, 'updateSms'])->name('update-sms');
        Route::post('/update-payment', [SettingsController::class, 'updatePayment'])->name('update-payment');
        Route::post('/backup', [SettingsController::class, 'backup'])->name('backup');
    });*/
});
/*
// Customer Panel Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {

    Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [Customer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');

    // Contracts
    Route::get('/contracts', [Customer\ContractController::class, 'index'])->name('contracts.index');
    Route::get('/contracts/{contract}', [Customer\ContractController::class, 'show'])->name('contracts.show');
    Route::post('/contracts/{contract}/renew', [Customer\ContractController::class, 'renew'])->name('contracts.renew');

    // Devices
    Route::get('/devices', [Customer\DeviceController::class, 'index'])->name('devices.index');
    Route::get('/devices/{device}', [Customer\DeviceController::class, 'show'])->name('devices.show');
    Route::post('/devices/{device}/request-maintenance', [Customer\DeviceController::class, 'requestMaintenance'])->name('devices.request-maintenance');

    // Appointments
    Route::get('/appointments', [Customer\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [Customer\AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [Customer\AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [Customer\AppointmentController::class, 'show'])->name('appointments.show');
    Route::put('/appointments/{appointment}', [Customer\AppointmentController::class, 'update'])->name('appointments.update');
    Route::post('/appointments/{appointment}/cancel', [Customer\AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/rate', [Customer\AppointmentController::class, 'rate'])->name('appointments.rate');

    // Payments
    Route::get('/payments', [Customer\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [Customer\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/pay-invoice/{invoice}', [Customer\PaymentController::class, 'payInvoice'])->name('payments.pay-invoice');

    // Tickets
    Route::get('/tickets', [Customer\TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [Customer\TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [Customer\TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [Customer\TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [Customer\TicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/close', [Customer\TicketController::class, 'close'])->name('tickets.close');

    // Documents
    Route::get('/documents', [Customer\DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document}/download', [Customer\DocumentController::class, 'download'])->name('documents.download');

    // Notifications
    Route::get('/notifications', [Customer\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/mark-read', [Customer\NotificationController::class, 'markRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [Customer\NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
});

// Technician Panel Routes
Route::middleware(['auth', 'role:technician'])->prefix('technician')->name('technician.')->group(function () {

    Route::get('/dashboard', [Technician\DashboardController::class, 'index'])->name('dashboard');

    // Appointments
    Route::get('/appointments', [Technician\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/today', [Technician\AppointmentController::class, 'today'])->name('appointments.today');
    Route::get('/appointments/upcoming', [Technician\AppointmentController::class, 'upcoming'])->name('appointments.upcoming');
    Route::get('/appointments/{appointment}', [Technician\AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/checkin', [Technician\AppointmentController::class, 'checkin'])->name('appointments.checkin');
    Route::post('/appointments/{appointment}/checkout', [Technician\AppointmentController::class, 'checkout'])->name('appointments.checkout');
    Route::post('/appointments/{appointment}/report', [Technician\AppointmentController::class, 'report'])->name('appointments.report');

    // Customers
    Route::get('/customers', [Technician\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [Technician\CustomerController::class, 'show'])->name('customers.show');

    // Devices
    Route::get('/devices', [Technician\DeviceController::class, 'index'])->name('devices.index');
    Route::get('/devices/{device}', [Technician\DeviceController::class, 'show'])->name('devices.show');
    Route::post('/devices/{device}/log-maintenance', [Technician\DeviceController::class, 'logMaintenance'])->name('devices.log-maintenance');

    // Profile
    Route::get('/profile', [Technician\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Technician\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/availability', [Technician\ProfileController::class, 'updateAvailability'])->name('profile.availability');

    // Reports
    Route::get('/reports', [Technician\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/performance', [Technician\ReportController::class, 'performance'])->name('reports.performance');
});*/
/*
// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');

// Appointment Booking (Public)
Route::prefix('book')->name('book.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/services', [BookingController::class, 'services'])->name('services');
    Route::get('/technicians', [BookingController::class, 'technicians'])->name('technicians');
    Route::get('/available-slots', [BookingController::class, 'availableSlots'])->name('available-slots');
    Route::post('/appointment', [BookingController::class, 'store'])->name('store');
    Route::get('/success/{appointment}', [BookingController::class, 'success'])->name('success');
});

// API Routes (for mobile app)
Route::prefix('api/v1')->name('api.')->group(function () {
    Route::post('/auth/login', [Api\AuthController::class, 'login']);
    Route::post('/auth/register', [Api\AuthController::class, 'register']);
    Route::post('/auth/logout', [Api\AuthController::class, 'logout'])->middleware('auth:sanctum');

    Route::middleware('auth:sanctum')->group(function () {
        // Profile
        Route::get('/profile', [Api\ProfileController::class, 'show']);
        Route::put('/profile', [Api\ProfileController::class, 'update']);

        // Appointments
        Route::get('/appointments', [Api\AppointmentController::class, 'index']);
        Route::post('/appointments', [Api\AppointmentController::class, 'store']);
        Route::get('/appointments/{appointment}', [Api\AppointmentController::class, 'show']);
        Route::put('/appointments/{appointment}', [Api\AppointmentController::class, 'update']);
        Route::delete('/appointments/{appointment}', [Api\AppointmentController::class, 'destroy']);

        // Contracts
        Route::get('/contracts', [Api\ContractController::class, 'index']);
        Route::get('/contracts/{contract}', [Api\ContractController::class, 'show']);

        // Devices
        Route::get('/devices', [Api\DeviceController::class, 'index']);
        Route::get('/devices/{device}', [Api\DeviceController::class, 'show']);

        // Payments
        Route::get('/payments', [Api\PaymentController::class, 'index']);
        Route::post('/payments', [Api\PaymentController::class, 'store']);

        // Tickets
        Route::get('/tickets', [Api\TicketController::class, 'index']);
        Route::post('/tickets', [Api\TicketController::class, 'store']);
        Route::get('/tickets/{ticket}', [Api\TicketController::class, 'show']);
        Route::post('/tickets/{ticket}/reply', [Api\TicketController::class, 'reply']);

        // Notifications
        Route::get('/notifications', [Api\NotificationController::class, 'index']);
        Route::post('/notifications/{notification}/read', [Api\NotificationController::class, 'markRead']);

        // Documents
        Route::get('/documents', [Api\DocumentController::class, 'index']);
        Route::get('/documents/{document}/download', [Api\DocumentController::class, 'download']);
    });
});*/
