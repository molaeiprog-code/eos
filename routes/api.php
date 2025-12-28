<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API Routes (for KMM mobile app)
/*Route::prefix('v1')->group(function () {

    // Authentication
    Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::post('/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/verify-otp', [App\Http\Controllers\Api\AuthController::class, 'verifyOtp']);
    Route::post('/forgot-password', [App\Http\Controllers\Api\AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [App\Http\Controllers\Api\AuthController::class, 'resetPassword']);

    // Protected Routes
    Route::middleware(['auth:sanctum'])->group(function () {

        // Logout
        Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);

        // Profile
        Route::get('/profile', [App\Http\Controllers\Api\ProfileController::class, 'show']);
        Route::put('/profile', [App\Http\Controllers\Api\ProfileController::class, 'update']);
        Route::post('/profile/avatar', [App\Http\Controllers\Api\ProfileController::class, 'updateAvatar']);

        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Api\DashboardController::class, 'index']);

        // Appointments
        Route::apiResource('appointments', App\Http\Controllers\Api\AppointmentController::class);
        Route::post('/appointments/{appointment}/cancel', [App\Http\Controllers\Api\AppointmentController::class, 'cancel']);
        Route::post('/appointments/{appointment}/rate', [App\Http\Controllers\Api\AppointmentController::class, 'rate']);
        Route::get('/available-slots', [App\Http\Controllers\Api\AppointmentController::class, 'availableSlots']);

        // Contracts
        Route::apiResource('contracts', App\Http\Controllers\Api\ContractController::class)->only(['index', 'show']);
        Route::post('/contracts/{contract}/renew-request', [App\Http\Controllers\Api\ContractController::class, 'renewRequest']);

        // Devices
        Route::apiResource('devices', App\Http\Controllers\Api\DeviceController::class)->only(['index', 'show']);
        Route::post('/devices/{device}/maintenance-request', [App\Http\Controllers\Api\DeviceController::class, 'maintenanceRequest']);

        // Payments
        Route::apiResource('payments', App\Http\Controllers\Api\PaymentController::class)->only(['index', 'show']);
        Route::get('/invoices', [App\Http\Controllers\Api\PaymentController::class, 'invoices']);
        Route::post('/payments/create', [App\Http\Controllers\Api\PaymentController::class, 'createPayment']);

        // Tickets
        Route::apiResource('tickets', App\Http\Controllers\Api\TicketController::class);
        Route::post('/tickets/{ticket}/reply', [App\Http\Controllers\Api\TicketController::class, 'reply']);
        Route::post('/tickets/{ticket}/close', [App\Http\Controllers\Api\TicketController::class, 'close']);

        // Documents
        Route::apiResource('documents', App\Http\Controllers\Api\DocumentController::class)->only(['index', 'show']);
        Route::get('/documents/{document}/download', [App\Http\Controllers\Api\DocumentController::class, 'download']);

        // Notifications
        Route::apiResource('notifications', App\Http\Controllers\Api\NotificationController::class)->only(['index', 'show']);
        Route::post('/notifications/{notification}/read', [App\Http\Controllers\Api\NotificationController::class, 'markRead']);
        Route::post('/notifications/mark-all-read', [App\Http\Controllers\Api\NotificationController::class, 'markAllRead']);

        // Settings
        Route::get('/settings', [App\Http\Controllers\Api\SettingsController::class, 'index']);
        Route::put('/settings', [App\Http\Controllers\Api\SettingsController::class, 'update']);

        // SMS/Notification Preferences
        Route::get('/notification-preferences', [App\Http\Controllers\Api\NotificationController::class, 'preferences']);
        Route::put('/notification-preferences', [App\Http\Controllers\Api\NotificationController::class, 'updatePreferences']);

        // Push Notification Token
        Route::post('/push-token', [App\Http\Controllers\Api\NotificationController::class, 'updatePushToken']);
    });

    // Public Routes
    Route::get('/services', [App\Http\Controllers\Api\ServiceController::class, 'index']);
    Route::get('/services/{service}', [App\Http\Controllers\Api\ServiceController::class, 'show']);
    Route::get('/technicians', [App\Http\Controllers\Api\TechnicianController::class, 'index']);
    Route::get('/technicians/{technician}', [App\Http\Controllers\Api\TechnicianController::class, 'show']);
    Route::get('/branches', [App\Http\Controllers\Api\BranchController::class, 'index']);
    Route::post('/contact', [App\Http\Controllers\Api\ContactController::class, 'send']);
});*/
