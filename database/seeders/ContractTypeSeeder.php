<?php

namespace Database\Seeders;

use App\Models\ContractType;
use Illuminate\Database\Seeder;

class ContractTypeSeeder extends Seeder
{
    public function run(): void
    {
        ContractType::query()->delete();

        $types = [
            [
                'name' => 'پشتیبانی طلایی',
                'description' => 'پشتیبانی کامل با اولویت خدمات‌دهی',
                'features' => [
                    'remote_support',
                    'onsite_support',
                    'hardware_maintenance',
                    'software_updates',
                    'emergency_support',
                    'training',
                    'reports',
                    'customization'
                ],
                'default_duration_days' => 365,
                'default_amount' => 15000000,
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'پشتیبانی نقره‌ای',
                'description' => 'پشتیبانی نیمه‌وقت با خدمات محدود',
                'features' => [
                    'remote_support',
                    'software_updates',
                    'reports'
                ],
                'default_duration_days' => 180,
                'default_amount' => 8000000,
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'نگهداری سخت‌افزار',
                'description' => 'نگهداری و تعمیرات سخت‌افزاری',
                'features' => [
                    'hardware_maintenance',
                    'emergency_support'
                ],
                'default_duration_days' => 365,
                'default_amount' => 10000000,
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'پشتیبانی نرم‌افزار',
                'description' => 'پشتیبانی و آپدیت نرم‌افزار',
                'features' => [
                    'remote_support',
                    'software_updates',
                    'customization'
                ],
                'default_duration_days' => 365,
                'default_amount' => 7000000,
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'خدمات آموزشی',
                'description' => 'آموزش و مشاوره کاربران',
                'features' => [
                    'training',
                    'consultation'
                ],
                'default_duration_days' => 90,
                'default_amount' => 3000000,
                'is_active' => true,
                'sort_order' => 5
            ],
        ];

        foreach ($types as $type) {
            ContractType::create($type);
        }

        $this->command->info('✅ انواع قرارداد نمونه ایجاد شدند.');
    }
}
