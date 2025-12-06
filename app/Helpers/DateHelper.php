<?php

namespace App\Helpers;

use Morilog\Jalali\Jalalian;
use Carbon\Carbon;

class DateHelper
{
    /**
     * تبدیل اعداد فارسی/عربی به انگلیسی
     *
     * @param string $string
     * @return string
     */
    private static function convertNumbers(string $string): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $string = str_replace($persian, $english, $string);
        $string = str_replace($arabic, $english, $string);

        return $string;
    }

    /**
     * تبدیل تاریخ میلادی به شمسی
     *
     * @param string|Carbon|null $date
     * @param string $format
     * @return string
     */
    public static function toJalali($date, string $format = 'Y/m/d'): string
    {
        if (empty($date)) {
            return '';
        }

        try {
            if (is_string($date)) {
                $date = Carbon::parse($date);
            }

            return Jalalian::fromCarbon($date)->format($format);
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * تبدیل تاریخ شمسی به میلادی
     *
     * @param string $jalaliDate تاریخ شمسی به فرمت Y/m/d یا Y-m-d
     * @return Carbon|null
     */
    public static function toGregorian(string $jalaliDate): ?Carbon
    {
        if (empty($jalaliDate)) {
            return null;
        }

        try {
            // 🔹 تبدیل اعداد فارسی/عربی به انگلیسی
            $jalaliDate = self::convertNumbers($jalaliDate);

            // حذف کاراکترهای اضافی و جایگزینی / با -
            $jalaliDate = str_replace(['/', '\\'], '-', trim($jalaliDate));

            // تقسیم تاریخ
            $parts = explode('-', $jalaliDate);

            if (count($parts) !== 3) {
                return null;
            }

            [$year, $month, $day] = $parts;

            // تبدیل به میلادی
            $gregorian = Jalalian::fromFormat('Y-m-d', "$year-$month-$day")->toCarbon();

            return $gregorian;
        } catch (\Exception $e) {
            \Log::error('Date conversion error', [
                'input' => $jalaliDate,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * تبدیل تاریخ و زمان شمسی به میلادی
     *
     * @param string $jalaliDate تاریخ شمسی
     * @param string|null $time زمان (اختیاری)
     * @return Carbon|null
     */
    public static function toGregorianWithTime(string $jalaliDate, ?string $time = null): ?Carbon
    {
        $gregorian = self::toGregorian($jalaliDate);

        if (!$gregorian) {
            return null;
        }

        if ($time) {
            try {
                // 🔹 تبدیل اعداد زمان نیز
                $time = self::convertNumbers($time);
                [$hour, $minute] = explode(':', $time);
                $gregorian->setTime((int)$hour, (int)$minute);
            } catch (\Exception $e) {
                // در صورت خطا، زمان را تنظیم نمی‌کنیم
            }
        }

        return $gregorian;
    }

    /**
     * دریافت تاریخ امروز به شمسی
     *
     * @param string $format
     * @return string
     */
    public static function today(string $format = 'Y/m/d'): string
    {
        return Jalalian::now()->format($format);
    }

    /**
     * دریافت تاریخ و زمان الان به شمسی
     *
     * @param string $format
     * @return string
     */
    public static function now(string $format = 'Y/m/d H:i:s'): string
    {
        return Jalalian::now()->format($format);
    }

    public static function isJalali(string $date): bool
    {
        if (empty($date)) {
            return false;
        }

        // تبدیل اعداد فارسی/عربی به انگلیسی
        $date = self::convertNumbers($date);

        // بررسی فرمت تاریخ شمسی (مانند 1402/01/01 یا 1402-01-01)
        $pattern = '/^[1-9][0-9]{3}[\/\-](0?[1-9]|1[0-2])[\/\-](0?[1-9]|[12][0-9]|3[01])$/';

        return preg_match($pattern, $date) === 1;
    }

    /**
     * فرمت‌های پیش‌فرض
     */
    const FORMAT_DATE = 'Y/m/d';
    const FORMAT_DATETIME = 'Y/m/d H:i';
    const FORMAT_DATETIME_FULL = 'Y/m/d H:i:s';
    const FORMAT_DATE_PERSIAN = 'l j F Y';
}

