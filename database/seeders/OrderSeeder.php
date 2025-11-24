<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\WarehouseTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // استفاده از تراکنش برای اطمینان از یکپارچگی داده‌ها
        DB::transaction(function () {
            Log::info('🚀 شروع Seeding سفارش‌ها...');

            $customers = Customer::active()->get();
            $warehouses = Warehouse::active()->get();
            $products = Product::active()->get();
            $users = User::all();

            if ($customers->isEmpty() || $warehouses->isEmpty() || $products->isEmpty()) {
                Log::warning('⚠️ داده‌های پایه (مشتری، انبار یا محصول) موجود نیست! لطفاً ابتدا آن‌ها را Seed کنید.');
                return;
            }

            // ایجاد ۵۰ سفارش نمونه
            $ordersCreated = 0;
            for ($i = 1; $i <= 50; $i++) {
                if ($this->createSampleOrder($i, $customers, $warehouses, $products, $users)) {
                    $ordersCreated++;
                }
            }

            Log::info("✅ Seeding سفارش‌ها با موفقیت به پایان رسید. {$ordersCreated} سفارش ایجاد شد.");
        });
    }

    private function createSampleOrder(int $index, $customers, $warehouses, $products, $users): bool
    {
        try {
            $customer = $customers->random();
            $warehouse = $warehouses->random();
            $user = $users->random();

            // تاریخ سفارش تصادفی در ۶ ماه گذشته
            $orderDate = now()->subDays(rand(1, 180))->setHours(rand(8, 20), rand(0, 59));

            // 1. ایجاد سفارش اولیه
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customer->id,
                'warehouse_id' => $warehouse->id,
                'created_by' => $user->id,
                'ordered_at' => $orderDate,
                'status' => 'pending',
                'payment_status' => 'pending',
                'warehouse_status' => 'pending',
                'payment_method' => $this->getRandomPaymentMethod(),
                'shipping_cost' => $this->getRandomShippingCost(),
                'shipping_address' => $customer->address ?? 'آدرس تحویل ثبت نشده',
                'billing_address' => $customer->address ?? 'آدرس صورتحساب ثبت نشده',
                'notes' => $this->getRandomOrderNote($index),
                'customer_notes' => $this->getRandomCustomerNote(),
                'assigned_to' => rand(0, 10) > 7 ? $users->random()->id : null, // 30% شانس اختصاص به کاربر

                // مقادیر مالی موقت
                'subtotal' => 0,
                'total_price' => 0,
                'discount' => 0,
                'tax' => 0,
                'final_price' => 0,
                'total_cost' => 0,
                'gross_profit' => 0,
                'profit_margin' => 0,
            ]);

            // 2. ایجاد آیتم‌های سفارش
            $itemsCreated = $this->createOrderItems($order, $products, $warehouse);

            if ($itemsCreated === 0) {
                $order->forceDelete();
                return false;
            }

            // 3. محاسبه و بروزرسانی مبالغ سفارش
            $order->refresh();
            $order->calculateTotals();

            // 4. اعمال وضعیت نهایی و تاریخ‌های مربوطه
            $this->applyOrderStatusProgression($order, $orderDate);

            Log::info(sprintf(
                "✅ سفارش %s | مبلغ: %s | سود: %s | وضعیت: %s",
                $order->order_number,
                number_format($order->final_price),
                number_format($order->gross_profit),
                $order->status
            ));

            return true;

        } catch (\Exception $e) {
            Log::error("❌ خطا در ایجاد سفارش {$index}: " . $e->getMessage());
            return false;
        }
    }

    private function createOrderItems(Order $order, $products, $warehouse): int
    {
        $itemsCreated = 0;
        $selectedProducts = $products->random(min(rand(1, 6), $products->count()));

        foreach ($selectedProducts as $product) {
            // بررسی موجودی محصول
            $availableStock = $this->getAvailableStock($product->id, $warehouse->id);
            if ($availableStock <= 0) {
                continue;
            }

            $quantity = min(rand(1, 10), (int)$availableStock);
            $unitPrice = $this->getProductPrice($product);

            // محاسبه قیمت تمام شده (FIFO)
            $costCalculation = $this->calculateProductCost($product, $quantity, $warehouse->id);

            // محاسبه تخفیف
            $discountInfo = $this->calculateDiscount($quantity, $unitPrice);

            // محاسبه مالیات
            $taxInfo = $this->calculateTax($quantity, $unitPrice, $discountInfo['amount']);

            // ایجاد آیتم سفارش
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $quantity * $unitPrice,

                // اطلاعات بهای تمام شده
                'cost_price' => $costCalculation['average_cost'],
                'total_cost' => $costCalculation['total_cost'],

                // تخفیف
                'discount_amount' => $discountInfo['amount'],
                'discount_percentage' => $discountInfo['percentage'],

                // مالیات
                'tax_rate' => $taxInfo['rate'],
                'tax_amount' => $taxInfo['amount'],

                'notes' => $this->getRandomItemNote($product->name),
            ]);

            // محاسبه سود آیتم
            $orderItem->calculateTotals();
            $itemsCreated++;
        }

        return $itemsCreated;
    }

    private function applyOrderStatusProgression(Order $order, $orderDate): void
    {
        $statusFlow = $this->getRandomStatusFlow();
        $currentDate = $orderDate->copy();

        foreach ($statusFlow as $status) {
            $updates = ['status' => $status];

            switch ($status) {
                case 'confirmed':
                    $currentDate = $currentDate->addMinutes(rand(30, 120));
                    $updates['ordered_at'] = $currentDate;
                    break;

                case 'processing':
                    $currentDate = $currentDate->addHours(rand(2, 8));
                    $updates['warehouse_status'] = 'preparing';
                    $updates['prepared_at'] = $currentDate;
                    break;

                case 'shipped':
                    $currentDate = $currentDate->addHours(rand(12, 48));
                    $updates['warehouse_status'] = 'shipped';
                    $updates['shipped_at'] = $currentDate;
                    $updates['payment_status'] = $this->getPaymentStatusForShipped();
                    break;

                case 'delivered':
                    $currentDate = $currentDate->addDays(rand(1, 3));
                    $updates['warehouse_status'] = 'delivered';
                    $updates['delivered_at'] = $currentDate;
                    $updates['payment_status'] = 'paid'; // پس از تحویل، پرداخت شده در نظر گرفته می‌شود
                    break;

                case 'cancelled':
                    $updates['payment_status'] = 'refunded';
                    break;
            }

            $order->update($updates);

            // اگر به وضعیت نهایی رسیدیم، متوقف شو
            if (in_array($status, ['delivered', 'cancelled'])) {
                break;
            }
        }
    }

    private function getRandomStatusFlow(): array
    {
        $statusFlows = [
            ['pending', 'confirmed', 'processing', 'shipped', 'delivered'], // 60% جریان عادی
            ['pending', 'confirmed', 'processing', 'shipped', 'delivered'], // جریان عادی
            ['pending', 'confirmed', 'processing', 'shipped', 'delivered'], // جریان عادی
            ['pending', 'confirmed', 'cancelled'], // 10% لغو پس از تایید
            ['pending', 'cancelled'], // 10% لغو سریع
            ['pending', 'confirmed', 'processing'], // 10% در حال پردازش
            ['pending', 'confirmed'], // 10% فقط تایید شده
        ];

        return $statusFlows[array_rand($statusFlows)];
    }

    private function getAvailableStock(int $productId, int $warehouseId): float
    {
        try {
            $in = WarehouseTransaction::where('warehouse_id', $warehouseId)
                ->where('product_id', $productId)
                ->where('status', 'APPROVED')
                ->whereIn('transaction_type', ['IN', 'ADJUSTMENT'])
                ->sum('quantity');

            $out = WarehouseTransaction::where('warehouse_id', $warehouseId)
                ->where('product_id', $productId)
                ->where('status', 'APPROVED')
                ->whereIn('transaction_type', ['OUT', 'ADJUSTMENT'])
                ->sum('quantity');

            return max(0, $in - $out);
        } catch (\Exception $e) {
            Log::warning("خطا در محاسبه موجودی محصول {$productId}: " . $e->getMessage());
            return 0;
        }
    }

    private function calculateProductCost(Product $product, float $quantity, int $warehouseId): array
    {
        try {
            // شبیه‌سازی محاسبه FIFO - در واقعیت از متد calculateCostForSale مدل Product استفاده کنید
            $baseCost = $product->price * (rand(60, 85) / 100); // 60-85% قیمت فروش
            $totalCost = $baseCost * $quantity;

            return [
                'total_cost' => round($totalCost, 2),
                'average_cost' => round($baseCost, 2),
                'batches' => []
            ];
        } catch (\Exception $e) {
            // اگر محاسبه با خطا مواجه شد، از قیمت پایه استفاده کن
            $baseCost = $product->price * 0.7;
            $totalCost = $baseCost * $quantity;

            return [
                'total_cost' => round($totalCost, 2),
                'average_cost' => round($baseCost, 2),
                'batches' => []
            ];
        }
    }

    private function getProductPrice(Product $product): float
    {
        // کمی نوسان در قیمت برای واقعی‌تر شدن داده‌ها
        $variation = rand(-5, 10) / 100; // -5% تا +10% تغییر
        return round($product->price * (1 + $variation), 2);
    }

    private function calculateDiscount(float $quantity, float $unitPrice): array
    {
        $hasDiscount = rand(1, 10) > 7; // 30% شانس تخفیف

        if (!$hasDiscount) {
            return ['amount' => 0, 'percentage' => 0];
        }

        $percentage = rand(5, 25); // 5% تا 25% تخفیف
        $totalPrice = $quantity * $unitPrice;
        $amount = round(($totalPrice * $percentage) / 100, 2);

        return ['amount' => $amount, 'percentage' => $percentage];
    }

    private function calculateTax(float $quantity, float $unitPrice, float $discountAmount): array
    {
        $rate = 9; // 9% مالیات بر ارزش افزوده
        $taxableAmount = ($quantity * $unitPrice) - $discountAmount;
        $amount = round(($taxableAmount * $rate) / 100, 2);

        return ['rate' => $rate, 'amount' => $amount];
    }

    private function getRandomPaymentMethod(): string
    {
        $methods = ['cash', 'card', 'transfer', 'check', 'online'];
        $weights = [2, 4, 2, 1, 3]; // وزن‌های مختلف برای روش‌های پرداخت

        $randomIndex = $this->getWeightedRandom($weights);
        return $methods[$randomIndex];
    }

    private function getRandomShippingCost(): float
    {
        $options = [
            0, 0, 0, // 30% رایگان
            50000, 75000, 100000, 150000, 200000 // هزینه‌های مختلف
        ];

        return $options[array_rand($options)];
    }

    private function getPaymentStatusForShipped(): string
    {
        $options = ['paid' => 7, 'pending' => 2, 'failed' => 1];
        return $this->getWeightedRandomChoice($options);
    }

    private function getRandomOrderNote(int $index): ?string
    {
        $notes = [
            "سفارش نمونه شماره {$index}",
            "تست سیستم - سفارش {$index}",
            "سفارش آزمایشی",
            "نمونه برای نمایش در داشبورد",
            null, null, null // 30% بدون یادداشت
        ];

        return $notes[array_rand($notes)];
    }

    private function getRandomCustomerNote(): ?string
    {
        $notes = [
            "لطفا قبل از ارسال تماس بگیرید.",
            "تحویل در ساعت اداری",
            "در صورت عدم حضور، با پیک هماهنگ شود",
            "بسته‌بندی محکم باشد",
            null, null, null, null, null // 50% بدون یادداشت مشتری
        ];

        return $notes[array_rand($notes)];
    }

    private function getRandomItemNote(string $productName): ?string
    {
        $notes = [
            "رنگ: مشکی",
            "سایز: بزرگ",
            "مدل: 2024",
            "تضمین اصل بودن کالا",
            "بسته‌بندی اورجینال",
            null, null, null, null // 60% بدون یادداشت
        ];

        return $notes[array_rand($notes)];
    }

    private function getWeightedRandom(array $weights): int
    {
        $total = array_sum($weights);
        $random = rand(1, $total);
        $current = 0;

        foreach ($weights as $index => $weight) {
            $current += $weight;
            if ($random <= $current) {
                return $index;
            }
        }

        return 0;
    }

    private function getWeightedRandomChoice(array $weightedOptions): string
    {
        $options = [];
        foreach ($weightedOptions as $option => $weight) {
            for ($i = 0; $i < $weight; $i++) {
                $options[] = $option;
            }
        }

        return $options[array_rand($options)];
    }
}
