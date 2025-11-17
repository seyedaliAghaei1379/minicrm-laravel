<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\CurrentInventory;
use App\Models\Product;
use App\Models\WarehouseTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // ========== آمار اصلی ==========

        // فروش امروز (از سفارشات پرداخت شده)
        $todaySales = Order::whereDate('ordered_at', $today)
            ->where('payment_status', 'paid')
            ->sum('final_price');

        // سفارشات امروز
        $todayOrders = Order::whereDate('ordered_at', $today)->count();

        // سود خالص امروز
        $todayProfit = Order::whereDate('ordered_at', $today)
            ->where('payment_status', 'paid')
            ->sum('gross_profit');

        // تعداد کل مشتریان فعال
        $totalCustomers = Customer::where('is_active', true)->count();

        // محصولات کم موجود (موجودی کمتر از حداقل هشدار)
        $lowStockProducts = Product::whereHas('currentInventory', function ($query) {
            $query->whereRaw('physical_quantity <= products.min_stock_alert');
        })->count();

        // سفارشات پرداخت نشده
        $unpaidOrders = Order::where('payment_status', 'unpaid')->count();

        // ========== آخرین سفارشات (5 تا) ==========
        $recentOrders = Order::with(['customer', 'warehouse'])
            ->latest('ordered_at')
            ->take(5)
            ->get();

        // ========== محصولات کم موجود (5 تا) ==========
        $lowStockItems = CurrentInventory::with('product')
            ->join('products', 'current_inventory.product_id', '=', 'products.id')
            ->whereRaw('current_inventory.physical_quantity <= products.min_stock_alert')
            ->orderBy('current_inventory.physical_quantity', 'asc')
            ->select('current_inventory.*')
            ->take(5)
            ->get();

        // ========== نمودار فروش (7 روز اخیر) ==========
        $salesChartData = [];
        $salesChartLabels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $sales = Order::whereDate('ordered_at', $date)
                ->where('payment_status', 'paid')
                ->sum('final_price');

            $salesChartData[] = (float) $sales;
            $salesChartLabels[] = $date->locale('fa')->isoFormat('dddd');
        }

        // ========== نمودار وضعیت سفارشات ==========
        $ordersStatusData = [
            Order::where('status', 'pending')->count(),
            Order::where('status', 'confirmed')->count(),
            Order::where('status', 'processing')->count(),
            Order::where('status', 'shipped')->count(),
            Order::where('status', 'delivered')->count(),
            Order::where('status', 'cancelled')->count(),
        ];

        $ordersStatusLabels = [
            'در انتظار',
            'تایید شده',
            'در حال پردازش',
            'ارسال شده',
            'تحویل شده',
            'لغو شده'
        ];

        // ========== آمار تراکنش‌های انبار امروز ==========
        $todayTransactions = WarehouseTransaction::whereDate('transaction_date', $today)->count();

        // ========== محصولات پرفروش (5 تا) ==========
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereDate('orders.ordered_at', '>=', $today->copy()->subDays(30))
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.total_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'todaySales',
            'todayOrders',
            'todayProfit',
            'totalCustomers',
            'lowStockProducts',
            'unpaidOrders',
            'recentOrders',
            'lowStockItems',
            'salesChartData',
            'salesChartLabels',
            'ordersStatusData',
            'ordersStatusLabels',
            'todayTransactions',
            'topProducts'
        ));
    }
}
