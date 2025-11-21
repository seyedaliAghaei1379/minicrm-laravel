<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\InventoryBatch;
use App\Models\WarehouseTransaction;
use App\Models\CurrentInventory;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * 🏠 داشبورد گزارش‌ها
     */
    public function index()
    {
        // آمار کلی سریع
        $quickStats = [
            'total_products' => Product::where('status', 'active')->count(),
            'total_warehouses' => Warehouse::where('status', 'active')->count(),
            'total_orders' => Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])->count(),
            'total_inventory_value' => $this->calculateTotalInventoryValue(),
            'low_stock_items' => $this->getLowStockCount(),
            'expired_batches' => InventoryBatch::where('expiration_date', '<', now())->count(),
        ];

        // نمودار فروش 7 روز گذشته
        $salesChart = $this->getWeeklySalesData();

        // محصولات پرفروش
        $topProducts = $this->getTopSellingProducts(5);

        return view('reports.index', compact('quickStats', 'salesChart', 'topProducts'));
    }

    /**
     * 📦 گزارش موجودی انبار
     */
    public function inventoryReport(Request $request)
    {
        $query = CurrentInventory::with(['product.category', 'warehouse'])
            ->where('quantity', '>', 0);

        // فیلتر بر اساس انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // فیلتر بر اساس دسته‌بندی
        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // فیلتر موجودی کم
        if ($request->filled('low_stock') && $request->low_stock == '1') {
            $query->whereHas('product', function($q) {
                $q->whereRaw('current_inventories.quantity <= products.minimum_stock_level');
            });
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'product.name');
        $sortOrder = $request->get('sort_order', 'asc');

        if ($sortBy === 'product.name') {
            $query->join('products', 'current_inventories.product_id', '=', 'products.id')
                ->select('current_inventories.*')
                ->orderBy('products.name', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $inventory = $query->paginate(50);

        // محاسبه آمار
        $stats = [
            'total_items' => $inventory->total(),
            'total_quantity' => CurrentInventory::sum('quantity'),
            'total_value' => CurrentInventory::sum(DB::raw('quantity * unit_cost')),
            'low_stock_items' => CurrentInventory::whereHas('product', function($q) {
                $q->whereRaw('current_inventories.quantity <= products.minimum_stock_level');
            })->count(),
        ];

        // داده‌های فیلتر
        $warehouses = Warehouse::where('status', 'active')->get();
        $categories = \App\Models\Category::all();

        return view('reports.inventories', compact('inventory', 'stats', 'warehouses', 'categories'));
    }

    /**
     * 💰 گزارش فروش
     */
    public function salesReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $query = Order::with(['customer', 'items.product'])
            ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereBetween('order_date', [$dateFrom, $dateTo]);

        // فیلتر بر اساس مشتری
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('order_date', 'desc')->paginate(50);

        // آمار فروش
        $stats = [
            'total_orders' => $orders->total(),
            'total_revenue' => Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                ->whereBetween('order_date', [$dateFrom, $dateTo])
                ->sum('total_amount'),
            'total_paid' => Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                ->whereBetween('order_date', [$dateFrom, $dateTo])
                ->sum('paid_amount'),
            'average_order_value' => Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                ->whereBetween('order_date', [$dateFrom, $dateTo])
                ->avg('total_amount'),
            'total_items_sold' => OrderItem::whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            })->sum('quantity'),
        ];

        // نمودار فروش روزانه
        $dailySales = Order::selectRaw('DATE(order_date) as date, SUM(total_amount) as total')
            ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // محصولات پرفروش در این بازه
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(subtotal) as total_revenue'))
            ->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        // داده‌های فیلتر
        $customers = Customer::where('status', 'active')->get();
        $statuses = ['confirmed', 'processing', 'shipped', 'delivered'];

        return view('reports.sales', compact(
            'orders',
            'stats',
            'dailySales',
            'topProducts',
            'customers',
            'statuses',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * 📈 گزارش سود و زیان (Profit & Loss)
     */
    public function profitLossReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        // محاسبه درآمد کل
        $totalRevenue = Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->sum('total_amount');

        // محاسبه بهای تمام شده (COGS)
        $totalCOGS = OrderItem::whereHas('order', function($q) use ($dateFrom, $dateTo) {
            $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                ->whereBetween('order_date', [$dateFrom, $dateTo]);
        })->sum(DB::raw('quantity * cost_price'));

        // سود ناخالص
        $grossProfit = $totalRevenue - $totalCOGS;
        $grossProfitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;

        // تحلیل به تفکیک محصول
        $productAnalysis = OrderItem::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(subtotal) as total_revenue'),
            DB::raw('SUM(quantity * cost_price) as total_cogs'),
            DB::raw('SUM(subtotal - (quantity * cost_price)) as total_profit')
        )
            ->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_profit')
            ->get();

        // تحلیل به تفکیک دسته‌بندی
        $categoryAnalysis = OrderItem::select(
            'products.category_id',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.subtotal) as total_revenue'),
            DB::raw('SUM(order_items.quantity * order_items.cost_price) as total_cogs'),
            DB::raw('SUM(order_items.subtotal - (order_items.quantity * order_items.cost_price)) as total_profit')
        )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            })
            ->groupBy('products.category_id')
            ->with('product.category')
            ->orderByDesc('total_profit')
            ->get();

        // نمودار سود ماهانه
        $monthlyProfit = OrderItem::selectRaw('
                DATE_FORMAT(orders.order_date, "%Y-%m") as month,
                SUM(order_items.subtotal) as revenue,
                SUM(order_items.quantity * order_items.cost_price) as cogs,
                SUM(order_items.subtotal - (order_items.quantity * order_items.cost_price)) as profit
            ')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereBetween('orders.order_date', [$dateFrom, $dateTo])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $stats = [
            'total_revenue' => $totalRevenue,
            'total_cogs' => $totalCOGS,
            'gross_profit' => $grossProfit,
            'gross_profit_margin' => $grossProfitMargin,
        ];

        return view('reports.profit-loss', compact(
            'stats',
            'productAnalysis',
            'categoryAnalysis',
            'monthlyProfit',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * ⏰ گزارش بچ‌های منقضی شده
     */
    public function expiringBatchesReport(Request $request)
    {
        $daysAhead = $request->get('days_ahead', 30);

        $query = InventoryBatch::with(['product', 'warehouse'])
            ->where('available_quantity', '>', 0)
            ->where('expiration_date', '<=', now()->addDays($daysAhead))
            ->where('status', 'active');

        // فیلتر بر اساس انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // مرتب‌سازی بر اساس تاریخ انقضا
        $batches = $query->orderBy('expiration_date', 'asc')->paginate(50);

        // دسته‌بندی بر اساس وضعیت
        $expired = InventoryBatch::where('available_quantity', '>', 0)
            ->where('expiration_date', '<', now())
            ->where('status', 'active')
            ->count();

        $expiringSoon = InventoryBatch::where('available_quantity', '>', 0)
            ->whereBetween('expiration_date', [now(), now()->addDays(7)])
            ->where('status', 'active')
            ->count();

        $expiringThisMonth = InventoryBatch::where('available_quantity', '>', 0)
            ->whereBetween('expiration_date', [now(), now()->addDays(30)])
            ->where('status', 'active')
            ->count();

        $stats = [
            'expired' => $expired,
            'expiring_soon' => $expiringSoon,
            'expiring_this_month' => $expiringThisMonth,
            'total_value_at_risk' => InventoryBatch::where('available_quantity', '>', 0)
                ->where('expiration_date', '<=', now()->addDays($daysAhead))
                ->where('status', 'active')
                ->sum(DB::raw('available_quantity * unit_cost')),
        ];

        $warehouses = Warehouse::where('status', 'active')->get();

        return view('reports.expiring-batches', compact('batches', 'stats', 'warehouses', 'daysAhead'));
    }

    /**
     * 📊 گزارش حرکت محصولات (Product Movement)
     */
    public function productMovementReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $movements = WarehouseTransaction::select(
            'product_id',
            DB::raw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out'),
            DB::raw('SUM(CASE WHEN type = "in" THEN quantity WHEN type = "out" THEN -quantity ELSE 0 END) as net_movement'),
            DB::raw('COUNT(*) as transaction_count')
        )
            ->with('product')
            ->whereBetween('transaction_date', [$dateFrom, $dateTo])
            ->groupBy('product_id')
            ->having('transaction_count', '>', 0);

        // فیلتر بر اساس انبار
        if ($request->filled('warehouse_id')) {
            $movements->where('warehouse_id', $request->warehouse_id);
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'net_movement');
        $sortOrder = $request->get('sort_order', 'desc');
        $movements->orderBy($sortBy, $sortOrder);

        $movements = $movements->paginate(50);

        // آمار کلی
        $stats = [
            'total_products' => $movements->total(),
            'total_in' => WarehouseTransaction::where('type', 'in')
                ->whereBetween('transaction_date', [$dateFrom, $dateTo])
                ->sum('quantity'),
            'total_out' => WarehouseTransaction::where('type', 'out')
                ->whereBetween('transaction_date', [$dateFrom, $dateTo])
                ->sum('quantity'),
            'total_transactions' => WarehouseTransaction::whereBetween('transaction_date', [$dateFrom, $dateTo])->count(),
        ];

        $warehouses = Warehouse::where('status', 'active')->get();

        return view('reports.product-movement', compact('movements', 'stats', 'warehouses', 'dateFrom', 'dateTo'));
    }

    /**
     * 👥 گزارش مشتریان
     */
    public function customerReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subYear()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $customers = Customer::select('customers.*')
            ->withCount(['orders' => function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            }])
            ->withSum(['orders as total_spent' => function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            }], 'total_amount')
            ->having('orders_count', '>', 0)
            ->orderByDesc('total_spent')
            ->paginate(50);

        // آمار کلی
        $stats = [
            'total_customers' => $customers->total(),
            'total_revenue' => $customers->sum('total_spent'),
            'average_order_value' => $customers->avg('total_spent'),
            'top_customer_revenue' => $customers->first() ? $customers->first()->total_spent : 0,
        ];

        // مشتریان برتر
        $topCustomers = Customer::withCount(['orders' => function($q) use ($dateFrom, $dateTo) {
            $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                ->whereBetween('order_date', [$dateFrom, $dateTo]);
        }])
            ->withSum(['orders as total_spent' => function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                    ->whereBetween('order_date', [$dateFrom, $dateTo]);
            }], 'total_amount')
            ->having('orders_count', '>', 0)
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        return view('reports.customers', compact('customers', 'stats', 'topCustomers', 'dateFrom', 'dateTo'));
    }

    /**
     * 📉 گزارش موجودی کم
     */
    public function lowStockReport(Request $request)
    {
        $query = CurrentInventory::with(['product.category', 'warehouse'])
            ->whereHas('product', function($q) {
                $q->whereRaw('current_inventories.quantity <= products.minimum_stock_level');
            });

        // فیلتر بر اساس انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // فیلتر بر اساس دسته‌بندی
        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $lowStockItems = $query->orderBy('quantity', 'asc')->paginate(50);

        // آمار
        $stats = [
            'total_items' => $lowStockItems->total(),
            'critical_items' => CurrentInventory::whereHas('product', function($q) {
                $q->whereRaw('current_inventories.quantity < (products.minimum_stock_level * 0.5)');
            })->count(),
            'out_of_stock' => CurrentInventory::where('quantity', 0)->count(),
        ];

        $warehouses = Warehouse::where('status', 'active')->get();
        $categories = \App\Models\Category::all();

        return view('reports.low-stock', compact('lowStockItems', 'stats', 'warehouses', 'categories'));
    }

    /**
     * 💸 گزارش پرداخت‌ها
     */
    public function paymentReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $query = \App\Models\Payment::with(['order.customer'])
            ->whereBetween('payment_date', [$dateFrom, $dateTo]);

        // فیلتر بر اساس روش پرداخت
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate(50);

        // آمار پرداخت‌ها
        $stats = [
            'total_payments' => $payments->total(),
            'total_amount' => \App\Models\Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
            'cash_payments' => \App\Models\Payment::where('payment_method', 'cash')
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->sum('amount'),
            'card_payments' => \App\Models\Payment::where('payment_method', 'card')
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->sum('amount'),
            'bank_transfer_payments' => \App\Models\Payment::where('payment_method', 'bank_transfer')
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->sum('amount'),
        ];

        // نمودار پرداخت‌های روزانه
        $dailyPayments = \App\Models\Payment::selectRaw('DATE(payment_date) as date, SUM(amount) as total')
            ->whereBetween('payment_date', [$dateFrom, $dateTo])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $paymentMethods = ['cash', 'card', 'bank_transfer', 'check', 'other'];

        return view('reports.payments', compact('payments', 'stats', 'dailyPayments', 'paymentMethods', 'dateFrom', 'dateTo'));
    }

    /**
     * 📤 خروجی Excel گزارش موجودی
     */
    public function exportInventoryExcel(Request $request)
    {
        $query = CurrentInventory::with(['product.category', 'warehouse'])
            ->where('quantity', '>', 0);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        $inventory = $query->get();

        $filename = 'inventory_report_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($inventory) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['محصول', 'دسته‌بندی', 'انبار', 'موجودی', 'هزینه واحد', 'ارزش کل', 'حداقل موجودی']);

            foreach ($inventory as $item) {
                fputcsv($file, [
                    $item->product->name,
                    $item->product->category->name ?? 'N/A',
                    $item->warehouse->name,
                    $item->quantity,
                    $item->unit_cost,
                    $item->quantity * $item->unit_cost,
                    $item->product->minimum_stock_level,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * 📤 خروجی PDF گزارش فروش
     */
    public function exportSalesPdf(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $orders = Order::with(['customer', 'items.product'])
            ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->orderBy('order_date', 'desc')
            ->get();

        $stats = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'total_paid' => $orders->sum('paid_amount'),
        ];

        // استفاده از پکیج PDF مانند DomPDF یا Snappy
        // $pdf = PDF::loadView('reports.sales-pdf', compact('orders', 'stats', 'dateFrom', 'dateTo'));
        // return $pdf->download('sales_report.pdf');

        // برای این مثال، فقط یک پیام برمی‌گردانیم
        return back()->with('info', 'قابلیت خروجی PDF نیاز به نصب پکیج DomPDF دارد.');
    }

    /**
     * 🔧 متدهای کمکی (Helper Methods)
     */

    /**
     * محاسبه ارزش کل موجودی
     */
    private function calculateTotalInventoryValue()
    {
        return CurrentInventory::sum(DB::raw('quantity * unit_cost'));
    }

    /**
     * تعداد آیتم‌های با موجودی کم
     */
    private function getLowStockCount()
    {
        return CurrentInventory::whereHas('product', function($q) {
            $q->whereRaw('current_inventories.quantity <= products.minimum_stock_level');
        })->count();
    }

    /**
     * داده‌های فروش هفتگی برای نمودار
     */
    private function getWeeklySalesData()
    {
        return Order::selectRaw('DATE(order_date) as date, SUM(total_amount) as total')
            ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereBetween('order_date', [now()->subDays(7), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    /**
     * محصولات پرفروش
     */
    private function getTopSellingProducts($limit = 10)
    {
        return OrderItem::select('product_id', DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('order', function($q) {
                $q->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered']);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }
}
