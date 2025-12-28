<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class SmsService
{
    private $apiUrl;
    private $apiKey;
    private $secretKey;
    private $senderNumber;

    public function __construct()
    {
        $this->apiUrl = config('services.sms.api_url', 'https://api.sms.ir/v1/send/bulk');
        $this->apiKey = config('services.sms.api_key');
        $this->secretKey = config('services.sms.secret_key');
        $this->senderNumber = config('services.sms.sender_number');
    }

    /**
     * ارسال پیامک تکی
     */
    public function send(string $phone, string $message, array $options = []): array
    {
        try {
            // حذف صفر اول اگر وجود دارد
            $phone = $this->normalizePhoneNumber($phone);

            // بررسی نرخ ارسال برای جلوگیری از اسپم
            if (!$this->checkRateLimit($phone)) {
                throw new \Exception('محدودیت نرخ ارسال پیامک');
            }

            // ارسال به API
            $response = $this->sendToApi([$phone], $message, $options);

            // ذخیره لاگ
            $this->logSms($phone, $message, $response['success'] ?? false, $response);

            return $response;
        } catch (\Exception $e) {
            Log::error('SMS sending failed', [
                'phone' => $phone,
                'message' => $message,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'tracking_id' => null
            ];
        }
    }

    /**
     * ارسال پیامک گروهی
     */
    public function sendBulk(array $phones, string $message, array $options = []): array
    {
        try {
            // نرمال‌سازی شماره‌ها
            $normalizedPhones = array_map([$this, 'normalizePhoneNumber'], $phones);

            // ارسال به API
            $response = $this->sendToApi($normalizedPhones, $message, $options);

            // ذخیره لاگ برای هر شماره
            foreach ($normalizedPhones as $phone) {
                $this->logSms($phone, $message, $response['success'] ?? false, $response);
            }

            return $response;
        } catch (\Exception $e) {
            Log::error('Bulk SMS sending failed', [
                'phones' => $phones,
                'message' => $message,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'failed_count' => count($phones)
            ];
        }
    }

    /**
     * ارسال پیامک الگو (Template)
     */
    public function sendWithTemplate(string $phone, int $templateId, array $parameters): array
    {
        try {
            $phone = $this->normalizePhoneNumber($phone);

            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey,
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}/verify", [
                'mobile' => $phone,
                'templateId' => $templateId,
                'parameters' => $parameters
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Template SMS sending failed', [
                'phone' => $phone,
                'template_id' => $templateId,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * بررسی وضعیت پیامک
     */
    public function getStatus(string $trackingId): array
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey
            ])->get("{$this->apiUrl}/track/{$trackingId}");

            return $response->json();
        } catch (\Exception $e) {
            Log::error('SMS status check failed', [
                'tracking_id' => $trackingId,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * دریافت اعتبار حساب
     */
    public function getCredit(): float
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey
            ])->get("{$this->apiUrl}/credit");

            $data = $response->json();

            return $data['credit'] ?? 0;
        } catch (\Exception $e) {
            Log::error('SMS credit check failed', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * ارسال به API
     */
    private function sendToApi(array $phones, string $message, array $options): array
    {
        $payload = [
            'lineNumber' => $this->senderNumber,
            'messageText' => $message,
            'mobiles' => $phones,
            'sendDateTime' => $options['send_at'] ?? null
        ];

        $response = Http::withHeaders([
            'X-API-KEY' => $this->apiKey,
            'ACCEPT' => 'application/json',
            'Content-Type' => 'application/json'
        ])->post($this->apiUrl, $payload);

        if ($response->successful()) {
            $data = $response->json();

            return [
                'success' => true,
                'tracking_id' => $data['batchKey'] ?? null,
                'message_id' => $data['messageIds'] ?? [],
                'credit_used' => count($phones),
                'data' => $data
            ];
        }

        throw new \Exception('API Error: ' . $response->body());
    }

    /**
     * نرمال‌سازی شماره تلفن
     */
    private function normalizePhoneNumber(string $phone): string
    {
        // حذف فاصله و کاراکترهای غیرعددی
        $phone = preg_replace('/\D/', '', $phone);

        // حذف صفر اول
        if (str_starts_with($phone, '0')) {
            $phone = substr($phone, 1);
        }

        // اضافه کردن پیشوند کشور
        if (!str_starts_with($phone, '98')) {
            $phone = '98' . $phone;
        }

        return $phone;
    }

    /**
     * بررسی محدودیت نرخ ارسال
     */
    private function checkRateLimit(string $phone): bool
    {
        $key = "sms_rate_limit:{$phone}";
        $maxAttempts = 5; // حداکثر 5 پیامک در ساعت
        $decayMinutes = 60;

        $attempts = Cache::get($key, 0);

        if ($attempts >= $maxAttempts) {
            return false;
        }

        Cache::put($key, $attempts + 1, $decayMinutes * 60);

        return true;
    }

    /**
     * ذخیره لاگ پیامک
     */
    private function logSms(string $phone, string $message, bool $success, array $response): void
    {
        \App\Models\SmsLog::create([
            'phone' => $phone,
            'message' => $message,
            'success' => $success,
            'response' => $response,
            'sent_by' => auth()->id() ?? null,
            'ip_address' => request()->ip()
        ]);
    }

    /**
     * ارسال پیامک تأیید نوبت
     */
    public function sendAppointmentConfirmation(string $phone, array $appointmentData): array
    {
        $message = "✅ نوبت شما ثبت شد\n";
        $message .= "📅 تاریخ: {$appointmentData['date']}\n";
        $message .= "🕐 ساعت: {$appointmentData['time']}\n";
        $message .= "👨‍💼 کارشناس: {$appointmentData['technician']}\n";
        $message .= "📍 آدرس: {$appointmentData['address']}\n";
        $message .= "📞 تلفن پشتیبانی: 021-12345678";

        return $this->send($phone, $message);
    }

    /**
     * ارسال یادآوری نوبت
     */
    public function sendAppointmentReminder(string $phone, array $appointmentData): array
    {
        $message = "⏰ یادآوری نوبت\n";
        $message .= "نوبت شما فردا مورخ {$appointmentData['date']} ";
        $message .= "ساعت {$appointmentData['time']} می‌باشد.\n";
        $message .= "لطفاً سر وقت حاضر شوید.";

        return $this->send($phone, $message);
    }

    /**
     * ارسال هشدار اتمام قرارداد
     */
    public function sendContractExpiryAlert(string $phone, array $contractData): array
    {
        $message = "⚠️ هشدار اتمام قرارداد\n";
        $message .= "قرارداد {$contractData['title']} ";
        $message .= "تا {$contractData['days_remaining']} روز دیگر منقضی می‌شود.\n";
        $message .= "تاریخ انقضا: {$contractData['expiry_date']}";

        return $this->send($phone, $message);
    }
}
