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

    // ==========================================
    // Relations
    // ==========================================

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function warehouseTransactions()
    {
        return $this->hasMany(WarehouseTransaction::class)
            ->where('type', 'receive');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ==========================================
    // Accessors
    // ==========================================

    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    public function getTotalPurchasesAttribute(): float
    {
        return (float) $this->warehouseTransactions()->sum('total_cost');
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'green',
            'inactive' => 'gray',
            'blocked' => 'red',
            default => 'gray'
        };
    }
}
