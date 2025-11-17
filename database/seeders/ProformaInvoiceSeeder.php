<?php

namespace Database\Seeders;

use App\Models\ProformaInvoice;
use App\Models\ProformaInvoiceItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ProformaInvoiceSeeder extends Seeder
{
    public function run(): void
    {
        // تغییر is_active به status و استفاده از 'active'
        $customers = Customer::where('status', 'active')->pluck('id')->toArray();
        $products = Product::where('status', 'active')->get();


        $statuses = ['draft', 'sent', 'accepted', 'rejected', 'converted'];
        $paymentMethods = ['نقدی', 'کارت به کارت', 'چک', 'اعتباری'];

        // بررسی اینکه آیا مشتریان و محصولات فعال وجود دارند
        if (empty($customers) || $products->isEmpty()) {
            $this->command->warn('No active customers or products found. Skipping ProformaInvoice seeding.');
            return;
        }

        foreach (range(1, 60) as $i) {
            $itemCount = fake()->numberBetween(1, 5);
            // اطمینان از اینکه تعداد محصولات انتخابی از تعداد کل محصولات موجود بیشتر نشود
            $selectedProducts = $products->random(min($itemCount, $products->count()));

            // اگر محصولی برای انتخاب وجود ندارد، این مرحله را رد کنید
            if ($selectedProducts->isEmpty()) {
                continue;
            }

            $totalPrice = 0;

            $proforma = ProformaInvoice::create([
                'invoice_number' => 'PF-' . now()->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_id' => fake()->randomElement($customers),
                'total_price' => 0, // موقتاً صفر
                'discount' => fake()->randomFloat(2, 0, 300000),
                'tax' => 0,
                'shipping_cost' => fake()->randomFloat(2, 0, 100000),
                'final_price' => 0,
                'payment_method' => fake()->optional(0.7)->randomElement($paymentMethods),
                'shipping_address' => fake()->address,
                'billing_address' => fake()->address,
                'notes' => fake()->optional(0.3)->sentence,
                'customer_notes' => fake()->optional(0.2)->sentence,
                'valid_until' => Carbon::now()->addDays(fake()->numberBetween(7, 30)),
                'status' => fake()->randomElement($statuses),
                'sent_at' => fake()->optional(0.6)->dateTimeBetween('-30 days', 'now'),
                'accepted_at' => fake()->optional(0.3)->dateTimeBetween('-20 days', 'now'),
            ]);

            // ایجاد آیتم‌ها
            foreach ($selectedProducts as $product) {
                $quantity = fake()->numberBetween(1, 20);
                $unitPrice = fake()->randomFloat(2, 100000, 5000000);
                $costPrice = $unitPrice * 0.7;
                $itemTotal = $unitPrice * $quantity;
                $totalPrice += $itemTotal;

                ProformaInvoiceItem::create([
                    'proforma_invoice_id' => $proforma->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'cost_price' => $costPrice,
                    'total_price' => $itemTotal,
                    'notes' => fake()->optional(0.2)->sentence,
                ]);
            }

            // به‌روزرسانی مبالغ کل
            $finalPrice = $totalPrice - $proforma->discount + $proforma->tax + $proforma->shipping_cost;
            $proforma->update([
                'total_price' => $totalPrice,
                'final_price' => $finalPrice,
            ]);
        }
    }
}
