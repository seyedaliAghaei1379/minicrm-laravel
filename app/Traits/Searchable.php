<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * Scope برای جستجو
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $searchableColumns = $this->getSearchableColumns();

        return $query->where(function ($q) use ($term, $searchableColumns) {
            foreach ($searchableColumns as $column) {
                $q->orWhere($column, 'LIKE', "%{$term}%");
            }
        });
    }

    /**
     * ستون‌های قابل جستجو (override در Model)
     */
    protected function getSearchableColumns(): array
    {
        return property_exists($this, 'searchable')
            ? $this->searchable
            : ['name', 'title', 'description'];
    }

    /**
     * جستجوی پیشرفته (با فیلترها)
     */
    public function scopeAdvancedSearch(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if (empty($value)) {
                continue;
            }

            if (is_array($value)) {
                $query->whereIn($field, $value);
            } else {
                $query->where($field, 'LIKE', "%{$value}%");
            }
        }

        return $query;
    }
}
