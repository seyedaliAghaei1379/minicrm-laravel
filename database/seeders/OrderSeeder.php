<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Log::info('شروع Seeding سفارشات...');

            $customers = Customer::all();
            $warehouses = Warehouse::all();
            $products = Product::where('status', 'active')->get();

            if ($customers->isEmpty() || $warehouses->isEmpty() || $products->isEmpty()) {
                Log::warning('داده‌های پایه (مشتری، انبار یا محصول) وجود ندارد!');
                return;
            }

            // ایجاد 30 سفارش نمونه
            for ($i = 1; $i <= 30; $i++) {
                $this->createSampleOrder($i, $customers, $warehouses, $products);
            }

            Log::info('✅ Seeding سفارشات با موفقیت انجام شد.');
        });
    }

    private function createSampleOrder(int $index, $customers, $warehouses, $products): void
    {
        try {
            $customer = $customers->random();
            $warehouse = $warehouses->random();

            // تاریخ تصادفی در 6 ماه گذشته
            $orderedAt = now()->subDays(rand(1, 180));

            // تعیین وضعیت بر اساس تاریخ
            $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
            $targetStatus = $statuses[array_rand($statuses)];

            $paymentStatus = in_array($targetStatus, ['delivered', 'shipped']) ? 'paid' :
                (rand(1, 10) > 7 ? 'paid' : 'pending');

            // ایجاد سفارش اولیه - همیشه با وضعیت pending
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customer->id,
                'warehouse_id' => $warehouse->id,
                'ordered_at' => $orderedAt,
                'status' => 'pending', // همیشه از pending شروع می‌شه
                'payment_status' => $paymentStatus,
                'payment_method' => ['cash', 'card', 'online', 'credit'][array_rand(['cash', 'card', 'online', 'credit'])],
                'shipping_cost' => rand(0, 5) > 3 ? rand(50000, 200000) : 0,
                'shipping_address' => $customer->address ?? 'آدرس نامشخص',
                'billing_address' => $customer->address ?? 'آدرس نامشخص',
                'notes' => rand(0, 10) > 7 ? 'یادداشت تست سفارش شماره ' . $index : null,
                'created_by' => 1,

                // مقادیر موقت - بعداً محاسبه می‌شن
                'subtotal' => 0,
                'total_price' => 0,
                'discount' => 0,
                'tax' => 0,
                'final_price' => 0,
                'total_cost' => 0,
                'gross_profit' => 0,
                'profit_margin' => 0,
            ]);

            // تعداد آیتم‌های سفارش (2 تا 5 محصول)
            $itemCount = rand(2, 5);
            $selectedProducts = $products->random(min($itemCount, $products->count()));

            $totalDiscount = 0; // جمع تخفیف‌های آیتم‌ها
            $totalTax = 0;      // جمع مالیات‌های آیتم‌ها

            foreach ($selectedProducts as $product) {
                // بررسی موجودی در انبار
                $availableStock = $this->getAvailableStock($product->id, $warehouse->id);

                if ($availableStock <= 0) {
                    Log::info("محصول {$product->name} موجودی کافی ندارد، از آیتم‌ها حذف می‌شود.");
                    continue;
                }

                $quantity = rand(1, min(10, (int)$availableStock));
                $unitPrice = $product->price;

                // تخفیف در سطح آیتم (30% احتمال دارد تخفیف داشته باشد)
                $hasDiscount = rand(1, 10) > 7;
                $discountType = $hasDiscount ? (rand(0, 1) ? 'percentage' : 'fixed') : null;
                $discountValue = 0;
                $discountAmount = 0;

                if ($hasDiscount) {
                    if ($discountType === 'percentage') {
                        $discountValue = rand(5, 30); // 5% تا 30%
                        $subtotal = $quantity * $unitPrice;
                        $discountAmount = round(($subtotal * $discountValue) / 100, 2);
                    } else {
                        $discountValue = rand(10000, 100000); // تخفیف ثابت
                        $discountAmount = $discountValue;
                    }
                }

                // محاسبه subtotal آیتم
                $itemSubtotal = $quantity * $unitPrice;

                // مالیات (9% بر روی مبلغ پس از تخفیف)
                $amountAfterDiscount = $itemSubtotal - $discountAmount;
                $taxRate = 9;
                $taxAmount = round(($amountAfterDiscount * $taxRate) / 100, 2);

                // مجموع نهایی آیتم
                $itemTotal = $amountAfterDiscount + $taxAmount;

                // ایجاد آیتم سفارش
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_type' => $discountType,
                    'discount_value' => $discountValue,
                    'discount_amount' => $discountAmount,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'subtotal' => $itemSubtotal,
                    'total' => $itemTotal,
                    'notes' => null,

                    // این فیلدها بعداً با FIFO پر می‌شن
                    'cost_price' => 0,
                    'total_cost' => 0,
                    'profit' => 0,
                    'profit_margin' => 0,
                ]);

                $totalDiscount += $discountAmount;
                $totalTax += $taxAmount;

                Log::info("آیتم سفارش: محصول {$product->name}, تعداد {$quantity}, قیمت واحد {$unitPrice}, تخفیف {$discountAmount}, مالیات {$taxAmount}");
            }

            // بررسی اینکه آیا آیتمی اضافه شد
            if ($order->items()->count() === 0) {
                Log::warning("سفارش {$order->order_number} هیچ آیتمی ندارد و حذف می‌شود.");
                $order->forceDelete();
                return;
            }

            // محاسبه مجدد مبالغ سفارش
            $order->refresh();
            $order->calculateTotals();

            // به‌روزرسانی فیلدهای تخفیف و مالیات که از آیتم‌ها جمع شدن
            $order->update([
                'discount' => $totalDiscount,
                'tax' => $totalTax,
            ]);

            // پردازش بر اساس وضعیت هدف
            if (in_array($targetStatus, ['processing', 'shipped', 'delivered'])) {
                // تغییر به processing که FIFO رو اجرا می‌کنه
                $order->markAsProcessing();

                // اگر باید shipped باشه
                if (in_array($targetStatus, ['shipped', 'delivered'])) {
                    $shippedAt = $orderedAt->copy()->addDays(rand(1, 3));
                    $order->markAsShipped($shippedAt);
                }

                // اگر باید delivered باشه
                if ($targetStatus === 'delivered') {
                    $deliveredAt = $order->shipped_at->copy()->addDays(rand(1, 5));
                    $order->markAsDelivered($deliveredAt);
                }
            } elseif ($targetStatus === 'confirmed') {
                // اگر فقط confirmed باشه
                $order->markAsConfirmed();
            }

            Log::info("✅ سفارش {$order->order_number} با {$order->items->count()} آیتم ایجاد شد. وضعیت نهایی: {$order->status}");

        } catch (\Exception $e) {
            Log::error("❌ خطا در ایجاد سفارش {$index}: " . $e->getMessage());
            throw $e;
        }
    }

    private function getAvailableStock(int $productId, int $warehouseId): float
    {
        $batches = WarehouseTransaction::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->where('transaction_type', 'in')
            ->where('status', 'completed')
            ->where('quantity', '>', 0)
            ->sum('quantity');

        return $batches;
    }
}
