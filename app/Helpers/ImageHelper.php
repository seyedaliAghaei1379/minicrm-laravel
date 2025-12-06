<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * دریافت آدرس کامل تصویر
     */
    public static function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        // اگر آدرس کامل است، همان را برگردان
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // اگر آدرس نسبی است، از storage استفاده کن
        if (str_starts_with($path, 'products/')) {
            return asset('storage/' . $path);
        }

        // برای موارد دیگر هم از storage استفاده کن
        return asset('storage/' . $path);
    }

    /**
     * ذخیره تصویر و برگرداندن مسیر
     */
    public static function store($file, string $folder = 'products'): string
    {
        if (!$file) {
            return '';
        }

        // ایجاد پوشه اگر وجود ندارد
        $path = public_path("storage/{$folder}");
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // ایجاد نام منحصر به فرد برای فایل
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // ذخیره فایل
        $file->storeAs($folder, $filename, 'public');

        return "{$folder}/{$filename}";
    }

    /**
     * حذف تصویر
     */
    public static function delete(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $fullPath = storage_path('app/public/' . $path);

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    /**
     * بررسی وجود تصویر
     */
    public static function exists(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $fullPath = storage_path('app/public/' . $path);
        return file_exists($fullPath);
    }

    /**
     * دریافت سایز تصویر
     */
    public static function getSize(string $path): string
    {
        if (!self::exists($path)) {
            return '0 KB';
        }

        $bytes = filesize(storage_path('app/public/' . $path));

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' Bytes';
        }
    }
}
