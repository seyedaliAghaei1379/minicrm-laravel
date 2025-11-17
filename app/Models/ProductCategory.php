<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'icon',
        'color',
        'sort_order',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // ==========================================
    // Relations
    // ==========================================

    /**
     * دسته والد
     */
    public function parent()
    {
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

    /**
     * زیر دسته‌ها
     */
    public function children()
    {
        return $this->hasMany(ProductCategory::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * تمام زیر دسته‌ها (به صورت بازگشتی)
     */
    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    /**
     * محصولات این دسته
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    /**
     * کاربر ایجاد کننده
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ==========================================
    // Scopes
    // ==========================================

    /**
     * فقط دسته‌های فعال
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * فقط دسته‌های اصلی (بدون والد)
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * فقط زیر دسته‌ها
     */
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * مرتب‌سازی بر اساس ترتیب
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // ==========================================
    // Accessors & Mutators
    // ==========================================

    /**
     * مسیر کامل دسته‌بندی (breadcrumb)
     */
    public function getFullPathAttribute(): string
    {
        $path = [$this->name];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }

        return implode(' > ', $path);
    }

    /**
     * تعداد محصولات
     */
    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    /**
     * تعداد کل محصولات (شامل زیردسته‌ها)
     */
    public function getTotalProductsCountAttribute(): int
    {
        $count = $this->products_count;

        foreach ($this->children as $child) {
            $count += $child->total_products_count;
        }

        return $count;
    }

    /**
     * سطح عمق دسته‌بندی
     */
    public function getDepthAttribute(): int
    {
        $depth = 0;
        $parent = $this->parent;

        while ($parent) {
            $depth++;
            $parent = $parent->parent;
        }

        return $depth;
    }

    /**
     * آیا دسته والد است؟
     */
    public function getIsParentAttribute(): bool
    {
        return $this->children()->exists();
    }

    /**
     * ایجاد خودکار slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * دریافت تمام والدین
     */
    public function getAncestors(): array
    {
        $ancestors = [];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($ancestors, $parent);
            $parent = $parent->parent;
        }

        return $ancestors;
    }

    /**
     * دریافت تمام فرزندان (به صورت تخت)
     */
    public function getDescendants(): array
    {
        $descendants = [];

        foreach ($this->children as $child) {
            $descendants[] = $child;
            $descendants = array_merge($descendants, $child->getDescendants());
        }

        return $descendants;
    }

    /**
     * دریافت ID های تمام فرزندان
     */
    public function getDescendantIds(): array
    {
        return collect($this->getDescendants())->pluck('id')->toArray();
    }
}
