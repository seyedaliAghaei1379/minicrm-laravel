<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // آمار امروز
        $today = Carbon::today();
        
        // فروش امروز
        $todaySales = Order::whereDate('created_at', $today)
            ->where('payment_status', 'paid')
            ->sum('final_price');
        
        // سفارشات امروز
        $todayOrders = Order::whereDate('created_at', $today)->count();
        
        // تعداد کل مشتریان
        $totalCustomers = Customer::count();
        
        // محصولات کم موجود
        $lowStockProducts = Inventory::whereRaw('quantity <= min_stock')->count();
        
        // آخرین سفارشات (5 تا)
        $recentOrders = Order::with('customer')
            ->latest()
            ->take(5)
            ->get();
        
        // محصولات کم موجود (5 تا)
        $lowStockItems = Inventory::with('product')
            ->whereRaw('quantity <= min_stock')
            ->orderBy('quantity', 'asc')
            ->take(5)
            ->get();
        
        // داده‌های نمودار فروش (7 روز اخیر)
        $salesChartData = [];
        $salesChartLabels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $sales = Order::whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('final_price');
            
            $salesChartData[] = $sales;
            $salesChartLabels[] = $date->locale('fa')->isoFormat('dddd');
        }
        
        // داده‌های نمودار وضعیت سفارشات
        $ordersStatusData = [
            Order::where('status', 'pending')->count(),
            Order::where('status', 'processing')->count(),
            Order::where('status', 'shipped')->count(),
            Order::where('status', 'delivered')->count(),
            Order::where('status', 'cancelled')->count(),
        ];
        
        return view('dashboard', compact(
            'todaySales',
            'todayOrders',
            'totalCustomers',
            'lowStockProducts',
            'recentOrders',
            'lowStockItems',
            'salesChartData',
            'salesChartLabels',
            'ordersStatusData'
        ));
    }
}
