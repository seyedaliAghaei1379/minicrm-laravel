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
        'transaction_number',
        'type', // receive, issue, transfer, adjustment, return
        'warehouse_id',
        'related_warehouse_id', // برای transfer
        'product_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'supplier_id',
        'customer_id',
        'order_id',
        'user_id',
        'reference_number',
        'transaction_date',
        'status', // pending, completed, cancelled
        'notes',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'transaction_date' => 'datetime',
        'approved_at' => 'datetime',
    ];

    // ==========================================
    // Relations
    // ==========================================

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function relatedWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'related_warehouse_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function batchDetails()
    {
        return $this->hasMany(TransactionBatchDetail::class, 'transaction_id');
    }

    public function inventoryBatch()
    {
        return $this->hasOne(InventoryBatch::class, 'transaction_id');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    // ==========================================
    // Accessors
    // ==========================================

    public function getTypeTextAttribute(): string
    {
        return match($this->type) {
            'receive' => 'دریافت کالا',
            'issue' => 'صدور کالا',
            'transfer' => 'انتقال',
            'adjustment' => 'تعدیل',
            'return' => 'برگشت',
            default => 'نامشخص'
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'receive' => 'green',
            'issue' => 'red',
            'transfer' => 'blue',
            'adjustment' => 'orange',
            'return' => 'purple',
            default => 'gray'
        };
    }
}
