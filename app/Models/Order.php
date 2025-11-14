<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasDiscount;
use App\Traits\HasTax;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes, HasStatus, HasAuditLog, HasDiscount, HasTax;

    protected $fillable = [
        'order_number',
        'customer_id',
        'warehouse_id',
        'order_date',
        'delivery_date',
        'status', // draft, pending, confirmed, processing, shipped, delivered, cancelled
        'payment_status', // unpaid, partial, paid, refunded
        'subtotal',
        'discount_type', // fixed, percentage
        'discount_value',
        'discount_amount',
        'tax_rate',
        'tax_amount',
        'shipping_cost',
        'total',
        'total_cost', // مجموع COGS
        'gross_profit', // سود ناخالص
        'profit_margin', // درصد حاشیه سود
        'payment_method',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'delivery_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'gross_profit' => 'decimal:2',
        'profit_margin' => 'decimal:2',
    ];

    // ==========================================
    // Relations
    // ==========================================

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->hasMany(WarehouseTransaction::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPaymentStatus($query, string $paymentStatus)
    {
        return $query->where('payment_status', $paymentStatus);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('order_date', [$startDate, $endDate]);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['draft', 'pending', 'confirmed']);
    }

    public function scopeCompleted($query)
    {
        return $query->whereIn('status', ['delivered']);
    }

    public function scopeUnpaid($query)
    {
        return $query->whereIn('payment_status', ['unpaid', 'partial']);
    }

    // ==========================================
    // Accessors
    // ==========================================

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'draft' => 'پیش‌نویس',
            'pending' => 'در انتظار تایید',
            'confirmed' => 'تایید شده',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
            default => 'نامشخص'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'gray',
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'processing' => 'purple',
            'shipped' => 'indigo',
            'delivered' => 'green',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    public function getPaymentStatusTextAttribute(): string
    {
        return match($this->payment_status) {
            'unpaid' => 'پرداخت نشده',
            'partial' => 'پرداخت جزئی',
            'paid' => 'پرداخت شده',
            'refunded' => 'مرجوع شده',
            default => 'نامشخص'
        };
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return match($this->payment_status) {
            'unpaid' => 'red',
            'partial' => 'orange',
            'paid' => 'green',
            'refunded' => 'purple',
            default => 'gray'
        };
    }

    /**
     * مبلغ پرداخت شده
     */
    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments()->where('status', 'completed')->sum('amount');
    }

    /**
     * مانده بدهی
     */
    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->total - $this->paid_amount);
    }

    /**
     * آیا سفارش قابل ویرایش است؟
     */
    public function getIsEditableAttribute(): bool
    {
        return in_array($this->status, ['draft', 'pending']);
    }

    /**
     * آیا سفارش قابل لغو است؟
     */
    public function getIsCancellableAttribute(): bool
    {
        return in_array($this->status, ['draft', 'pending', 'confirmed']);
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * محاسبه مجدد مبالغ سفارش
     */
    public function recalculate(): void
    {
        $items = $this->items()->get();

        $this->subtotal = $items->sum('subtotal');
        $this->total_cost = $items->sum('total_cost');

        // محاسبه تخفیف
        $this->discount_amount = $this->calculateDiscountAmount($this->subtotal);

        // مبلغ پس از تخفیف
        $amountAfterDiscount = $this->subtotal - $this->discount_amount;

        // محاسبه مالیات
        $this->tax_amount = $this->calculateTaxAmount($amountAfterDiscount);

        // مجموع نهایی
        $this->total = $amountAfterDiscount + $this->tax_amount + ($this->shipping_cost ?? 0);

        // محاسبه سود
        $this->gross_profit = $this->total - $this->total_cost - ($this->shipping_cost ?? 0);

        // محاسبه حاشیه سود
        $this->profit_margin = $this->total > 0
            ? round(($this->gross_profit / $this->total) * 100, 2)
            : 0;

        $this->save();
    }

    /**
     * تایید سفارش و کاهش موجودی
     */
    public function confirm(): bool
    {
        if ($this->status !== 'pending') {
            throw new \Exception('فقط سفارشات در انتظار تایید قابل تایید هستند.');
        }

        // بررسی موجودی
        foreach ($this->items as $item) {
            if (!$item->product->isAvailable($item->quantity, $this->warehouse_id)) {
                throw new \Exception("موجودی کافی برای محصول {$item->product->name} وجود ندارد.");
            }
        }

        $this->status = 'confirmed';
        return $this->save();
    }

    /**
     * لغو سفارش
     */
    public function cancel(string $reason = null): bool
    {
        if (!$this->is_cancellable) {
            throw new \Exception('این سفارش قابل لغو نیست.');
        }

        $this->status = 'cancelled';
        if ($reason) {
            $this->notes = ($this->notes ?? '') . "\n\nدلیل لغو: " . $reason;
        }

        return $this->save();
    }

    /**
     * به‌روزرسانی وضعیت پرداخت
     */
    public function updatePaymentStatus(): void
    {
        $paidAmount = $this->paid_amount;

        if ($paidAmount <= 0) {
            $this->payment_status = 'unpaid';
        } elseif ($paidAmount >= $this->total) {
            $this->payment_status = 'paid';
        } else {
            $this->payment_status = 'partial';
        }

        $this->save();
    }

    /**
     * ایجاد تراکنش انبار برای سفارش
     */
    public function createWarehouseTransactions(): void
    {
        foreach ($this->items as $item) {
            WarehouseTransaction::create([
                'transaction_number' => 'TRX-' . $this->order_number . '-' . $item->id,
                'type' => 'issue',
                'warehouse_id' => $this->warehouse_id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_cost' => $item->unit_cost,
                'total_cost' => $item->total_cost,
                'customer_id' => $this->customer_id,
                'order_id' => $this->id,
                'user_id' => $this->created_by,
                'transaction_date' => now(),
                'status' => 'completed',
            ]);
        }
    }

    /**
     * محاسبه و ذخیره COGS برای تمام آیتم‌ها
     */
    public function calculateAndSaveCosts(): void
    {
        foreach ($this->items as $item) {
            $item->calculateAndSaveCost();
        }

        $this->recalculate();
    }
}
