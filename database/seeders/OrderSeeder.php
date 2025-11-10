<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::where('is_active', true)->pluck('id')->toArray();
        $products = Product::where('is_active', true)->where('stock_quantity', '>', 0)->get();
        $users = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'manager']))->pluck('id')->toArray();
        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'failed', 'refunded'];
        $paymentMethods = ['نقدی', 'کارت به کارت', 'چک', 'درگاه آنلاین', 'اعتباری'];

        foreach (range(1, 80) as $i) {
            $customerId = fake()->randomElement($customers);
            $itemCount = fake()->numberBetween(1, 6);
            $selectedProducts = $products->random($itemCount);

            $totalPrice = 0;
            $totalCost = 0;
            $discount = fake()->randomFloat(2, 0, 500000);
            $tax = 0;
            $shippingCost = fake()->randomFloat(2, 0, 150000);
            $items = [];

            foreach ($selectedProducts as $product) {
                $quantity = fake()->numberBetween(1, min(10, $product->stock_quantity));
                $unitPrice = $product->price;
                $costPrice = $product->cost_price ?? $unitPrice * 0.7;

                $itemTotal = $unitPrice * $quantity;
                $itemCost = $costPrice * $quantity;
                $profit = $itemTotal - $itemCost;

                $totalPrice += $itemTotal;
                $totalCost += $itemCost;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'cost_price' => $costPrice,
                    'total_price' => $itemTotal,
                    'total_cost' => $itemCost,
                    'profit' => $profit,
                    'notes' => fake()->optional(0.2)->sentence,
                ];

                // کاهش موجودی
                $product->decrement('stock_quantity', $quantity);
            }

            $finalPrice = $totalPrice - $discount + $tax + $shippingCost;

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customerId,
                'total_price' => $totalPrice,
                'discount' => $discount,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'final_price' => $finalPrice,
                'status' => fake()->randomElement($statuses),
                'payment_status' => fake()->randomElement($paymentStatuses),
                'payment_method' => fake()->optional(0.8)->randomElement($paymentMethods),
                'shipping_address' => fake()->address,
                'billing_address' => fake()->address,
                'notes' => fake()->optional(0.4)->realText(100),
                'customer_notes' => fake()->optional(0.3)->sentence,
                'ordered_at' => Carbon::now()->subDays(fake()->numberBetween(0, 180)),
                'shipped_at' => null,
                'delivered_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // افزودن آیتم‌ها
            foreach ($items as $item) {
                $order->items()->create($item);
            }

            // به‌روزرسانی مانده مشتری
            $customer = Customer::find($customerId);
            if ($order->payment_status === 'paid') {
                $customer->decrement('balance', $finalPrice);
            } else {
                $customer->increment('balance', $finalPrice);
            }
        }
    }
}
