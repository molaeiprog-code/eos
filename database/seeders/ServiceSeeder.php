<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::query()->delete();

        $services = [
            [
                'name' => 'نصب دستگاه حضور و غیاب',
                'category' => 'installation',
                'duration_minutes' => 120,
                'base_price' => 1500000,
                'requires_technician' => true,
                'can_be_remote' => false,
                'features' => ['installation', 'configuration', 'training'],
                'description' => 'نصب و راه‌اندازی کامل دستگاه حضور و غیاب شامل سیم‌کشی، تنظیمات و آموزش کاربر'
            ],
            [
                'name' => 'سرویس دوره‌ای دستگاه',
                'category' => 'maintenance',
                'duration_minutes' => 60,
                'base_price' => 500000,
                'requires_technician' => true,
                'can_be_remote' => false,
                'features' => ['cleaning', 'checkup', 'report'],
                'description' => 'بازدید دوره‌ای، تمیزکاری و بررسی سلامت دستگاه'
            ],
            [
                'name' => 'تعمیر دستگاه خراب',
                'category' => 'maintenance',
                'duration_minutes' => 180,
                'base_price' => 2500000,
                'requires_technician' => true,
                'can_be_remote' => false,
                'features' => ['diagnosis', 'repair', 'testing'],
                'description' => 'عیب‌یابی و تعمیر دستگاه‌های حضور و غیاب و کنترل تردد'
            ],
            [
                'name' => 'پشتیبانی از راه دور',
                'category' => 'support',
                'duration_minutes' => 30,
                'base_price' => 200000,
                'requires_technician' => false,
                'can_be_remote' => true,
                'features' => ['remote_access', 'troubleshooting', 'configuration'],
                'description' => 'راه‌اندازی و پشتیبانی نرم‌افزار از طریق ارتباط ریموت'
            ],
            [
                'name' => 'آموزش کاربران',
                'category' => 'training',
                'duration_minutes' => 90,
                'base_price' => 800000,
                'requires_technician' => true,
                'can_be_remote' => true,
                'features' => ['training', 'qna', 'documentation'],
                'description' => 'آموزش کامل استفاده از سیستم برای مدیران و کاربران'
            ],
            [
                'name' => 'مشاوره ارتقاء سیستم',
                'category' => 'consultation',
                'duration_minutes' => 60,
                'base_price' => 1000000,
                'requires_technician' => false,
                'can_be_remote' => true,
                'features' => ['consultation', 'planning', 'proposal'],
                'description' => 'مشاوره تخصصی برای ارتقاء و توسعه سیستم حضور و غیاب'
            ],
            [
                'name' => 'نصب نرم‌افزار گزارش‌گیری',
                'category' => 'installation',
                'duration_minutes' => 90,
                'base_price' => 1200000,
                'requires_technician' => false,
                'can_be_remote' => true,
                'features' => ['software_install', 'configuration', 'training'],
                'description' => 'نصب و تنظیم نرم‌افزار گزارش‌گیری پیشرفته'
            ],
            [
                'name' => 'کالیبراسیون دستگاه',
                'category' => 'maintenance',
                'duration_minutes' => 45,
                'base_price' => 400000,
                'requires_technician' => true,
                'can_be_remote' => false,
                'features' => ['calibration', 'testing', 'certification'],
                'description' => 'کالیبراسیون و تنظیم دقیق سنسورهای دستگاه'
            ],
            [
                'name' => 'پشتیبانی اضطراری',
                'category' => 'support',
                'duration_minutes' => 240,
                'base_price' => 4000000,
                'requires_technician' => true,
                'can_be_remote' => false,
                'features' => ['emergency', 'fast_response', 'guarantee'],
                'description' => 'خدمات پشتیبانی اضطراری در کمتر از ۲ ساعت'
            ],
            [
                'name' => 'مهاجرت داده',
                'category' => 'other',
                'duration_minutes' => 180,
                'base_price' => 3000000,
                'requires_technician' => false,
                'can_be_remote' => true,
                'features' => ['data_migration', 'backup', 'verification'],
                'description' => 'انتقال داده‌ها از سیستم قدیمی به جدید'
            ],
        ];

        foreach ($services as $index => $service) {
            Service::create([
                'name' => $service['name'],
                'slug' => Str::slug($service['name']),
                'description' => $service['description'],
                'category' => $service['category'],
                'duration_minutes' => $service['duration_minutes'],
                'base_price' => $service['base_price'],
                'is_active' => true,
                'requires_technician' => $service['requires_technician'],
                'can_be_remote' => $service['can_be_remote'],
                'sort_order' => $index + 1,
                'features' => $service['features']
            ]);
        }

        $this->command->info('✅ خدمات نمونه ایجاد شدند.');
    }
}
