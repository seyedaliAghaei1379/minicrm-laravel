<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'discount_type',
        'discount_value',
        'discount_amount',
        'tax_rate',
        'tax_amount',
        'subtotal',
        'total',
        'unit_cost', // COGS واحد
        'total_cost', // COGS کل
        'profit', // سود واحد
        'profit_margin', // درصد حاشیه سود
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'profit' => 'decimal:2',
        'profit_margin' => 'decimal:2',
    ];

    // ==========================================
    // Relations
    // ==========================================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function batchDetails()
    {
        return $this->hasMany(TransactionBatchDetail::class, 'order_item_id');
    }

    // ==========================================
    // Accessors
    // ==========================================

    /**
     * سود ناخالص این آیتم
     */
    public function getGrossProfitAttribute(): float
    {
        return round($this->total - $this->total_cost, 2);
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * محاسبه و ذخیره COGS بر اساس FIFO
     */
    public function calculateAndSaveCost(): void
    {
        if (!$this->product->is_trackable) {
            // برای محصولات غیر قابل ردیابی از میانگین استفاده می‌کنیم
            $this->unit_cost = $this->product->average_cost;
            $this->total_cost = round($this->quantity * $this->unit_cost, 2);
        } else {
            // محاسبه COGS بر اساس FIFO
            try {
                $costData = $this->product->calculateCostForSale(
                    $this->quantity,
                    $this->order->warehouse_id
                );

                $this->unit_cost = $costData['average_cost'];
                $this->total_cost = $costData['total_cost'];

                // ذخیره جزئیات بچ‌ها
                $this->saveBatchDetails($costData['batches']);
            } catch (\Exception $e) {
                // در صورت عدم موجودی کافی، از میانگین استفاده می‌کنیم
                $this->unit_cost = $this->product->average_cost;
                $this->total_cost = round($this->quantity * $this->unit_cost, 2);
            }
        }

        // محاسبه سود
        $this->profit = round($this->unit_price - $this->unit_cost, 2);
        $this->profit_margin = $this->unit_price > 0
            ? round(($this->profit / $this->unit_price) * 100, 2)
            : 0;

        $this->save();
    }

    /**
     * ذخیره جزئیات بچ‌های استفاده شده
     */
    private function saveBatchDetails(array $batches): void
    {
        // حذف جزئیات قبلی (در صورت وجود)
        $this->batchDetails()->delete();

        foreach ($batches as $batch) {
            TransactionBatchDetail::create([
                'order_item_id' => $this->id,
                'batch_id' => $batch['batch_id'],
                'quantity_used' => $batch['quantity'],
                'unit_cost' => $batch['unit_cost'],
                'total_cost' => $batch['total_cost'],
            ]);
        }
    }

    /**
     * کاهش موجودی بچ‌ها بر اساس FIFO
     */
    public function reduceInventoryBatches(): void
    {
        $batches = $this->product->getAvailableBatches($this->order->warehouse_id);
        $remainingQty = $this->quantity;

        foreach ($batches as $batch) {
            if ($remainingQty <= 0) {
                break;
            }

            $qtyFromBatch = min($remainingQty, $batch->remaining_quantity);
            $batch->reduceQuantity($qtyFromBatch);
            $remainingQty -= $qtyFromBatch;
        }

        if ($remainingQty > 0) {
            throw new \Exception("خطا در کاهش موجودی: موجودی کافی نیست.");
        }

        // به‌روزرسانی CurrentInventory
        $currentInventory = CurrentInventory::firstOrCreate([
            'product_id' => $this->product_id,
            'warehouse_id' => $this->order->warehouse_id,
        ]);
        $currentInventory->updateFromBatches();
    }

    /**
     * محاسبه مجدد مبالغ
     */
    public function recalculate(): void
    {
        // محاسبه مبلغ کل قبل از تخفیف
        $this->subtotal = round($this->quantity * $this->unit_price, 2);

        // محاسبه تخفیف
        if ($this->discount_type === 'percentage') {
            $this->discount_amount = round(($this->subtotal * $this->discount_value) / 100, 2);
        } else {
            $this->discount_amount = $this->discount_value ?? 0;
        }

        // مبلغ پس از تخفیف
        $amountAfterDiscount = $this->subtotal - $this->discount_amount;

        // محاسبه مالیات
        $this->tax_amount = round(($amountAfterDiscount * ($this->tax_rate ?? 0)) / 100, 2);

        // مجموع نهایی
        $this->total = $amountAfterDiscount + $this->tax_amount;

        $this->save();
    }
}
