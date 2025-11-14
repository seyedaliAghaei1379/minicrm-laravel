<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasCategories
{
    /**
     * Scope برای فیلتر بر اساس دسته‌بندی
     */
    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Scope برای دسته‌بندی‌های متعدد
     */
    public function scopeInCategories(Builder $query, array $categories): Builder
    {
        return $query->whereIn('category', $categories);
    }

    /**
     * دریافت تمام دسته‌بندی‌های یونیک
     */
    public static function getAllCategories(): array
    {
        return static::query()
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values()
            ->toArray();
    }

    /**
     * تعداد آیتم‌ها در هر دسته
     */
    public static function getCategoryCounts(): array
    {
        return static::query()
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
    }

    /**
     * چک کردن اینکه آیا به دسته خاصی تعلق داره
     */
    public function isInCategory(string $category): bool
    {
        return $this->category === $category;
    }

    /**
     * تغییر دسته‌بندی
     */
    public function changeCategory(string $newCategory): bool
    {
        $this->category = $newCategory;
        return $this->save();
    }
}
