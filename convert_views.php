<?php

/**
 * اسکریپت تبدیل خودکار View ها به Layout جدید
 * 
 * این اسکریپت تمام فایل‌های blade که از x-app-layout استفاده می‌کنند را
 * به layout جدید sidebar تبدیل می‌کند
 */

$directories = [
    'resources/views/customers',
    'resources/views/orders',
    'resources/views/products',
    'resources/views/suppliers',
    'resources/views/inventory',
    'resources/views/expenses',
    'resources/views/users',
];

$excludeFiles = [
    'resources/views/dashboard.blade.php', // قبلاً تبدیل شده
    'resources/views/orders/print.blade.php', // فاکتور چاپی
];

function convertView($filePath) {
    $content = file_get_contents($filePath);
    
    // اگر قبلاً تبدیل شده، skip کن
    if (strpos($content, "@extends('layouts.sidebar')") !== false) {
        echo "✓ Already converted: $filePath\n";
        return false;
    }
    
    // اگر x-app-layout نداره، skip کن
    if (strpos($content, '<x-app-layout>') === false) {
        echo "- Skipped (no x-app-layout): $filePath\n";
        return false;
    }
    
    // استخراج عنوان از header
    preg_match('/<h2[^>]*>(.*?)<\/h2>/s', $content, $titleMatch);
    $title = $titleMatch[1] ?? 'صفحه';
    $title = strip_tags($title);
    $title = trim($title);
    
    // حذف x-app-layout و header
    $content = preg_replace('/<x-app-layout>.*?<\/x-slot>/s', '', $content);
    $content = str_replace('</x-app-layout>', '', $content);
    
    // حذف wrapper های اضافی
    $content = preg_replace('/<div class="py-12">.*?<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">/s', '', $content);
    $content = preg_replace('/<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">/s', '<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">', $content);
    
    // حذف closing div های اضافی از انتها
    $content = preg_replace('/\s*<\/div>\s*<\/div>\s*<\/div>\s*$/', '', $content);
    
    // اضافه کردن header جدید
    $newHeader = "@extends('layouts.sidebar')\n\n";
    $newHeader .= "@section('title', '$title')\n";
    $newHeader .= "@section('page-title', '$title')\n\n";
    $newHeader .= "@section('content')\n";
    
    $content = $newHeader . trim($content) . "\n@endsection\n";
    
    // ذخیره فایل
    file_put_contents($filePath, $content);
    echo "✓ Converted: $filePath\n";
    return true;
}

$converted = 0;
$skipped = 0;

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        echo "! Directory not found: $dir\n";
        continue;
    }
    
    $files = glob($dir . '/*.blade.php');
    
    foreach ($files as $file) {
        if (in_array($file, $excludeFiles)) {
            echo "- Excluded: $file\n";
            $skipped++;
            continue;
        }
        
        if (convertView($file)) {
            $converted++;
        } else {
            $skipped++;
        }
    }
}

echo "\n";
echo "========================================\n";
echo "Summary:\n";
echo "Converted: $converted files\n";
echo "Skipped: $skipped files\n";
echo "========================================\n";
echo "\nNote: Please review the converted files manually!\n";
echo "Some files may need manual adjustments.\n";
?>
