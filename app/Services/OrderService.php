<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * ایجاد سفارش جدید
     */
    public function createOrder(array $data): Order
    {
        DB::beginTransaction();

        try {
            // ایجاد سفارش
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $data['customer_id'],
                'warehouse_id' => $data['warehouse_id'],
                'order_date' => $data['order_date'] ?? now(),
                'delivery_date' => $data['delivery_date'] ?? null,
                'status' => 'draft',
                'payment_status' => 'unpaid',
                'discount_type' => $data['discount_type'] ?? null,
                'discount_value' => $data['discount_value'] ?? 0,
                'tax_rate' => $data['tax_rate'] ?? 0,
                'shipping_cost' => $data['shipping_cost'] ?? 0,
                'payment_method' => $data['payment_method'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // افزودن آیتم‌ها
            foreach ($data['items'] as $itemData) {
                $this->addOrderItem($order, $itemData);
            }

            // محاسبه مبالغ
            $order->recalculate();

            DB::commit();

            Log::info('Order created successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return $order->fresh(['items', 'customer']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating order', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * افزودن آیتم به سفارش
     */
    public function addOrderItem(Order $order, array $itemData): OrderItem
    {
        $product = Product::findOrFail($itemData['product_id']);

        $orderItem = $order->items()->create([
            'product_id' => $itemData['product_id'],
            'quantity' => $itemData['quantity'],
            'unit_price' => $itemData['unit_price'] ?? $product->price,
            'discount_type' => $itemData['discount_type'] ?? null,
            'discount_value' => $itemData['discount_value'] ?? 0,
            'tax_rate' => $itemData['tax_rate'] ?? 0,
            'notes' => $itemData['notes'] ?? null,
        ]);

        // محاسبه مبالغ
        $orderItem->recalculate();

        return $orderItem;
    }

    /**
     * به‌روزرسانی آیتم سفارش
     */
    public function updateOrderItem(OrderItem $orderItem, array $data): OrderItem
    {
        if (!$orderItem->order->is_editable) {
            throw new \Exception('این سفارش قابل ویرایش نیست.');
        }

        $orderItem->update($data);
        $orderItem->recalculate();
        $orderItem->order->recalculate();

        return $orderItem->fresh();
    }

    /**
     * حذف آیتم از سفارش
     */
    public function removeOrderItem(OrderItem $orderItem): bool
    {
        if (!$orderItem->order->is_editable) {
            throw new \Exception('این سفارش قابل ویرایش نیست.');
        }

        $order = $orderItem->order;
        $orderItem->delete();
        $order->recalculate();

        return true;
    }

    /**
     * تایید سفارش
     */
    public function confirmOrder(Order $order): Order
    {
        DB::beginTransaction();

        try {
            // بررسی وضعیت
            if ($order->status !== 'draft' && $order->status !== 'pending') {
                throw new \Exception('فقط سفارشات پیش‌نویس یا در انتظار قابل تایید هستند.');
            }

            // بررسی موجودی
            foreach ($order->items as $item) {
                if (!$item->product->isAvailable($item->quantity, $order->warehouse_id)) {
                    throw new \Exception("موجودی کافی برای محصول {$item->product->name} وجود ندارد.");
                }
            }

            // محاسبه و ذخیره COGS
            $order->calculateAndSaveCosts();

            // تغییر وضعیت
            $order->status = 'confirmed';
            $order->save();

            DB::commit();

            Log::info('Order confirmed successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return $order->fresh();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error confirming order', [
                'error' => $e->getMessage(),
                'order_id' => $order->id,
            ]);
            throw $e;
        }
    }

    /**
     * پردازش سفارش (کاهش موجودی)
     */
    public function processOrder(Order $order): Order
    {
        DB::beginTransaction();

        try {
            if ($order->status !== 'confirmed') {
                throw new \Exception('فقط سفارشات تایید شده قابل پردازش هستند.');
            }

            // کاهش موجودی و ایجاد تراکنش‌ها
            foreach ($order->items as $item) {
                $this->inventoryService->issue([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $order->warehouse_id,
                    'quantity' => $item->quantity,
                    'customer_id' => $order->customer_id,
                    'order_id' => $order->id,
                    'transaction_date' => now(),
                    'notes' => "سفارش شماره {$order->order_number}",
                ]);

                // کاهش موجودی بچ‌ها و ذخیره جزئیات
                $item->reduceInventoryBatches();
            }

            // تغییر وضعیت
            $order->status = 'processing';
            $order->save();

            DB::commit();

            Log::info('Order processed successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return $order->fresh();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing order', [
                'error' => $e->getMessage(),
                'order_id' => $order->id,
            ]);
            throw $e;
        }
    }

    /**
     * لغو سفارش
     */
    public function cancelOrder(Order $order, ?string $reason = null): Order
    {
        DB::beginTransaction();

        try {
            if (!$order->is_cancellable) {
                throw new \Exception('این سفارش قابل لغو نیست.');
            }

            $order->cancel($reason);

            DB::commit();

            Log::info('Order cancelled successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'reason' => $reason,
            ]);

            return $order->fresh();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error cancelling order', [
                'error' => $e->getMessage(),
                'order_id' => $order->id,
            ]);
            throw $e;
        }
    }

    /**
     * تحویل سفارش
     */
    public function deliverOrder(Order $order): Order
    {
        if ($order->status !== 'shipped' && $order->status !== 'processing') {
            throw new \Exception('فقط سفارشات ارسال شده یا در حال پردازش قابل تحویل هستند.');
        }

        $order->status = 'delivered';
        $order->save();

        Log::info('Order delivered successfully', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);

        return $order->fresh();
    }

    /**
     * تولید شماره سفارش
     */
    private function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $date = now()->format('Ymd');
        $lastOrder = Order::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastOrder ? ((int)substr($lastOrder->order_number, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * دریافت گزارش سفارشات
     */
    public function getOrdersReport(array $filters = [])
    {
        $query = Order::with(['customer', 'items.product', 'warehouse']);

        if (isset($filters['start_date'])) {
            $query->where('order_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('order_date', '<=', $filters['end_date']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['warehouse_id'])) {
            $query->where('warehouse_id', $filters['warehouse_id']);
        }

        return $query->orderBy('order_date', 'desc')->get();
    }

    /**
     * محاسبه آمار سفارشات
     */
    public function getOrderStats(array $filters = [])
    {
        $orders = $this->getOrdersReport($filters);

        return [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total'),
            'total_cost' => $orders->sum('total_cost'),
            'total_profit' => $orders->sum('gross_profit'),
            'average_profit_margin' => $orders->avg('profit_margin'),
            'pending_orders' => $orders->where('status', 'pending')->count(),
            'completed_orders' => $orders->where('status', 'delivered')->count(),
            'cancelled_orders' => $orders->where('status', 'cancelled')->count(),
        ];
    }
}
