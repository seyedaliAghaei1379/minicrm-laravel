<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\HasApproval;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseTransaction extends Model
{
    use HasFactory, SoftDeletes, HasStatus, HasApproval, HasAuditLog;

    protected $fillable = [
        'transaction_type', // IN, OUT, TRANSFER, ADJUSTMENT
        'product_id',
        'warehouse_id',
        'quantity',
        'reference_type', // PURCHASE, SALE, PRODUCTION, RETURN
        'reference_id',
        'status', // PENDING, APPROVED, REJECTED
        'physical_verified',
        'financial_verified',
        'created_by',
        'approved_by',
        'verified_by',
        'transaction_date',
        'notes',
        'approved_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'physical_verified' => 'boolean',
        'financial_verified' => 'boolean',
        'transaction_date' => 'date',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ==========================================
    // Relations
    // ==========================================

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeByType($query, string $type)
    {
        return $query->where('transaction_type', $type);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'APPROVED');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'REJECTED');
    }

    public function scopePhysicalVerified($query)
    {
        return $query->where('physical_verified', true);
    }

    public function scopeFinancialVerified($query)
    {
        return $query->where('financial_verified', true);
    }

    public function scopeByReferenceType($query, string $type)
    {
        return $query->where('reference_type', $type);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    public function scopeIncoming($query)
    {
        return $query->whereIn('transaction_type', ['IN', 'ADJUSTMENT']);
    }

    public function scopeOutgoing($query)
    {
        return $query->whereIn('transaction_type', ['OUT', 'ADJUSTMENT']);
    }

    // ==========================================
    // Accessors & Mutators
    // ==========================================

    public function getTransactionTypeTextAttribute(): string
    {
        return match($this->transaction_type) {
            'IN' => 'ورود',
            'OUT' => 'خروج',
            'TRANSFER' => 'انتقال',
            'ADJUSTMENT' => 'تعدیل',
            default => 'نامشخص'
        };
    }

    public function getTransactionTypeColorAttribute(): string
    {
        return match($this->transaction_type) {
            'IN' => 'green',
            'OUT' => 'red',
            'TRANSFER' => 'blue',
            'ADJUSTMENT' => 'orange',
            default => 'gray'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'PENDING' => 'در انتظار',
            'APPROVED' => 'تایید شده',
            'REJECTED' => 'رد شده',
            default => 'نامشخص'
        };
    }

    public function getReferenceTypeTextAttribute(): string
    {
        return match($this->reference_type) {
            'PURCHASE' => 'خرید',
            'SALE' => 'فروش',
            'PRODUCTION' => 'تولید',
            'RETURN' => 'برگشت',
            default => 'سایر'
        };
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * آیا تایید شده است؟
     */
    public function isApproved(): bool
    {
        return $this->status === 'APPROVED';
    }

    /**
     * آیا تایید فیزیکی شده است؟
     */
    public function isPhysicalVerified(): bool
    {
        return $this->physical_verified;
    }

    /**
     * آیا تایید مالی شده است؟
     */
    public function isFinancialVerified(): bool
    {
        return $this->financial_verified;
    }

    /**
     * تایید تراکنش
     */
    public function approve(int $userId, ?string $notes = null): bool
    {
        return $this->update([
            'status' => 'APPROVED',
            'approved_by' => $userId,
            'approved_at' => now(),
            'notes' => $notes ?? $this->notes,
        ]);
    }

    /**
     * رد تراکنش
     */
    public function reject(int $userId): bool
    {
        return $this->update([
            'status' => 'REJECTED',
            'approved_by' => $userId,
            'approved_at' => now(),
        ]);
    }

    /**
     * تایید فیزیکی
     */
    public function verifyPhysical(int $userId): bool
    {
        return $this->update([
            'physical_verified' => true,
            'verified_by' => $userId,
        ]);
    }
    // ✅ اضافه شد: رابطه Many-to-Many با Batch ها
    /**
     * بچ‌هایی که در این تراکنش استفاده شده‌اند
     */
    public function batches()
    {
        return $this->belongsToMany(
            InventoryBatch::class,
            'transaction_batch_details', // جدول pivot
            'transaction_id',
            'batch_id'
        )
            ->withPivot('quantity_used', 'unit_cost') // ستون‌های اضافی pivot
            ->withTimestamps();
    }


    // ✅ اضافه شد: رابطه با جدول pivot (برای دسترسی مستقیم)
    /**
     * جزئیات بچ‌های این تراکنش
     */
    public function batchDetails()
    {
        return $this->hasMany(TransactionBatchDetail::class, 'transaction_id');
    }

    /**
     * تایید مالی
     */
    public function verifyFinancial(int $userId): bool
    {
        return $this->update([
            'financial_verified' => true,
        ]);
    }
}
