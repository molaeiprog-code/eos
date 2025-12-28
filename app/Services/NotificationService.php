<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Appointment;
use App\Models\Interaction;
use App\Enums\AppointmentStatus;
use App\Events\AppointmentCreated;
use App\Events\AppointmentUpdated;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    private $smsApiUrl;
    private $smsApiKey;

    public function __construct()
    {
        $this->smsApiUrl = config('services.sms.api_url');
        $this->smsApiKey = config('services.sms.api_key');
    }

    /**
     * ارسال هشدار اتمام قرارداد
     */
    public function sendContractExpiryAlert(Contract $contract): bool
    {
        $customer = $contract->customer;
        $daysRemaining = $contract->days_remaining;

        $message = "هشدار: قرارداد {$contract->title} شما تا {$daysRemaining} روز دیگر منقضی می‌شود.";
        $message .= " تاریخ انقضا: " . verta($contract->end_date)->format('Y/m/d');
        $message .= " - شرکت علم و صنعت";

        return $this->sendSms($customer->phone, $message);
    }

    /**
     * ارسال نوتیفیکیشن تعامل
     */
    public function sendInteractionNotification(Interaction $interaction): bool
    {
        $customer = $interaction->customer;
        $typeLabel = $interaction->type_label;

        $message = "یادداشت جدید: {$interaction->subject}";
        $message .= " - نوع: {$typeLabel}";
        $message .= " - شرکت علم و صنعت";

        return $this->sendSms($customer->phone, $message);
    }

    /**
     * ارسال نوتیفیکیشن نوبت
     */
    public function sendAppointmentNotification(Appointment $appointment): bool
    {
        $customer = $appointment->customer;
        $technician = $appointment->technician;
        $date = verta($appointment->scheduled_at)->format('Y/m/d H:i');

        $message = "نوبت جدید: خدمت {$appointment->service->name}";
        $message .= " - تاریخ: {$date}";
        $message .= " - کارشناس: {$technician->name}";
        $message .= " - شرکت علم و صنعت";

        return $this->sendSms($customer->phone, $message);
    }

    /**
     * ارسال هشدار دستگاه نیاز به تعمیر
     */
    public function sendDeviceMaintenanceAlert($device, $customer): bool
    {
        $message = "هشدار: دستگاه {$device->name} نیاز به سرویس و نگهداری دارد.";
        $message .= " شماره سریال: {$device->serial_number}";
        $message .= " - شرکت علم و صنعت";

        return $this->sendSms($customer->phone, $message);
    }

    /**
     * ارسال پیامک گروهی
     */
    public function sendBulkSms(array $phones, string $message): array
    {
        $results = [];

        foreach ($phones as $phone) {
            $results[$phone] = $this->sendSms($phone, $message);
        }

        return $results;
    }

    /**
     * ارسال پیامک
     */
    private function sendSms(string $phone, string $message): bool
    {
        try {
            // استفاده از سرویس پیامک (مثال: کاوه نگار)
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->smsApiKey,
                'Content-Type' => 'application/json'
            ])->post($this->smsApiUrl, [
                'recipient' => $phone,
                'message' => $message,
                'sender' => config('app.name'),
                'priority' => 1
            ]);

            if ($response->successful()) {
                Log::info('SMS sent successfully', [
                    'phone' => $phone,
                    'message' => $message,
                    'response' => $response->json()
                ]);

                return true;
            }

            Log::error('SMS sending failed', [
                'phone' => $phone,
                'message' => $message,
                'response' => $response->body()
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('SMS sending exception', [
                'phone' => $phone,
                'message' => $message,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * ارسال نوتیفیکیشن درون برنامه‌ای
     */
    public function sendInAppNotification($userId, string $title, string $message, array $data = []): void
    {
        \App\Models\Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'read_at' => null
        ]);
    }

    /**
     * ارسال ایمیل
     */
    public function sendEmail(string $to, string $subject, string $template, array $data = []): bool
    {
        try {
            \Illuminate\Support\Facades\Mail::to($to)
                ->send(new \App\Mail\GenericMail($subject, $template, $data));

            return true;
        } catch (\Exception $e) {
            Log::error('Email sending failed', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }
}
