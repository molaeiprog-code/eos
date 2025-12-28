<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::query()->delete();

        $branches = [
            [
                'name' => 'شعبه مرکزی تهران',
                'code' => 'BR001',
                'address' => 'تهران، میدان انقلاب، خیابان کارگر شمالی، پلاک ۱۲۳',
                'phone' => '02112345678',
                'is_active' => true,
                'opening_hours' => [
                    'saturday' => '08:00-17:00',
                    'sunday' => '08:00-17:00',
                    'monday' => '08:00-17:00',
                    'tuesday' => '08:00-17:00',
                    'wednesday' => '08:00-17:00',
                    'thursday' => '08:00-14:00',
                    'friday' => 'تعطیل'
                ],
                'latitude' => 35.6892,
                'longitude' => 51.3890,
                'description' => 'شعبه مرکزی شرکت در تهران'
            ],
            [
                'name' => 'شعبه کرج',
                'code' => 'BR002',
                'address' => 'کرج، میدان مصلی، بلوار چمران، پلاک ۴۵',
                'phone' => '02687654321',
                'is_active' => true,
                'opening_hours' => [
                    'saturday' => '08:00-17:00',
                    'sunday' => '08:00-17:00',
                    'monday' => '08:00-17:00',
                    'tuesday' => '08:00-17:00',
                    'wednesday' => '08:00-17:00',
                    'thursday' => '08:00-14:00',
                    'friday' => 'تعطیل'
                ],
                'latitude' => 35.8356,
                'longitude' => 50.9627,
                'description' => 'شعبه استان البرز'
            ],
            [
                'name' => 'شعبه اصفهان',
                'code' => 'BR003',
                'address' => 'اصفهان، خیابان چهارباغ بالا، پلاک ۶۷',
                'phone' => '03111223344',
                'is_active' => true,
                'opening_hours' => [
                    'saturday' => '08:00-16:00',
                    'sunday' => '08:00-16:00',
                    'monday' => '08:00-16:00',
                    'tuesday' => '08:00-16:00',
                    'wednesday' => '08:00-16:00',
                    'thursday' => '08:00-13:00',
                    'friday' => 'تعطیل'
                ],
                'latitude' => 32.6546,
                'longitude' => 51.6680,
                'description' => 'شعبه استان اصفهان'
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }

        $this->command->info('✅ شعب نمونه ایجاد شدند.');
    }
}
