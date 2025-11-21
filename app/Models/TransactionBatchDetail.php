<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionBatchDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'batch_id',          // ✅ اضافه شد
        'order_item_id',
        'quantity_used',     // ✅ فاصله حذف شد
        'unit_cost',
//        'total_cost',
    ];

    protected $casts = [
        'quantity_used' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public $timestamps = true;

    // Relations
    public function transaction()
    {
        return $this->belongsTo(WarehouseTransaction::class);
    }
//    public function transaction()
//    {
//        return $this->belongsTo(WarehouseTransaction::class, 'transaction_id');
//    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }

//    public function batch()
//    {
//        return $this->belongsTo(InventoryBatch::class, 'batch_id');
//    }
    public function batch()
    {
        return $this->belongsTo(InventoryBatch::class);
    }
    // Accessors
    public function getProductNameAttribute(): string
    {
        return $this->batch->product->name ?? 'نامشخص';
    }

    public function getBatchNumberAttribute(): string
    {
        return $this->batch->batch_number ?? 'نامشخص';
    }

    public function getBatchReceivedDateAttribute(): ?string
    {
        return $this->batch->received_date?->format('Y-m-d');
    }
}
