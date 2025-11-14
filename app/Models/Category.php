<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes, HasStatus, Searchable;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'status', // active, inactive
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected $searchable = ['name', 'slug', 'description'];

    // ==========================================
    // Relations
    // ==========================================

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeRootCategories($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // ==========================================
    // Accessors
    // ==========================================

    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    public function getIsParentAttribute(): bool
    {
        return $this->children()->exists();
    }
}
