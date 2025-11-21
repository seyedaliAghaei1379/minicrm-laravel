<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes, HasStatus, Searchable;

    protected $fillable = [
        'name',
        'code',
        'address',
        'manager_id',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $searchable = ['name', 'code', 'address'];

    /**
     * مقدار پیش‌فرض
     */
    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * برچسب‌های وضعیت
     */
    protected function getStatusLabels(): array
    {
        return [
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
        ];
    }

    // ==========================================
    // Relations
    // ==========================================

    /**
     * مدیر انبار
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * دسته‌های موجودی در این انبار
     */
    public function inventoryBatches()
    {
        return $this->hasMany(InventoryBatch::class);
    }

    /**
     * تراکنش‌های انبار
     */
    public function transactions()
    {
        return $this->hasMany(WarehouseTransaction::class);
    }

    /**
     * موجودی فعلی
     */
    public function currentInventory()
    {
        return $this->hasMany(CurrentInventory::class);
    }

    // ==========================================
    // Scopes
    // ==========================================

    /**
     * فقط انبارهای فعال
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * فقط انبارهای غیرفعال
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    // ==========================================
    // Accessors
    // ==========================================

    /**
     * آیا فعال است؟
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    /**
     * برچسب فارسی وضعیت
     */
    public function getStatusLabelAttribute(): string
    {
        $labels = $this->getStatusLabels();
        return $labels[$this->status] ?? 'نامشخص';
    }

    /**
     * رنگ وضعیت برای UI
     */
    public function getStatusColorAttribute(): string
    {
        return $this->status === 'active' ? 'green' : 'gray';
    }

    /**
     * تعداد دسته‌های موجودی
     */
    public function getBatchesCountAttribute(): int
    {
        return $this->inventoryBatches()->count();
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * دریافت موجودی یک محصول در این انبار
     */
    public function getProductStock(int $productId): float
    {
        return (float) $this->currentInventory()
            ->where('product_id', $productId)
            ->sum('quantity');
    }

    /**
     * دریافت ارزش کل موجودی انبار
     */
    public function getTotalInventoryValue(): float
    {
        return (float) $this->currentInventory()
            ->with('product')
            ->get()
            ->sum(function ($item) {
                return $item->quantity * ($item->product->cost_price ?? 0);
            });
    }

    /**
     * دریافت تعداد کل اقلام موجود
     */
    public function getTotalItems(): int
    {
        return $this->currentInventory()->count();
    }

    /**
     * دریافت تعداد کل واحدها
     */
    public function getTotalUnits(): float
    {
        return (float) $this->currentInventory()->sum('physical_quantity');
    }

    /**
     * فعال‌سازی انبار
     */
    public function activate(): bool
    {
        return $this->update(['status' => 'active']);
    }

    /**
     * غیرفعال‌سازی انبار
     */
    public function deactivate(): bool
    {
        return $this->update(['status' => 'inactive']);
    }

    /**
     * بررسی امکان اضافه کردن دسته جدید
     */
    public function canAddBatch(): bool
    {
        return $this->status === 'active' && !$this->trashed();
    }
}
