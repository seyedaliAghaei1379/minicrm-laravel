<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasDiscount;
use App\Traits\HasTax;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Order extends Model
{
    use HasFactory, SoftDeletes, HasStatus, HasAuditLog, HasDiscount, HasTax;

    protected $fillable = [
        'order_number',
        'customer_id',
        'warehouse_id',
        'ordered_at',
        'shipped_at',
        'delivered_at',
        'status',
        'payment_status',
        'subtotal',
        'total_price',
        'discount',
        'tax',
        'shipping_cost',
        'final_price',
        'total_cost',
        'gross_profit',
        'profit_margin',
        'payment_method',
        'shipping_address',
        'billing_address',
        'notes',
        'customer_notes',
        'created_by',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'total_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'final_price' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'gross_profit' => 'decimal:2',
        'profit_margin' => 'decimal:2',
    ];

    // ==========================================
    // Relationships
    // ==========================================

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->morphMany(WarehouseTransaction::class, 'reference');
    }

    public function fifoBatches()
    {
        return $this->hasMany(FifoBatch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('ordered_at', [$startDate, $endDate]);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeShipped($query)
    {
        return $query->where('status', 'shipped');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->whereIn('payment_status', ['pending', 'failed']);
    }

    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    // ==========================================
    // Accessors & Mutators
    // ==========================================

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark">در انتظار</span>',
            'processing' => '<span class="badge bg-info">در حال پردازش</span>',
            'shipped' => '<span class="badge bg-primary">ارسال شده</span>',
            'delivered' => '<span class="badge bg-success">تحویل داده شده</span>',
            'cancelled' => '<span class="badge bg-danger">لغو شده</span>',
            default => '<span class="badge bg-secondary">نامشخص</span>',
        };
    }

    public function getPaymentStatusBadgeAttribute()
    {
        return match ($this->payment_status) {
            'paid' => '<span class="badge bg-success">پرداخت شده</span>',
            'pending' => '<span class="badge bg-warning text-dark">در انتظار پرداخت</span>',
            'failed' => '<span class="badge bg-danger">پرداخت ناموفق</span>',
            'refunded' => '<span class="badge bg-info">بازگشت داده شده</span>',
            default => '<span class="badge bg-secondary">نامشخص</span>',
        };
    }

    public function getFormattedOrderedAtAttribute()
    {
        return $this->ordered_at ? verta($this->ordered_at)->format('Y/m/d H:i') : '-';
    }

    public function getFormattedShippedAtAttribute()
    {
        return $this->shipped_at ? verta($this->shipped_at)->format('Y/m/d H:i') : '-';
    }

    public function getFormattedDeliveredAtAttribute()
    {
        return $this->delivered_at ? verta($this->delivered_at)->format('Y/m/d H:i') : '-';
    }

    // ==========================================
    // Business Logic Methods
    // ==========================================

    /**
     * محاسبه مجموع مبالغ سفارش
     */
    public function calculateTotals(): void
    {
        // محاسبه subtotal از آیتم‌ها
        $this->subtotal = $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        // محاسبه total_price (قبل از تخفیف و مالیات)
        $this->total_price = $this->subtotal;

        // محاسبه final_price (بعد از تخفیف، مالیات و هزینه ارسال)
        $this->final_price = $this->total_price - $this->discount + $this->tax + $this->shipping_cost;

        // محاسبه total_cost از cost_price آیتم‌ها
        $this->total_cost = $this->items->sum(function ($item) {
            return $item->quantity * ($item->cost_price ?? 0);
        });

        // محاسبه سود ناخالص
        $this->gross_profit = $this->final_price - $this->total_cost;

        // محاسبه درصد سود
        $this->profit_margin = $this->final_price > 0
            ? round(($this->gross_profit / $this->final_price) * 100, 2)
            : 0;

        $this->save();
    }

    /**
     * بررسی موجودی کافی برای سفارش
     */
    public function checkInventoryAvailability(): array
    {
        $unavailableItems = [];

        foreach ($this->items as $item) {
            $inventory = Inventory::where('product_id', $item->product_id)
                ->where('warehouse_id', $this->warehouse_id)
                ->first();

            $availableQty = $inventory ? $inventory->quantity : 0;

            if ($availableQty < $item->quantity) {
                $unavailableItems[] = [
                    'product' => $item->product->name,
                    'requested' => $item->quantity,
                    'available' => $availableQty,
                    'shortage' => $item->quantity - $availableQty,
                ];
            }
        }

        return $unavailableItems;
    }

    // ==========================================
    // FIFO Methods (هسته اصلی سیستم)
    // ==========================================

    /**
     * کاهش موجودی بر اساس FIFO و محاسبه هزینه
     */
    public function decreaseInventoryByFifo(): void
    {
        DB::transaction(function () {
            foreach ($this->items as $item) {
                $this->processFifoForItem($item);
            }

            // محاسبه مجدد totals بعد از به‌روزرسانی cost_price ها
            $this->calculateTotals();
        });
    }

    /**
     * پردازش FIFO برای یک آیتم سفارش
     */
    private function processFifoForItem($item): void
    {
        $remainingQty = $item->quantity;
        $warehouseId = $this->warehouse_id;
        $totalCost = 0;

        // دریافت بچ‌های موجود به ترتیب FIFO (قدیمی‌ترین اول)
        $batches = WarehouseTransaction::where('warehouse_id', $warehouseId)
            ->where('product_id', $item->product_id)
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
                "موجودی کافی برای محصول {$item->product->name} وجود ندارد. " .
                "درخواستی: {$remainingQty}، موجود: {$totalAvailable}"
            );
        }

        // توزیع مقدار بین بچ‌ها
        foreach ($batches as $batch) {
            if ($remainingQty <= 0) {
                break;
            }

            $availableQty = $batch->quantity;
            $qtyToDeduct = min($remainingQty, $availableQty);

            // کاهش موجودی بچ
            $batch->decrement('quantity', $qtyToDeduct);

            // محاسبه هزینه از این بچ
            $batchCost = $qtyToDeduct * ($batch->unit_cost ?? 0);
            $totalCost += $batchCost;

            // ثبت در جدول FIFO Batches
            FifoBatch::create([
                'order_id' => $this->id,
                'order_item_id' => $item->id,
                'warehouse_transaction_id' => $batch->id,
                'product_id' => $item->product_id,
                'quantity_used' => $qtyToDeduct,
                'unit_cost' => $batch->unit_cost ?? 0,
                'total_cost' => $batchCost,
                'batch_date' => $batch->transaction_date,
                'sale_date' => $this->ordered_at ?? now(),
            ]);

            $remainingQty -= $qtyToDeduct;

            Log::info("FIFO: محصول {$item->product_id} - استفاده از بچ {$batch->id} - مقدار: {$qtyToDeduct}");
        }

        // به‌روزرسانی cost_price آیتم
        $avgCostPrice = $item->quantity > 0 ? $totalCost / $item->quantity : 0;
        $item->update([
            'cost_price' => round($avgCostPrice, 2),
            'total_cost' => $totalCost,
        ]);

        // کاهش موجودی در جدول Inventory
        $this->updateInventory($item->product_id, $warehouseId, -$item->quantity);

        // ایجاد تراکنش خروج (بعد از موفقیت FIFO)
        WarehouseTransaction::create([
            'warehouse_id' => $warehouseId,
            'product_id' => $item->product_id,
            'transaction_type' => 'out',
            'quantity' => $item->quantity,
            'unit_cost' => round($avgCostPrice, 2),
            'total_cost' => $totalCost,
            'transaction_date' => $this->ordered_at ?? now(),
            'reference_type' => Order::class,
            'reference_id' => $this->id,
            'description' => "فروش - سفارش {$this->order_number} - {$item->product->name}",
            'user_id' => $this->created_by,
            'status' => 'completed',
        ]);
    }

    /**
     * به‌روزرسانی موجودی محصول در انبار
     */
    private function updateInventory($productId, $warehouseId, $quantityChange): void
    {
        $inventory = Inventory::firstOrCreate(
            [
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
            ],
            [
                'quantity' => 0,
                'reserved_quantity' => 0,
            ]
        );

        if ($quantityChange < 0 && $inventory->quantity < abs($quantityChange)) {
            throw new \Exception("موجودی کافی برای محصول {$productId} در انبار {$warehouseId} وجود ندارد");
        }

        $inventory->increment('quantity', $quantityChange);
    }

    /**
     * بازگشت موجودی (در صورت لغو سفارش)
     */
    public function returnInventory(): void
    {
        DB::transaction(function () {
            // بازگشت موجودی به بچ‌ها
            $fifoBatches = $this->fifoBatches()->with('warehouseTransaction')->get();

            foreach ($fifoBatches as $batch) {
                $inTransaction = $batch->warehouseTransaction;
                if ($inTransaction) {
                    $inTransaction->increment('quantity', $batch->quantity_used);
                }

                // افزایش موجودی در Inventory
                $this->updateInventory(
                    $batch->product_id,
                    $this->warehouse_id,
                    $batch->quantity_used
                );
            }

            // حذف تراکنش‌های خروج
            $this->transactions()
                ->where('transaction_type', 'out')
                ->delete();

            // حذف رکوردهای FIFO
            $this->fifoBatches()->delete();

            // ریست کردن cost_price آیتم‌ها
            $this->items()->update([
                'cost_price' => 0,
                'total_cost' => 0,
            ]);

            // محاسبه مجدد totals
            $this->calculateTotals();

            Log::info("بازگشت موجودی سفارش {$this->order_number}");
        });
    }

    // ==========================================
    // Status Management
    // ==========================================

    public function markAsProcessing(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        // بررسی موجودی قبل از پردازش
        $unavailableItems = $this->checkInventoryAvailability();
        if (!empty($unavailableItems)) {
            throw new \Exception('موجودی برخی محصولات کافی نیست');
        }

        // کاهش موجودی با FIFO
        $this->decreaseInventoryByFifo();

        $this->update(['status' => 'processing']);
        $this->logAction('status_changed', 'وضعیت به "در حال پردازش" تغییر یافت');

        return true;
    }

    public function markAsShipped(?\DateTime $shippedAt = null): bool
    {
        if (!in_array($this->status, ['pending', 'processing'])) {
            return false;
        }

        // اگر از pending مستقیم به shipped می‌ره، باید FIFO اجرا بشه
        if ($this->status === 'pending') {
            $this->markAsProcessing();
        }

        $this->update([
            'status' => 'shipped',
            'shipped_at' => $shippedAt ?? now(),
        ]);

        $this->logAction('status_changed', 'سفارش ارسال شد');

        return true;
    }

    public function markAsDelivered(?\DateTime $deliveredAt = null): bool
    {
        if ($this->status !== 'shipped') {
            return false;
        }

        $this->update([
            'status' => 'delivered',
            'delivered_at' => $deliveredAt ?? now(),
        ]);

        $this->logAction('status_changed', 'سفارش تحویل داده شد');

        return true;
    }

    public function cancel(): bool
    {
        if (in_array($this->status, ['delivered', 'cancelled'])) {
            return false;
        }

        // بازگشت موجودی فقط اگر قبلاً پردازش شده بود
        if (in_array($this->status, ['processing', 'shipped'])) {
            $this->returnInventory();
        }

        $this->update(['status' => 'cancelled']);
        $this->logAction('cancelled', 'سفارش لغو شد');

        return true;
    }

    public function markAsPaid(): bool
    {
        if ($this->payment_status === 'paid') {
            return false;
        }

        $this->update(['payment_status' => 'paid']);
        $this->logAction('payment_status_changed', 'وضعیت پرداخت به "پرداخت شده" تغییر یافت');

        return true;
    }

    // ==========================================
    // Status Transitions (برای Trait)
    // ==========================================

    protected function getAllowedStatusTransitions(): array
    {
        return [
            'pending' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered', 'cancelled'],
            'delivered' => [],
            'cancelled' => [],
        ];
    }

    protected function getStatusLabels(): array
    {
        return [
            'pending' => 'در انتظار',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
        ];
    }

    // ==========================================
    // Override Trait Methods
    // ==========================================

    protected function getBasePrice(): float
    {
        return $this->total_price ?? 0;
    }

    // ==========================================
    // Event Handlers
    // ==========================================

    protected static function booted()
    {
        static::creating(function ($order) {
            // تولید شماره سفارش یونیک
            if (empty($order->order_number)) {
                $order->order_number = self::generateOrderNumber();
            }

            // تنظیم تاریخ سفارش
            if (empty($order->ordered_at)) {
                $order->ordered_at = now();
            }

            // تنظیم مقادیر پیش‌فرض
            $order->status = $order->status ?? 'pending';
            $order->payment_status = $order->payment_status ?? 'pending';
            $order->discount = $order->discount ?? 0;
            $order->tax = $order->tax ?? 0;
            $order->shipping_cost = $order->shipping_cost ?? 0;
        });

        static::created(function ($order) {
            $order->logAction('created', "سفارش جدید {$order->order_number} ایجاد شد");
        });

        static::updated(function ($order) {
            if ($order->wasChanged('status')) {
                $oldStatus = $order->getOriginal('status');
                $newStatus = $order->status;
                $order->logAction(
                    'status_changed',
                    "وضعیت از {$oldStatus} به {$newStatus} تغییر کرد"
                );
            }

            if ($order->wasChanged('payment_status')) {
                $oldStatus = $order->getOriginal('payment_status');
                $newStatus = $order->payment_status;
                $order->logAction(
                    'payment_status_changed',
                    "وضعیت پرداخت از {$oldStatus} به {$newStatus} تغییر کرد"
                );
            }
        });

        static::deleting(function ($order) {
            if (!$order->isForceDeleting()) {
                // اگر سفارش در حال پردازش یا ارسال شده بود، موجودی برگردونده بشه
                if (in_array($order->status, ['processing', 'shipped'])) {
                    $order->returnInventory();
                }

                $order->logAction('soft_deleted', "سفارش {$order->order_number} حذف شد (نرم)");
            }
        });
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $date = now()->format('Ymd');

        $lastOrder = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastOrder ? ((int)substr($lastOrder->order_number, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
