<?php

use Hekmatinasser\Verta\Verta;

if (!function_exists('toJalali')) {
    /**
     * تبدیل تاریخ میلادی به شمسی
     */
    function toJalali(?string $gregorianDate, string $format = 'Y/m/d'): string
    {
        if (!$gregorianDate) return '';

        try {
            return Verta::instance($gregorianDate)->format($format);
        } catch (\Exception $e) {
            return $gregorianDate;
        }
    }
}

if (!function_exists('toGregorian')) {
    /**
     * تبدیل تاریخ شمسی به میلادی
     */
    function toGregorian(string $jalaliDate, string $format = 'Y-m-d'): string
    {
        try {
            $v = Verta::parse($jalaliDate);
            return $v->datetime()->format($format);
        } catch (\Exception $e) {
            return $jalaliDate;
        }
    }
}

if (!function_exists('jalaliNow')) {
    /**
     * تاریخ و زمان فعلی شمسی
     */
    function jalaliNow(string $format = 'Y/m/d H:i:s'): string
    {
        return Verta::now()->format($format);
    }
}

if (!function_exists('formatJalali')) {
    /**
     * فرمت‌دهی تاریخ شمسی
     */
    function formatJalali(string $date, string $format = 'l d F Y'): string
    {
        try {
            $months = [
                'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
                'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'
            ];

            $days = [
                'شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه',
                'چهارشنبه', 'پنجشنبه', 'جمعه'
            ];

            $v = Verta::parse($date);
            $formatted = $v->format($format);

            // جایگزینی نام ماه‌ها و روزها
            foreach ($months as $index => $month) {
                $formatted = str_replace($v->format('F'), $months[$v->format('n') - 1], $formatted);
            }

            foreach ($days as $index => $day) {
                $formatted = str_replace($v->format('l'), $days[$v->format('w')], $formatted);
            }

            return $formatted;
        } catch (\Exception $e) {
            return $date;
        }
    }
}
