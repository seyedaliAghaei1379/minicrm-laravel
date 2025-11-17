<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\HasAuditLog;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes, HasStatus, HasAuditLog, Searchable;

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'tax_number',
        'contact_person',
        'website',
        'notes',
        'status', // active, inactive, blocked
        'balance',
        'payment_terms',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $searchable = ['name', 'company_name', 'email', 'phone', 'tax_number'];

    /**
     * برچسب‌های وضعیت
     */
    protected function getStatusLabels(): array
    {
        return [
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'blocked' => 'مسدود شده',
        ];
    }

    /**
     * مقدار پیش‌فرض برای status
     */
    protected $attributes = [
        'status' => 'active',
        'balance' => 0,
    ];

    // ==========================================
    // Relations
    // ==========================================

    /**
     * محصولات مرتبط با تامین‌کننده
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * تراکنش‌های دریافت از تامین‌کننده
     */
    public function warehouseTransactions()
    {
        return $this->hasMany(WarehouseTransaction::class)
            ->where('type', 'receive');
    }

    /**
     * دسته‌های موجودی دریافت شده از این تامین‌کننده
     */
    public function inventoryBatches()
    {
        return $this->hasMany(InventoryBatch::class);
    }

    // ==========================================
    // Scopes
    // ==========================================

    /**
     * فقط تامین‌کنندگان فعال
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * فقط تامین‌کنندگان غیرفعال
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * فقط تامین‌کنندگان مسدود شده
     */
    public function scopeBlocked($query)
    {
        return $query->where('status', 'blocked');
    }

    /**
     * تامین‌کنندگان با بدهی
     */
    public function scopeWithDebt($query)
    {
        return $query->where('balance', '<', 0);
    }

    /**
     * تامین‌کنندگان با اعتبار
     */
    public function scopeWithCredit($query)
    {
        return $query->where('balance', '>', 0);
    }

    // ==========================================
    // Accessors
    // ==========================================

    /**
     * تعداد محصولات
     */
    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    /**
     * مجموع خریدها
     */
    public function getTotalPurchasesAttribute(): float
    {
        return (float) $this->warehouseTransactions()->sum('total_cost');
    }

    /**
     * رنگ وضعیت برای UI
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'green',
            'inactive' => 'gray',
            'blocked' => 'red',
            default => 'gray'
        };
    }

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

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * فعال‌سازی تامین‌کننده
     */
    public function activate(): bool
    {
        return $this->update(['status' => 'active']);
    }

    /**
     * غیرفعال‌سازی تامین‌کننده
     */
    public function deactivate(): bool
    {
        return $this->update(['status' => 'inactive']);
    }

    /**
     * مسدود کردن تامین‌کننده
     */
    public function block(): bool
    {
        return $this->update(['status' => 'blocked']);
    }

    /**
     * افزودن به موجودی حساب
     */
    public function addBalance(float $amount): bool
    {
        return $this->increment('balance', $amount);
    }

    /**
     * کسر از موجودی حساب
     */
    public function subtractBalance(float $amount): bool
    {
        return $this->decrement('balance', $amount);
    }

    /**
     * آیا می‌تواند سفارش جدید بگیرد؟
     */
    public function canReceiveOrders(): bool
    {
        return $this->status === 'active' && $this->trashed() === false;
    }
}
