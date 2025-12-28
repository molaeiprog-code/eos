<?php

namespace Database\Seeders;

use App\Models\DeviceModel;
use Illuminate\Database\Seeder;

class DeviceModelSeeder extends Seeder
{
    public function run(): void
    {
        DeviceModel::query()->delete();

        $models = [
            [
                'name' => 'ZKTeco BioTime 8.0',
                'manufacturer' => 'ZKTeco',
                'category' => 'attendance',
                'type' => 'fingerprint',
                'description' => 'دستگاه حضور و غیاب پیشرفته با قابلیت تشخیص اثر انگشت',
                'specifications' => [
                    'users_capacity' => 3000,
                    'fingerprint_capacity' => 10000,
                    'display' => '2.8 اینچ رنگی',
                    'connectivity' => 'USB, TCP/IP, WiFi',
                    'power' => 'DC 12V/2A'
                ],
                'default_warranty_months' => 24,
                'is_active' => true,
                'support_documentation' => [
                    'manual' => '/documents/zkt-biotime-manual.pdf',
                    'drivers' => '/drivers/zkt-biotime-drivers.zip',
                    'software' => '/software/zkt-biotime-software.exe'
                ],
                'image_url' => '/images/devices/zkt-biotime.jpg'
            ],
            [
                'name' => 'Hikvision DS-K1T671',
                'manufacturer' => 'Hikvision',
                'category' => 'access_control',
                'type' => 'face',
                'description' => 'سیستم کنترل تردد با تشخیص چهره',
                'specifications' => [
                    'users_capacity' => 50000,
                    'face_capacity' => 50000,
                    'recognition_speed' => '0.2 ثانیه',
                    'display' => '7 اینچ لمسی',
                    'connectivity' => 'TCP/IP, PoE'
                ],
                'default_warranty_months' => 36,
                'is_active' => true,
                'support_documentation' => [
                    'manual' => '/documents/hik-dsk1t671-manual.pdf',
                    'software' => '/software/hikvision-ac-software.exe'
                ],
                'image_url' => '/images/devices/hik-dsk1t671.jpg'
            ],
            [
                'name' => 'Suprema BioStation 2',
                'manufacturer' => 'Suprema',
                'category' => 'biometric',
                'type' => 'fingerprint',
                'description' => 'دستگاه بیومتریک ترکیبی اثر انگشت و کارت',
                'specifications' => [
                    'users_capacity' => 10000,
                    'fingerprint_capacity' => 50000,
                    'card_capacity' => 10000,
                    'display' => '3.5 اینچ رنگی',
                    'connectivity' => 'TCP/IP, Wiegand, RS-485'
                ],
                'default_warranty_months' => 24,
                'is_active' => true,
                'support_documentation' => [
                    'manual' => '/documents/suprema-biostation2-manual.pdf',
                    'software' => '/software/suprema-biostation-software.exe'
                ],
                'image_url' => '/images/devices/suprema-biostation2.jpg'
            ],
            [
                'name' => 'Time Attendance Pro v3.0',
                'manufacturer' => 'Elm vs Sanat',
                'category' => 'software',
                'type' => 'desktop',
                'description' => 'نرم‌افزار جامع مدیریت حضور و غیاب',
                'specifications' => [
                    'version' => '3.0.1',
                    'database' => 'SQL Server, MySQL',
                    'users_limit' => 'نامحدود',
                    'os_support' => 'Windows 10/11, Windows Server',
                    'features' => ['reports', 'shifts', 'overtime', 'payroll']
                ],
                'default_warranty_months' => 12,
                'is_active' => true,
                'support_documentation' => [
                    'manual' => '/documents/tap-v3-manual.pdf',
                    'installation' => '/documents/tap-install-guide.pdf',
                    'update' => '/updates/tap-v3-update.zip'
                ],
                'image_url' => '/images/software/tap-v3.png'
            ],
            [
                'name' => 'Cloud Attendance System',
                'manufacturer' => 'Elm vs Sanat',
                'category' => 'software',
                'type' => 'cloud',
                'description' => 'سیستم ابری حضور و غیاب',
                'specifications' => [
                    'version' => '1.0',
                    'storage' => '10GB',
                    'users_limit' => 1000,
                    'mobile_app' => true,
                    'features' => ['real_time', 'mobile', 'analytics', 'api']
                ],
                'default_warranty_months' => 12,
                'is_active' => true,
                'support_documentation' => [
                    'user_guide' => '/documents/cloud-attendance-guide.pdf',
                    'api_docs' => '/documents/cloud-api-docs.pdf'
                ],
                'image_url' => '/images/software/cloud-attendance.png'
            ],
        ];

        foreach ($models as $model) {
            DeviceModel::create($model);
        }

        $this->command->info('✅ مدل‌های دستگاه نمونه ایجاد شدند.');
    }
}
