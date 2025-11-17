<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        'unit_cost',
        'total_cost',
        'profit',
        'profit_margin',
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
    // Relationships
    // ==========================================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * جزئیات بچ‌های FIFO استفاده شده
     */
    public function fifoBatches()
    {
        return $this->hasMany(FifoBatch::class, 'order_item_id');
    }

    /**
     * جزئیات بچ‌های استفاده شده (نام جایگزین)
     */
    public function batchDetails()
    {
        return $this->hasMany(FifoBatch::class, 'order_item_id');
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

    /**
     * درصد سود ناخالص
     */
    public function getGrossProfitMarginAttribute(): float
    {
        return $this->total > 0
            ? round(($this->gross_profit / $this->total) * 100, 2)
            : 0;
    }

    /**
     * قیمت نهایی بعد از تخفیف (قبل از مالیات)
     */
    public function getPriceAfterDiscountAttribute(): float
    {
        return round($this->subtotal - $this->discount_amount, 2);
    }

    // ==========================================
    // محاسبات مالی
    // ==========================================

    /**
     * محاسبه مجدد تمام مبالغ
     */
    public function recalculate(): void
    {
        // 1. محاسبه مبلغ کل قبل از تخفیف
        $this->subtotal = round($this->quantity * $this->unit_price, 2);

        // 2. محاسبه تخفیف
        if ($this->discount_type === 'percentage') {
            $this->discount_amount = round(($this->subtotal * $this->discount_value) / 100, 2);
        } elseif ($this->discount_type === 'fixed') {
            $this->discount_amount = $this->discount_value ?? 0;
        } else {
            $this->discount_amount = 0;
        }

        // 3. مبلغ پس از تخفیف
        $amountAfterDiscount = $this->subtotal - $this->discount_amount;

        // 4. محاسبه مالیات بر روی مبلغ پس از تخفیف
        $this->tax_amount = round(($amountAfterDiscount * ($this->tax_rate ?? 0)) / 100, 2);

        // 5. مجموع نهایی
        $this->total = round($amountAfterDiscount + $this->tax_amount, 2);

        // 6. محاسبه سود (در صورتی که unit_cost موجود باشد)
        if ($this->unit_cost > 0) {
            $this->profit = round($this->unit_price - $this->unit_cost, 2);
            $this->profit_margin = $this->unit_price > 0
                ? round(($this->profit / $this->unit_price) * 100, 2)
                : 0;
        }

        $this->save();
    }

    // ==========================================
    // محاسبات FIFO و COGS
    // ==========================================

    /**
     * محاسبه و ذخیره هزینه بر اساس FIFO
     */
    public function calculateAndSaveCost(): void
    {
        try {
            if (!$this->product) {
                throw new \Exception("محصول مربوط به آیتم یافت نشد");
            }

            // بررسی قابلیت ردیابی محصول
            if (!$this->product->is_trackable) {
                $this->calculateCostForNonTrackable();
                return;
            }

            // محاسبه COGS بر اساس FIFO
            $this->calculateCostByFifo();

        } catch (\Exception $e) {
            Log::error("خطا در محاسبه هزینه آیتم {$this->id}: " . $e->getMessage());

            // در صورت خطا، از میانگین موجود استفاده کنیم
            $this->unit_cost = $this->product->average_cost ?? 0;
            $this->total_cost = round($this->quantity * $this->unit_cost, 2);
            $this->save();
        }
    }

    /**
     * محاسبه هزینه برای محصولات غیر قابل ردیابی
     */
    private function calculateCostForNonTrackable(): void
    {
        // استفاده از میانگین موزون یا آخرین قیمت خرید
        $this->unit_cost = $this->product->average_cost ?? $this->product->purchase_price ?? 0;
        $this->total_cost = round($this->quantity * $this->unit_cost, 2);

        // محاسبه سود
        $this->profit = round($this->unit_price - $this->unit_cost, 2);
        $this->profit_margin = $this->unit_price > 0
            ? round(($this->profit / $this->unit_price) * 100, 2)
            : 0;

        $this->save();
    }

    /**
     * محاسبه هزینه بر اساس FIFO
     */
    private function calculateCostByFifo(): void
    {
        $warehouseId = $this->order->warehouse_id;
        $remainingQty = $this->quantity;
        $totalCost = 0;

        // دریافت بچ‌های موجود به ترتیب FIFO
        $batches = WarehouseTransaction::where('warehouse_id', $warehouseId)
            ->where('product_id', $this->product_id)
            ->where('transaction_type', 'in')
            ->where('quantity', '>', 0)
            ->where('status', 'completed')
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();

        // بررسی موجودی کافی
        $totalAvailable = $batches->sum('quantity');
        if ($totalAvailable < $remainingQty) {
            throw new \Exception(
                "موجودی کافی برای محصول {$this->product->name} وجود ندارد. " .
                "درخواستی: {$remainingQty}، موجود: {$totalAvailable}"
            );
        }

        $batchesUsed = [];

        // توزیع مقدار بین بچ‌ها
        foreach ($batches as $batch) {
            if ($remainingQty <= 0) {
                break;
            }

            $availableQty = $batch->quantity;
            $qtyToDeduct = min($remainingQty, $availableQty);

            // محاسبه هزینه از این بچ
            $batchCost = $qtyToDeduct * ($batch->unit_cost ?? 0);
            $totalCost += $batchCost;

            // ذخیره اطلاعات بچ برای ثبت بعدی
            $batchesUsed[] = [
                'batch_id' => $batch->id,
                'quantity' => $qtyToDeduct,
                'unit_cost' => $batch->unit_cost ?? 0,
                'total_cost' => $batchCost,
                'transaction_date' => $batch->transaction_date,
            ];

            $remainingQty -= $qtyToDeduct;

            Log::info("FIFO: محصول {$this->product_id} - آیتم {$this->id} - استفاده از بچ {$batch->id} - مقدار: {$qtyToDeduct}");
        }

        // محاسبه میانگین هزینه
        $avgCostPrice = $this->quantity > 0 ? $totalCost / $this->quantity : 0;

        // به‌روزرسانی آیتم
        $this->unit_cost = round($avgCostPrice, 2);
        $this->total_cost = round($totalCost, 2);

        // محاسبه سود
        $this->profit = round($this->unit_price - $this->unit_cost, 2);
        $this->profit_margin = $this->unit_price > 0
            ? round(($this->profit / $this->unit_price) * 100, 2)
            : 0;

        $this->save();

        // ذخیره جزئیات بچ‌های استفاده شده
        $this->saveBatchDetails($batchesUsed);
    }

    /**
     * ذخیره جزئیات بچ‌های استفاده شده در جدول FifoBatch
     */
    private function saveBatchDetails(array $batches): void
    {
        // حذف جزئیات قبلی (در صورت ویرایش)
        $this->fifoBatches()->delete();

        foreach ($batches as $batch) {
            FifoBatch::create([
                'order_id' => $this->order_id,
                'order_item_id' => $this->id,
                'warehouse_transaction_id' => $batch['batch_id'],
                'product_id' => $this->product_id,
                'quantity_used' => $batch['quantity'],
                'unit_cost' => $batch['unit_cost'],
                'total_cost' => $batch['total_cost'],
                'batch_date' => $batch['transaction_date'],
                'sale_date' => $this->order->ordered_at ?? now(),
            ]);
        }
    }

    /**
     * کاهش موجودی بچ‌ها بر اساس FIFO
     */
    public function reduceInventoryBatches(): void
    {
        $warehouseId = $this->order->warehouse_id;
        $remainingQty = $this->quantity;

        // دریافت بچ‌های موجود
        $batches = WarehouseTransaction::where('warehouse_id', $warehouseId)
            ->where('product_id', $this->product_id)
            ->where('transaction_type', 'in')
            ->where('quantity', '>', 0)
            ->where('status', 'completed')
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remainingQty <= 0) {
                break;
            }

            $availableQty = $batch->quantity;
            $qtyToDeduct = min($remainingQty, $availableQty);

            // کاهش موجودی بچ
            $batch->decrement('quantity', $qtyToDeduct);

            $remainingQty -= $qtyToDeduct;
        }

        if ($remainingQty > 0) {
            throw new \Exception(
                "خطا در کاهش موجودی: موجودی کافی برای محصول {$this->product->name} نیست. " .
                "باقیمانده: {$remainingQty}"
            );
        }

        // به‌روزرسانی موجودی در جدول Inventory
        $this->updateCurrentInventory();
    }

    /**
     * به‌روزرسانی موجودی فعلی محصول
     */
    private function updateCurrentInventory(): void
    {
        $inventory = Inventory::firstOrCreate(
            [
                'product_id' => $this->product_id,
                'warehouse_id' => $this->order->warehouse_id,
            ],
            [
                'quantity' => 0,
                'reserved_quantity' => 0,
            ]
        );

        // کاهش موجودی
        if ($inventory->quantity < $this->quantity) {
            throw new \Exception(
                "موجودی کافی برای محصول {$this->product->name} در انبار وجود ندارد"
            );
        }

        $inventory->decrement('quantity', $this->quantity);

        // محاسبه مجدد میانگین موزون از روی بچ‌های باقیمانده
        $inventory->updateAverageCost();
    }

    // ==========================================
    // Event Handlers
    // ==========================================

    protected static function booted()
    {
        static::creating(function ($item) {
            // محاسبه مبالغ قبل از ذخیره
            $item->subtotal = round($item->quantity * $item->unit_price, 2);

            // محاسبه تخفیف
            if ($item->discount_type === 'percentage') {
                $item->discount_amount = round(($item->subtotal * ($item->discount_value ?? 0)) / 100, 2);
            } else {
                $item->discount_amount = $item->discount_value ?? 0;
            }

            // محاسبه مالیات
            $amountAfterDiscount = $item->subtotal - $item->discount_amount;
            $item->tax_amount = round(($amountAfterDiscount * ($item->tax_rate ?? 0)) / 100, 2);

            // محاسبه مجموع
            $item->total = round($amountAfterDiscount + $item->tax_amount, 2);

            // مقادیر پیش‌فرض
            $item->unit_cost = $item->unit_cost ?? 0;
            $item->total_cost = $item->total_cost ?? 0;
            $item->profit = $item->profit ?? 0;
            $item->profit_margin = $item->profit_margin ?? 0;
        });

        static::updating(function ($item) {
            // اگر quantity یا unit_price تغییر کرد، مبالغ را مجدد محاسبه کن
            if ($item->isDirty(['quantity', 'unit_price', 'discount_type', 'discount_value', 'tax_rate'])) {
                $item->subtotal = round($item->quantity * $item->unit_price, 2);

                // محاسبه تخفیف
                if ($item->discount_type === 'percentage') {
                    $item->discount_amount = round(($item->subtotal * ($item->discount_value ?? 0)) / 100, 2);
                } else {
                    $item->discount_amount = $item->discount_value ?? 0;
                }

                // محاسبه مالیات
                $amountAfterDiscount = $item->subtotal - $item->discount_amount;
                $item->tax_amount = round(($amountAfterDiscount * ($item->tax_rate ?? 0)) / 100, 2);

                // محاسبه مجموع
                $item->total = round($amountAfterDiscount + $item->tax_amount, 2);

                // محاسبه سود در صورت وجود unit_cost
                if ($item->unit_cost > 0) {
                    $item->profit = round($item->unit_price - $item->unit_cost, 2);
                    $item->profit_margin = $item->unit_price > 0
                        ? round(($item->profit / $item->unit_price) * 100, 2)
                        : 0;
                }
            }
        });
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * بررسی موجودی کافی
     */
    public function checkInventoryAvailability(): bool
    {
        $inventory = Inventory::where('product_id', $this->product_id)
            ->where('warehouse_id', $this->order->warehouse_id)
            ->first();

        $availableQty = $inventory ? $inventory->quantity : 0;

        return $availableQty >= $this->quantity;
    }

    /**
     * دریافت کمبود موجودی
     */
    public function getInventoryShortage(): ?array
    {
        $inventory = Inventory::where('product_id', $this->product_id)
            ->where('warehouse_id', $this->order->warehouse_id)
            ->first();

        $availableQty = $inventory ? $inventory->quantity : 0;

        if ($availableQty >= $this->quantity) {
            return null;
        }

        return [
            'product_name' => $this->product->name,
            'requested' => $this->quantity,
            'available' => $availableQty,
            'shortage' => $this->quantity - $availableQty,
        ];
    }
}
