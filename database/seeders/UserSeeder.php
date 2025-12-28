<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // حذف کاربران موجود با استفاده از DB facade برای جلوگیری از soft delete
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // یا اگر می‌خواهید soft delete نباشد:
        // User::query()->forceDelete();

        // ایجاد شعب نمونه
        $branch1 = Branch::firstOrCreate(
            ['code' => 'BR001'],
            [
                'name' => 'شعبه مرکزی تهران',
                'address' => 'تهران، میدان انقلاب، خیابان کارگر شمالی',
                'phone' => '021-12345678',
                'is_active' => true,
                'opening_hours' => [
                    'saturday' => '08:00-17:00',
                    'sunday' => '08:00-17:00',
                    'monday' => '08:00-17:00',
                    'tuesday' => '08:00-17:00',
                    'wednesday' => '08:00-17:00',
                    'thursday' => '08:00-14:00',
                    'friday' => 'تعطیل'
                ]
            ]
        );

        $branch2 = Branch::firstOrCreate(
            ['code' => 'BR002'],
            [
                'name' => 'شعبه کرج',
                'address' => 'کرج، میدان مصلی، بلوار چمران',
                'phone' => '026-87654321',
                'is_active' => true,
                'opening_hours' => [
                    'saturday' => '08:00-17:00',
                    'sunday' => '08:00-17:00',
                    'monday' => '08:00-17:00',
                    'tuesday' => '08:00-17:00',
                    'wednesday' => '08:00-17:00',
                    'thursday' => '08:00-14:00',
                    'friday' => 'تعطیل'
                ]
            ]
        );

        // ۱. ایجاد ادمین اصلی
        $admin = User::create([
            'name' => 'مدیر سیستم',
            'email' => 'admin@elmvsanat.com',
            'password' => Hash::make('Admin@123456'),
            'phone' => '09123456789',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'email_verified_at' => now(),
            'branch_id' => $branch1->id,
            'specialties' => ['management', 'support'],
            'working_hours' => [
                'start' => '08:00',
                'end' => '17:00',
                'break_start' => '13:00',
                'break_end' => '14:00'
            ],
            'last_login_at' => now()->subDays(rand(1, 30))
        ]);

        // ۲. ایجاد مدیر شعبه
        $manager = User::create([
            'name' => 'مدیر شعبه کرج',
            'email' => 'manager@elmvsanat.com',
            'password' => Hash::make('Manager@123456'),
            'phone' => '09129876543',
            'role' => User::ROLE_MANAGER,
            'is_active' => true,
            'email_verified_at' => now(),
            'branch_id' => $branch2->id,
            'specialties' => ['supervision', 'customer_service'],
            'working_hours' => [
                'start' => '08:00',
                'end' => '17:00',
                'break_start' => '13:00',
                'break_end' => '14:00'
            ],
            'last_login_at' => now()->subDays(rand(1, 30))
        ]);

        // بروزرسانی شعبه برای مدیر
        $branch2->update(['manager_id' => $manager->id]);

        // ۳. ایجاد کارشناسان
        $technicians = [
            [
                'name' => 'کارشناس فنی ۱',
                'email' => 'tech1@elmvsanat.com',
                'password' => 'Tech1@123456',
                'phone' => '09121111111',
                'specialties' => ['installation', 'maintenance', 'attendance_devices'],
                'branch_id' => $branch1->id
            ],
            [
                'name' => 'کارشناس فنی ۲',
                'email' => 'tech2@elmvsanat.com',
                'password' => 'Tech2@123456',
                'phone' => '09122222222',
                'specialties' => ['repair', 'software', 'access_control'],
                'branch_id' => $branch1->id
            ],
            [
                'name' => 'کارشناس فنی ۳',
                'email' => 'tech3@elmvsanat.com',
                'password' => 'Tech3@123456',
                'phone' => '09123333333',
                'specialties' => ['network', 'biometric', 'training'],
                'branch_id' => $branch2->id
            ],
            [
                'name' => 'کارشناس فنی ۴',
                'email' => 'tech4@elmvsanat.com',
                'password' => 'Tech4@123456',
                'phone' => '09124444444',
                'specialties' => ['remote_support', 'consultation', 'cloud'],
                'branch_id' => $branch2->id
            ]
        ];

        foreach ($technicians as $index => $tech) {
            User::create([
                'name' => $tech['name'],
                'email' => $tech['email'],
                'password' => Hash::make($tech['password']),
                'phone' => $tech['phone'],
                'role' => User::ROLE_TECHNICIAN,
                'is_active' => true,
                'email_verified_at' => now(),
                'branch_id' => $tech['branch_id'],
                'specialties' => $tech['specialties'],
                'working_hours' => [
                    'start' => '08:00',
                    'end' => '17:00',
                    'break_start' => '13:00',
                    'break_end' => '14:00'
                ],
                'last_login_at' => now()->subDays(rand(1, 30))
            ]);
        }

        // ۴. ایجاد مشتریان
        $customers = [
            [
                'name' => 'شرکت توسعه فناوری آتیه',
                'email' => 'info@atiyeh-tech.com',
                'password' => 'Customer1@123456',
                'phone' => '02111111111',
                'company_name' => 'شرکت توسعه فناوری آتیه',
                'national_code' => '1012345678',
                'address' => 'تهران، خیابان ولیعصر، کوچه شهید محمودی'
            ],
            [
                'name' => 'کارخانه تولیدی پاکشو',
                'email' => 'admin@pakhshoo.com',
                'password' => 'Customer2@123456',
                'phone' => '02122222222',
                'company_name' => 'کارخانه تولیدی پاکشو',
                'national_code' => '1022345678',
                'address' => 'کرج، شهرک صنعتی بهارستان، بلوار مصلی'
            ],
            [
                'name' => 'آموزشگاه زبان فرزانگان',
                'email' => 'contact@farzanegan.ac.ir',
                'password' => 'Customer3@123456',
                'phone' => '02133333333',
                'company_name' => 'آموزشگاه زبان فرزانگان',
                'national_code' => '1032345678',
                'address' => 'تهران، خیابان شریعتی، نرسیده به پل سیدخندان'
            ],
            [
                'name' => 'کلینیک تخصصی آریا',
                'email' => 'reception@aryaclinic.com',
                'password' => 'Customer4@123456',
                'phone' => '02644444444',
                'company_name' => 'کلینیک تخصصی آریا',
                'national_code' => '1042345678',
                'address' => 'کرج، چهارراه هفت تیر، ساختمان پزشکان آریا'
            ],
            [
                'name' => 'فروشگاه زنجیره‌های رفاه',
                'email' => 'store@refah.com',
                'password' => 'Customer5@123456',
                'phone' => '02155555555',
                'company_name' => 'فروشگاه زنجیره‌ای رفاه',
                'national_code' => '1052345678',
                'address' => 'تهران، خیابان آزادی، جنب متروی دانشگاه شریف'
            ]
        ];

        foreach ($customers as $customer) {
            User::create([
                'name' => $customer['name'],
                'email' => $customer['email'],
                'password' => Hash::make($customer['password']),
                'phone' => $customer['phone'],
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
                'email_verified_at' => now(),
                'branch_id' => rand(1, 2) == 1 ? $branch1->id : $branch2->id,
                'last_login_at' => now()->subDays(rand(1, 90))
            ]);
        }

        $this->command->info('✅ کاربران نمونه ایجاد شدند:');
        $this->command->table(
            ['نقش', 'ایمیل', 'رمز عبور', 'تلفن'],
            [
                ['مدیر سیستم', 'admin@elmvsanat.com', 'Admin@123456', '09123456789'],
                ['مدیر شعبه', 'manager@elmvsanat.com', 'Manager@123456', '09129876543'],
                ['کارشناس ۱', 'tech1@elmvsanat.com', 'Tech1@123456', '09121111111'],
                ['کارشناس ۲', 'tech2@elmvsanat.com', 'Tech2@123456', '09122222222'],
                ['کارشناس ۳', 'tech3@elmvsanat.com', 'Tech3@123456', '09123333333'],
                ['کارشناس ۴', 'tech4@elmvsanat.com', 'Tech4@123456', '09124444444'],
                ['مشتری ۱', 'info@atiyeh-tech.com', 'Customer1@123456', '02111111111'],
                ['مشتری ۲', 'admin@pakhshoo.com', 'Customer2@123456', '02122222222'],
                ['مشتری ۳', 'contact@farzanegan.ac.ir', 'Customer3@123456', '02133333333'],
                ['مشتری ۴', 'reception@aryaclinic.com', 'Customer4@123456', '02644444444'],
                ['مشتری ۵', 'store@refah.com', 'Customer5@123456', '02155555555'],
            ]
        );
    }
}
