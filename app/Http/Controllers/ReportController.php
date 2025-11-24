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
use App\Models\ProductCategory;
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
            'total_orders' => Order::whereIn('status', ['processing', 'shipped', 'delivered'])->count(),
            'total_inventory_value' => $this->calculateTotalInventoryValue(),
            'low_stock_items' => $this->getLowStockCount(),
            'expired_batches' => InventoryBatch::where('expiry_date', '<', now())
                ->where('remaining_quantity', '>', 0)
                ->count(),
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
            ->where('physical_quantity', '>', 0);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('low_stock') && $request->low_stock == '1') {
            $query->whereHas('product', function($q) {
                $q->whereRaw('current_inventory.physical_quantity <= products.min_stock');
            });
        }

        $sortBy = $request->get('sort_by', 'product.name');
        $sortOrder = $request->get('sort_order', 'asc');

        if ($sortBy === 'product.name') {
            $query->join('products', 'current_inventory.product_id', '=', 'products.id')
                ->select('current_inventory.*')
                ->orderBy('products.name', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $inventory = $query->paginate(50);

        $stats = [
            'total_items' => $inventory->total(),
            'total_quantity' => CurrentInventory::sum('physical_quantity'),
            'total_value' => CurrentInventory::sum('total_value'),
            'low_stock_items' => CurrentInventory::whereHas('product', function($q) {
                $q->whereRaw('current_inventory.physical_quantity <= products.min_stock');
            })->count(),
        ];

        $warehouses = Warehouse::where('status', 'active')->get();
        $categories = ProductCategory::all();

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
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->whereBetween('ordered_at', [$dateFrom, $dateTo]);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('ordered_at', 'desc')->paginate(50);

        // ✅ اصلاح: استفاده از unit_price * quantity
        $stats = [
            'total_orders' => $orders->total(),
            'total_revenue' => Order::whereIn('status', ['processing', 'shipped', 'delivered'])
                ->whereBetween('ordered_at', [$dateFrom, $dateTo])
                ->sum('final_price'),
            'total_paid' => Order::whereIn('status', ['processing', 'shipped', 'delivered'])
                ->whereBetween('ordered_at', [$dateFrom, $dateTo])
                ->where('payment_status', 'paid')
                ->sum('final_price'),
            'average_order_value' => Order::whereIn('status', ['processing', 'shipped', 'delivered'])
                ->whereBetween('ordered_at', [$dateFrom, $dateTo])
                ->avg('final_price'),
            'total_items_sold' => OrderItem::whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            })->sum('quantity'),
        ];

        $dailySales = Order::selectRaw('DATE(ordered_at) as date, SUM(final_price) as total')
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->whereBetween('ordered_at', [$dateFrom, $dateTo])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // ✅ اصلاح کامل: محاسبه درآمد از unit_price * quantity
        $topProducts = OrderItem::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(unit_price * quantity) as total_revenue')
        )
            ->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        $customers = Customer::where('status', 'active')->get();
        $statuses = ['processing', 'shipped', 'delivered'];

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
     * 📈 گزارش سود و زیان
     */
    public function profitLossReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $totalRevenue = Order::whereIn('status', ['processing', 'shipped', 'delivered'])
            ->whereBetween('ordered_at', [$dateFrom, $dateTo])
            ->sum('final_price');

        $totalCOGS = Order::whereIn('status', ['processing', 'shipped', 'delivered'])
            ->whereBetween('ordered_at', [$dateFrom, $dateTo])
            ->sum('total_cost');

        $grossProfit = $totalRevenue - $totalCOGS;
        $grossProfitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;

        // ✅ اصلاح: محاسبه صحیح درآمد و سود
        $productAnalysis = OrderItem::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(unit_price * quantity) as total_revenue'),
            DB::raw('SUM(total_cost) as total_cogs'),
            DB::raw('SUM((unit_price * quantity) - total_cost) as total_profit')
        )
            ->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_profit')
            ->get();

        // ✅ اصلاح: تحلیل دسته‌بندی
        $categoryAnalysis = OrderItem::select(
            'products.category_id',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.unit_price * order_items.quantity) as total_revenue'),
            DB::raw('SUM(order_items.total_cost) as total_cogs'),
            DB::raw('SUM((order_items.unit_price * order_items.quantity) - order_items.total_cost) as total_profit')
        )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            })
            ->with('product.category')
            ->groupBy('products.category_id')
            ->orderByDesc('total_profit')
            ->get();

        $monthlyProfit = Order::selectRaw('
                DATE_FORMAT(ordered_at, "%Y-%m") as month,
                SUM(final_price) as revenue,
                SUM(total_cost) as cogs,
                SUM(gross_profit) as profit
            ')
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->whereBetween('ordered_at', [$dateFrom, $dateTo])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $stats = [
            'total_revenue' => $totalRevenue,
            'total_cogs' => $totalCOGS,
            'gross_profit' => $grossProfit,
            'gross_profit_margin' => round($grossProfitMargin, 2),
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
            ->where('remaining_quantity', '>', 0)
            ->where('expiry_date', '<=', now()->addDays($daysAhead))
            ->whereNotNull('expiry_date');

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        $batches = $query->orderBy('expiry_date', 'asc')->paginate(50);

        $expired = InventoryBatch::where('remaining_quantity', '>', 0)
            ->where('expiry_date', '<', now())
            ->count();

        $expiringSoon = InventoryBatch::where('remaining_quantity', '>', 0)
            ->whereBetween('expiry_date', [now(), now()->addDays(7)])
            ->count();

        $expiringThisMonth = InventoryBatch::where('remaining_quantity', '>', 0)
            ->whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->count();

        $stats = [
            'expired' => $expired,
            'expiring_soon' => $expiringSoon,
            'expiring_this_month' => $expiringThisMonth,
            'total_value_at_risk' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->where('expiry_date', '<=', now()->addDays($daysAhead))
                ->sum(DB::raw('remaining_quantity * unit_cost')),
        ];

        $warehouses = Warehouse::where('status', 'active')->get();

        return view('reports.expiring-batches', compact('batches', 'stats', 'warehouses', 'daysAhead'));
    }

    /**
     * 📊 گزارش حرکت محصولات
     */
    public function productMovementReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $movements = WarehouseTransaction::select(
            'product_id',
            DB::raw('SUM(CASE WHEN transaction_type = "IN" THEN quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN transaction_type = "OUT" THEN quantity ELSE 0 END) as total_out'),
            DB::raw('SUM(CASE WHEN transaction_type = "IN" THEN quantity WHEN transaction_type = "OUT" THEN -quantity ELSE 0 END) as net_movement'),
            DB::raw('COUNT(*) as transaction_count')
        )
            ->with('product')
            ->where('status', 'APPROVED')
            ->whereBetween('transaction_date', [$dateFrom, $dateTo])
            ->groupBy('product_id')
            ->having('transaction_count', '>', 0);

        if ($request->filled('warehouse_id')) {
            $movements->where('warehouse_id', $request->warehouse_id);
        }

        $sortBy = $request->get('sort_by', 'net_movement');
        $sortOrder = $request->get('sort_order', 'desc');
        $movements->orderBy($sortBy, $sortOrder);

        $movements = $movements->paginate(50);

        $stats = [
            'total_products' => $movements->total(),
            'total_in' => WarehouseTransaction::where('transaction_type', 'IN')
                ->where('status', 'APPROVED')
                ->whereBetween('transaction_date', [$dateFrom, $dateTo])
                ->sum('quantity'),
            'total_out' => WarehouseTransaction::where('transaction_type', 'OUT')
                ->where('status', 'APPROVED')
                ->whereBetween('transaction_date', [$dateFrom, $dateTo])
                ->sum('quantity'),
            'total_transactions' => WarehouseTransaction::where('status', 'APPROVED')
                ->whereBetween('transaction_date', [$dateFrom, $dateTo])
                ->count(),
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
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            }])
            ->withSum(['orders as total_spent' => function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            }], 'final_price')
            ->having('orders_count', '>', 0)
            ->orderByDesc('total_spent')
            ->paginate(50);

        $stats = [
            'total_customers' => $customers->total(),
            'total_revenue' => $customers->sum('total_spent'),
            'average_order_value' => $customers->avg('total_spent'),
            'top_customer_revenue' => $customers->first() ? $customers->first()->total_spent : 0,
        ];

        $topCustomers = Customer::withCount(['orders' => function($q) use ($dateFrom, $dateTo) {
            $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
        }])
            ->withSum(['orders as total_spent' => function($q) use ($dateFrom, $dateTo) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered'])
                    ->whereBetween('ordered_at', [$dateFrom, $dateTo]);
            }], 'final_price')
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
                $q->whereRaw('current_inventory.physical_quantity <= products.min_stock');
            });

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $lowStockItems = $query->orderBy('physical_quantity', 'asc')->paginate(50);

        $stats = [
            'total_items' => $lowStockItems->total(),
            'critical_items' => CurrentInventory::whereHas('product', function($q) {
                $q->whereRaw('current_inventory.physical_quantity < (products.min_stock * 0.5)');
            })->count(),
            'out_of_stock' => CurrentInventory::where('physical_quantity', 0)->count(),
        ];

        $warehouses = Warehouse::where('status', 'active')->get();
        $categories = ProductCategory::all();

        return view('reports.low-stock', compact('lowStockItems', 'stats', 'warehouses', 'categories'));
    }

    /**
     * 💸 گزارش پرداخت‌ها
     */
    public function paymentReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $orders = Order::with(['customer'])
            ->whereBetween('ordered_at', [$dateFrom, $dateTo])
            ->orderBy('ordered_at', 'desc')
            ->paginate(50);

        $stats = [
            'total_orders' => $orders->total(),
            'total_revenue' => Order::whereBetween('ordered_at', [$dateFrom, $dateTo])->sum('final_price'),
            'total_paid' => Order::where('payment_status', 'paid')
                ->whereBetween('ordered_at', [$dateFrom, $dateTo])
                ->sum('final_price'),
            'total_pending' => Order::where('payment_status', 'pending')
                ->whereBetween('ordered_at', [$dateFrom, $dateTo])
                ->sum('final_price'),
        ];

        return view('reports.payments', compact('orders', 'stats', 'dateFrom', 'dateTo'));
    }

    /**
     * 📤 خروجی Excel
     */
    public function exportInventoryExcel(Request $request)
    {
        $query = CurrentInventory::with(['product.category', 'warehouse'])
            ->where('physical_quantity', '>', 0);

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
                    $item->physical_quantity,
                    $item->average_cost,
                    $item->total_value,
                    $item->product->min_stock,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportSalesPdf(Request $request)
    {
        return back()->with('info', 'قابلیت خروجی PDF نیاز به نصب پکیج DomPDF دارد.');
    }

    // متدهای کمکی
    private function calculateTotalInventoryValue()
    {
        return CurrentInventory::sum('total_value');
    }

    private function getLowStockCount()
    {
        return CurrentInventory::whereHas('product', function($q) {
            $q->whereRaw('current_inventory.physical_quantity <= products.min_stock');
        })->count();
    }

    private function getWeeklySalesData()
    {
        return Order::selectRaw('DATE(ordered_at) as date, SUM(final_price) as total')
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->whereBetween('ordered_at', [now()->subDays(7), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    private function getTopSellingProducts($limit = 10)
    {
        // ✅ اصلاح: محاسبه صحیح
        return OrderItem::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(unit_price * quantity) as total_revenue')
        )
            ->whereHas('order', function($q) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered']);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }
}
