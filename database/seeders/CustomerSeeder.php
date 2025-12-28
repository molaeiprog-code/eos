<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // حذف مشتریان موجود
        Customer::query()->delete();

        // دریافت کاربران با نقش مشتری
        $customerUsers = User::where('role', User::ROLE_CUSTOMER)->get();
        $branches = Branch::all();
        $technicians = User::where('role', User::ROLE_TECHNICIAN)->get();

        foreach ($customerUsers as $index => $user) {
            $branch = $branches->random();
            $technician = $technicians->where('branch_id', $branch->id)->random();

            Customer::create([
                'user_id' => $user->id,
                'branch_id' => $branch->id,
                'technician_id' => $technician->id,
                'company_name' => $this->getCompanyName($index),
                'phone' => $user->phone,
                'national_code' => '10' . rand(1000000, 9999999),
                'address' => $this->getAddress($index),
                'postal_code' => rand(1111111111, 9999999999),
                'status' => 'active',
                'credit_balance' => rand(0, 5000000),
                'total_debt' => rand(0, 2000000),
                'notes' => $this->getNotes($index),
                'has_active_contract' => rand(0, 1),
                'last_contract_update' => now()->subDays(rand(1, 180))
            ]);
        }

        $this->command->info('✅ مشتریان نمونه ایجاد شدند.');
    }

    private function getCompanyName(int $index): string
    {
        $names = [
            'شرکت توسعه فناوری آتیه',
            'کارخانه تولیدی پاکشو',
            'آموزشگاه زبان فرزانگان',
            'کلینیک تخصصی آریا',
            'فروشگاه زنجیره‌ای رفاه'
        ];

        return $names[$index] ?? 'شرکت نمونه ' . ($index + 1);
    }

    private function getAddress(int $index): string
    {
        $addresses = [
            'تهران، خیابان ولیعصر، کوچه شهید محمودی',
            'کرج، شهرک صنعتی بهارستان، بلوار مصلی',
            'تهران، خیابان شریعتی، نرسیده به پل سیدخندان',
            'کرج، چهارراه هفت تیر، ساختمان پزشکان آریا',
            'تهران، خیابان آزادی، جنب متروی دانشگاه شریف'
        ];

        return $addresses[$index] ?? 'آدرس نمونه';
    }

    private function getNotes(int $index): ?string
    {
        $notes = [
            'مشتری VIP - اولویت خدمات‌دهی',
            'پرداخت‌های منظم - تخفیف ۵٪',
            'نیاز به آموزش اضافی دارد',
            'دستگاه‌های قدیمی - نیاز به ارتقاء',
            'پیشنهاد خدمات سالانه داده شده'
        ];

        return $notes[$index] ?? null;
    }
}
