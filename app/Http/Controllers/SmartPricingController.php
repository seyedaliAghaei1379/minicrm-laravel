<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class SmartPricingController extends Controller
{
    public function index()
    {
        $products = Product::select('id', 'name')
            ->get()
            ->map(function ($product) {
                return (object)[
                    'id' => $product->id,
                    'name' => $product->name,
                    'stock_quantity' => $product->total_stock
                ];
            });

        return view('smart-pricing.index', compact('products'));
    }

    public function getProductStats(Request $request)
    {
        $productId = $request->product_id;
        $product = Product::with(['currentInventory'])->findOrFail($productId);

        // محاسبه آمار 30 روز اخیر
        $lastMonth = Carbon::now()->subDays(30);

        // استفاده از رابطه order_items برای محاسبه آمار
        $orderItems = OrderItem::where('product_id', $productId)
            ->whereHas('order', function ($query) use ($lastMonth) {
                $query->where('created_at', '>=', $lastMonth);
            })
            ->get();

        $orderCount = $orderItems->count();
        $totalSold = $orderItems->sum('quantity');
        $totalRevenue = $orderItems->sum('total_price');
        $avgPrice = $totalSold > 0 ? $totalRevenue / $totalSold : 0;

        // محاسبه سهم از کل فروش
        $allRevenue = OrderItem::whereHas('order', function ($query) use ($lastMonth) {
            $query->where('created_at', '>=', $lastMonth);
        })
            ->sum('total_price');

        $sharePercent = $allRevenue > 0 ? ($totalRevenue / $allRevenue) * 100 : 0;

        // محاسبه میانگین فروش روزانه
        $dailyAvgSales = $totalSold / 30;
        $currentStock = $product->total_stock;
        $daysStock = $dailyAvgSales > 0 ? ceil($currentStock / $dailyAvgSales) : 0;

        // قیمت FIFO
        $fifoCost = $this->getProductFifoCost($product);

        return response()->json([
            'success' => true,
            'data' => [
                'orderCount' => number_format($orderCount),
                'totalSold' => number_format($totalSold) . ' واحد',
                'avgPrice' => number_format($avgPrice) . ' تومان',
                'totalRevenue' => number_format($totalRevenue) . ' تومان',
                'sharePercent' => number_format($sharePercent, 1) . '%',
                'currentStock' => number_format($currentStock) . ' واحد',
                'daysStock' => $daysStock . ' روز',
                'fifoCost' => number_format($fifoCost) . ' تومان',
                'fifoCostRaw' => $fifoCost,
                'dailyAvgSales' => round($dailyAvgSales, 2),
                'productName' => $product->name
            ]
        ]);
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'production_days' => 'required|integer|min:1',
            'worker_count' => 'required|integer|min:1',
            'monthly_salary_per_worker' => 'required|numeric|min:0',
            'monthly_rent' => 'required|numeric|min:0',
            'monthly_utilities' => 'required|numeric|min:0',
            'monthly_admin' => 'required|numeric|min:0',
            'monthly_depreciation' => 'required|numeric|min:0',
            'packaging_per_unit' => 'required|numeric|min:0',
            'transport_per_unit' => 'required|numeric|min:0',
            'marketing_percent' => 'required|numeric|min:0|max:100',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        // استخراج داده‌ها
        $quantity = $validated['quantity'];
        $productionDays = $validated['production_days'];
        $workerCount = $validated['worker_count'];
        $monthlySalaryPerWorker = $validated['monthly_salary_per_worker'];

        // محاسبه هزینه‌های ماهانه کل
        $monthlyRent = $validated['monthly_rent'];
        $monthlyUtilities = $validated['monthly_utilities'];
        $monthlyAdmin = $validated['monthly_admin'];
        $monthlyDepreciation = $validated['monthly_depreciation'];

        // هزینه کارگر برای تعداد روز تولید
        $totalWorkerCost = ($monthlySalaryPerWorker * $workerCount / 30) * $productionDays;
        $workerCostPerUnit = $totalWorkerCost / $quantity;

        // هزینه‌های ثابت برای تعداد روز تولید
        $rentForPeriod = ($monthlyRent / 30) * $productionDays;
        $utilitiesForPeriod = ($monthlyUtilities / 30) * $productionDays;
        $adminForPeriod = ($monthlyAdmin / 30) * $productionDays;
        $depreciationForPeriod = ($monthlyDepreciation / 30) * $productionDays;

        // محاسبه به ازای هر واحد
        $rentPerUnit = $rentForPeriod / $quantity;
        $utilitiesPerUnit = $utilitiesForPeriod / $quantity;
        $adminPerUnit = $adminForPeriod / $quantity;
        $depreciationPerUnit = $depreciationForPeriod / $quantity;

        // هزینه‌های متغیر
        $packagingPerUnit = $validated['packaging_per_unit'];
        $transportPerUnit = $validated['transport_per_unit'];

        // قیمت FIFO
        $product = Product::findOrFail($validated['product_id']);
        $fifoCost = $this->getProductFifoCost($product);

        // قیمت تمام شده هر واحد (بدون بازاریابی)
        $costPerUnit = $fifoCost + $workerCostPerUnit + $rentPerUnit +
            $utilitiesPerUnit + $adminPerUnit + $depreciationPerUnit +
            $packagingPerUnit + $transportPerUnit;

        // محاسبه قیمت‌های پیشنهادی با سطوح مختلف سود
        $priceLevels = [
            'minimum' => ['margin' => 1.10, 'label' => 'حداقل (۱۰٪ سود)'], // 10% سود
            'competitive' => ['margin' => 1.20, 'label' => 'رقابتی (۲۰٪ سود)'], // 20% سود
            'optimal' => ['margin' => 1.35, 'label' => 'بهینه (۳۵٪ سود)'], // 35% سود
            'premium' => ['margin' => 1.50, 'label' => 'پریمیوم (۵۰٪ سود)'], // 50% سود
        ];

        $calculatedPrices = [];

        foreach ($priceLevels as $key => $level) {
            $basePrice = round($costPerUnit * $level['margin'], 2);

            // محاسبه هزینه‌های اضافی
            $marketingPercent = $validated['marketing_percent'] / 100;
            $discountPercent = ($validated['discount_percent'] ?? 0) / 100;
            $taxRate = ($validated['tax_rate'] ?? 0) / 100;

            // قیمت با بازاریابی
            $priceWithMarketing = $basePrice * (1 + $marketingPercent);

            // اعمال تخفیف
            $priceAfterDiscount = $priceWithMarketing * (1 - $discountPercent);

            // اعمال مالیات
            $finalPrice = $priceAfterDiscount * (1 + $taxRate);

            // محاسبه سود
            $marketingCost = $basePrice * $marketingPercent;
            $discountAmount = $priceWithMarketing * $discountPercent;
            $taxAmount = $priceAfterDiscount * $taxRate;

            $netProfit = $finalPrice - $costPerUnit - $marketingCost;
            $profitMargin = $finalPrice > 0 ? ($netProfit / $finalPrice) * 100 : 0;

            $calculatedPrices[$key] = [
                'label' => $level['label'],
                'base_price' => round($basePrice, 2),
                'price_with_marketing' => round($priceWithMarketing, 2),
                'price_after_discount' => round($priceAfterDiscount, 2),
                'final_price' => round($finalPrice, 2),
                'cost_breakdown' => [
                    'production_cost' => round($costPerUnit, 2),
                    'marketing_cost' => round($marketingCost, 2),
                    'discount_amount' => round($discountAmount, 2),
                    'tax_amount' => round($taxAmount, 2),
                ],
                'profit' => [
                    'net_per_unit' => round($netProfit, 2),
                    'margin_percent' => round($profitMargin, 1),
                    'total_for_order' => round($netProfit * $quantity, 2)
                ]
            ];
        }

        // محاسبه خلاصه سفارش (با قیمت بهینه به عنوان پیش‌فرض)
        $optimalPrice = $calculatedPrices['optimal']['final_price'];
        $optimalProfitPerUnit = $calculatedPrices['optimal']['profit']['net_per_unit'];

        $orderSummary = [
            'quantity' => $quantity,
            'total_units' => round($quantity, 3),
            'total_production_cost' => round($costPerUnit * $quantity, 2),
            'total_revenue' => round($optimalPrice * $quantity, 2),
            'total_profit' => round($optimalProfitPerUnit * $quantity, 2),
            'profit_margin' => $calculatedPrices['optimal']['profit']['margin_percent']
        ];

        // اطلاعات تولید
        $productionInfo = [
            'production_days' => $productionDays,
            'worker_count' => $workerCount,
            'total_worker_cost' => round($totalWorkerCost, 2),
            'total_fixed_costs' => round($rentForPeriod + $utilitiesForPeriod + $adminForPeriod + $depreciationForPeriod, 2),
            'daily_production_rate' => round($quantity / $productionDays, 2),
            'worker_cost_per_day' => round($totalWorkerCost / $productionDays, 2)
        ];

        // خلاصه هزینه‌ها
        $costBreakdown = [
            'fifo_cost' => round($fifoCost, 2),
            'worker_cost_per_unit' => round($workerCostPerUnit, 2),
            'rent_per_unit' => round($rentPerUnit, 2),
            'utilities_per_unit' => round($utilitiesPerUnit, 2),
            'admin_per_unit' => round($adminPerUnit, 2),
            'depreciation_per_unit' => round($depreciationPerUnit, 2),
            'packaging_per_unit' => round($packagingPerUnit, 2),
            'transport_per_unit' => round($transportPerUnit, 2),
            'total_cost_per_unit' => round($costPerUnit, 2),
            'total_period_cost' => round($totalWorkerCost + $rentForPeriod + $utilitiesForPeriod + $adminForPeriod + $depreciationForPeriod, 2)
        ];

        // اطلاعات محصول
        $productInfo = [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'current_stock' => $product->total_stock,
            'current_price' => $product->price,
            'average_cost' => $product->average_cost
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'product_info' => $productInfo,
                'cost_breakdown' => $costBreakdown,
                'calculated_prices' => $calculatedPrices,
                'order_summary' => $orderSummary,
                'production_info' => $productionInfo,
                'pricing_parameters' => [
                    'marketing_percent' => $validated['marketing_percent'],
                    'discount_percent' => $validated['discount_percent'] ?? 0,
                    'tax_rate' => $validated['tax_rate'] ?? 0,
                    'quantity' => $quantity
                ]
            ]
        ]);
    }

    /**
     * دریافت لیست محصولات برای Autocomplete
     */
    public function getProducts(Request $request)
    {
        $search = $request->get('search', '');

        $products = Product::with('currentInventory') // اضافه کردن eager loading
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhere('barcode', 'like', "%{$search}%");
        })
            ->select('id', 'name', 'sku', 'barcode', 'price', 'unit')
            ->limit(20)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'barcode' => $product->barcode,
                    'price' => $product->price,
                    'unit' => $product->unit,
                    'total_stock' => $product->total_stock // حالا accessor به درستی کار می‌کند
                ];
            });

        return response()->json($products);
    }


    /**
     * محاسبه قیمت FIFO برای محصول
     */
    private function getProductFifoCost(Product $product): float
    {
        // اگر موجودی‌ای نداشتیم، از average_cost استفاده می‌کنیم
        if ($product->total_stock <= 0) {
            return (float)$product->average_cost;
        }

        // اولین بچ موجود بر اساس FIFO
        $firstBatch = $product->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        return $firstBatch ? (float)$firstBatch->unit_cost : (float)$product->average_cost;
    }
}
