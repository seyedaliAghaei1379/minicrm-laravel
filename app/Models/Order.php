<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog;

    protected $fillable = [
        'order_number',
        'customer_id',
        'warehouse_id',
        'created_by',
        'subtotal',
        'total_price',
        'discount',
        'tax',
        'shipping_cost',
        'final_price',
        'total_cost',
        'gross_profit',
        'profit_margin',
        'status',
        'warehouse_status',
        'payment_status',
        'assigned_to',
        'warehouse_notes',
        'payment_method',
        'shipping_address',
        'billing_address',
        'notes',
        'customer_notes',
        'ordered_at',
        'prepared_at',
        'ready_at',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'payment_status' => PaymentStatus::class,
        'ordered_at' => 'datetime',
        'prepared_at' => 'datetime',
        'ready_at' => 'datetime',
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * محاسبه مجموع مبالغ سفارش
     */
    public function calculateTotals(): void
    {
        // محاسبه subtotal از آیتم‌ها
        $this->subtotal = $this->items->sum('total_price');
        $this->total_price = $this->subtotal;

        // محاسبه مبلغ نهایی
        $this->final_price = $this->total_price - $this->discount + $this->tax + $this->shipping_cost;

        // محاسبه هزینه کل از آیتم‌ها
        $this->total_cost = $this->items->sum('total_cost');

        // محاسبه سود ناخالص
        if ($this->total_cost) {
            $this->gross_profit = $this->final_price - $this->total_cost;
            $this->profit_margin = $this->final_price > 0
                ? round(($this->gross_profit / $this->final_price) * 100, 2)
                : 0;
        }

        $this->save();
    }

    /**
     * تولید شماره سفارش یونیک
     */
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

    // ==========================================
    // Scopes
    // ==========================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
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

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopePaymentPending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopePaymentPaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    // ==========================================
    // Accessors
    // ==========================================

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'در انتظار',
            'confirmed' => 'تایید شده',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
            default => 'نامشخص',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'orange',
            'confirmed' => 'blue',
            'processing' => 'purple',
            'shipped' => 'indigo',
            'delivered' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    public function getWarehouseStatusLabelAttribute(): string
    {
        return match ($this->warehouse_status) {
            'pending' => 'در انتظار',
            'preparing' => 'در حال آماده‌سازی',
            'ready_to_ship' => 'آماده ارسال',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            default => 'نامشخص',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            PaymentStatus::PENDING => 'در انتظار پرداخت',
            PaymentStatus::PAID => 'پرداخت شده',
            PaymentStatus::PARTIAL => 'پرداخت جزئی',
            PaymentStatus::INSTALLMENT => 'اقساطی',
            PaymentStatus::FAILED => 'پرداخت ناموفق',
            PaymentStatus::REFUNDED => 'مرجوع شده',
            default => 'نامشخص',
        };
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return match ($this->payment_status) {
            PaymentStatus::PENDING => 'orange',
            PaymentStatus::PAID => 'green',
            PaymentStatus::PARTIAL => 'blue',
            PaymentStatus::INSTALLMENT => 'purple',
            PaymentStatus::FAILED => 'red',
            PaymentStatus::REFUNDED => 'gray',
            default => 'gray',
        };
    }

    // ==========================================
    // Events
    // ==========================================

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = self::generateOrderNumber();
            }

            if (empty($order->ordered_at)) {
                $order->ordered_at = now();
            }

            $order->status = $order->status ?? 'pending';
            $order->warehouse_status = $order->warehouse_status ?? 'pending';
            $order->payment_status = $order->payment_status ?? 'pending';
            $order->discount = $order->discount ?? 0;
            $order->tax = $order->tax ?? 0;
            $order->shipping_cost = $order->shipping_cost ?? 0;
        });

        static::updating(function ($order) {
            // تنظیم تاریخ‌ها بر اساس تغییر وضعیت انبار
            if ($order->isDirty('warehouse_status')) {
                if ($order->warehouse_status === 'preparing' && !$order->prepared_at) {
                    $order->prepared_at = now();
                }
                if ($order->warehouse_status === 'ready_to_ship' && !$order->ready_at) {
                    $order->ready_at = now();
                }
            }

            // تنظیم تاریخ‌ها بر اساس تغییر وضعیت کلی
            if ($order->isDirty('status')) {
                if ($order->status === 'shipped' && !$order->shipped_at) {
                    $order->shipped_at = now();
                }
                if ($order->status === 'delivered' && !$order->delivered_at) {
                    $order->delivered_at = now();
                }
            }
        });
    }
    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function installments() {
        return $this->hasMany(Installment::class);
    }

    public function ledgerEntries() {
        return $this->hasMany(CustomerLedger::class);
    }
// متدهای کمکی
    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::PAID;
    }

    public function isInstallment(): bool
    {
        return $this->payment_status === PaymentStatus::INSTALLMENT;
    }

    public function isPending(): bool
    {
        return $this->payment_status === PaymentStatus::PENDING;
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items')
            ->withPivot('quantity', 'unit_price', 'total_price', 'unit_cost', 'total_cost')
            ->withTimestamps();
    }
}
