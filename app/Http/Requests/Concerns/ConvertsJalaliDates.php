<?php

namespace App\Http\Requests\Concerns;

use App\Helpers\DateHelper;

trait ConvertsJalaliDates
{
    /**
     * تبدیل تاریخ‌های شمسی به میلادی قبل از validation
     */
    protected function prepareForValidation(): void
    {
        $dateFields = $this->getJalaliDateFields();
        $data = [];

        foreach ($dateFields as $field) {
            if ($this->has($field) && !empty($this->input($field))) {
                $jalaliDate = $this->input($field);
                
                // اگر تاریخ به فرمت Y/m/d یا Y-m-d است
                if (preg_match('/^\d{4}[\/\-]\d{1,2}[\/\-]\d{1,2}$/', $jalaliDate)) {
                    $gregorian = DateHelper::toGregorian($jalaliDate);
                    
                    if ($gregorian) {
                        $data[$field] = $gregorian->format('Y-m-d');
                    }
                }
            }
        }

        if (!empty($data)) {
            $this->merge($data);
        }
    }

    /**
     * فیلدهای تاریخ شمسی که باید تبدیل شوند
     * این متد باید در کلاس‌های فرزند override شود
     *
     * @return array
     */
    protected function getJalaliDateFields(): array
    {
        return [];
    }
}
