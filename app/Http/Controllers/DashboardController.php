<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\InventoryBatch;
use App\Models\WarehouseTransaction;
use App\Models\Expense;
use App\Models\ProformaInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // داده‌های پایه برای داشبورد
        $data = [
            'todaySales' => 0,
            'todayOrders' => 0,
            'totalCustomers' => 0,
            'lowStockProducts' => 0,
            'salesChartData' => [],
            'salesChartLabels' => [],
            'ordersStatusData' => [],
            'ordersStatusLabels' => [],
            'recentOrders' => collect(),
            'lowStockItems' => collect(),
        ];

        // ==========================================
        // 🔐 بررسی دسترسی‌ها و محاسبه آمار
        // ==========================================

        // فروش امروز - فقط برای کاربران با دسترسی مالی
        if ($user->hasPermission('view dashboard') || $user->hasPermission('view reports')) {
            $data['todaySales'] = Order::whereDate('created_at', today())
                ->whereIn('status', ['confirmed', 'processing', 'completed', 'delivered'])
                ->sum('final_price');

            $data['todayOrders'] = Order::whereDate('created_at', today())->count();
        }

        // مشتریان - فقط برای کاربران با دسترسی CRM
        if ($user->hasPermission('view customers')) {
            $data['totalCustomers'] = Customer::where('status', 'active')->count();
        }

        // موجودی کم - فقط برای کاربران با دسترسی انبار
        if ($user->hasPermission('view inventories')) {
            $data['lowStockProducts'] = Product::whereHas('currentInventory', function($query) {
                $query->whereRaw('physical_quantity <= min_stock');
            })->count();
        }

        // ==========================================
        // 📊 نمودار فروش 7 روز اخیر
        // ==========================================
        if ($user->hasPermission('view dashboard') || $user->hasPermission('view reports')) {
            $salesData = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(final_price) as total')
            )
                ->where('created_at', '>=', now()->subDays(7))
                ->whereIn('status', ['confirmed', 'processing', 'completed', 'delivered'])
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $data['salesChartData'] = $salesData->pluck('total')->toArray();
            $data['salesChartLabels'] = $salesData->pluck('date')->map(function($date) {
                return verta($date)->format('m/d');
            })->toArray();
        }

        // ==========================================
        // 📈 نمودار وضعیت سفارشات
        // ==========================================
        if ($user->hasPermission('view orders')) {
            $ordersStatus = Order::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            $data['ordersStatusData'] = $ordersStatus->pluck('count')->toArray();
            $data['ordersStatusLabels'] = $ordersStatus->pluck('status')->map(function($status) {
                return __("orders.status.{$status}");
            })->toArray();
        }

        // ==========================================
        // 📋 آخرین سفارشات
        // ==========================================
        if ($user->hasPermission('view orders')) {
            $data['recentOrders'] = Order::with('customer')
                ->latest()
                ->take(5)
                ->get();
        }

        // ==========================================
        // ⚠️ محصولات کم موجود
        // ==========================================
        if ($user->hasPermission('view inventories')) {
            $data['lowStockItems'] = Product::with(['currentInventory'])
                ->whereHas('currentInventory', function($query) {
                    $query->whereRaw('physical_quantity <= min_stock');
                })
                ->take(5)
                ->get()
                ->map(function($product) {
                    return (object)[
                        'product' => $product,
                        'physical_quantity' => $product->currentInventory->quantity ?? 0,
                        'min_stock_alert' => $product->min_stock
                    ];
                });
        }

        // ==========================================
        // 🔄 فعالیت‌های اخیر (بر اساس دسترسی کاربر)
        // ==========================================
        $recentActivities = collect();

        // فعالیت‌های سفارشات
        if ($user->hasPermission('view orders')) {
            $orderActivities = Order::with('customer')
                ->latest()
                ->take(3)
                ->get()
                ->map(function($order) {
                    return [
                        'type' => 'order',
                        'title' => 'سفارش جدید',
                        'description' => "سفارش شماره {$order->order_number} از {$order->customer->name}",
                        'time' => $order->created_at,
                        'color' => 'blue'
                    ];
                });
            $recentActivities = $recentActivities->merge($orderActivities);
        }

        // فعالیت‌های موجودی
        if ($user->hasPermission('view inventories')) {
            $inventoryActivities = WarehouseTransaction::with(['product', 'warehouse'])
                ->latest()
                ->take(3)
                ->get()
                ->map(function($transaction) {
                    $typeText = $transaction->type == 'in' ? 'ورود' : 'خروج';
                    return [
                        'type' => 'inventories',
                        'title' => 'تراکنش انبار',
                        'description' => "{$typeText} {$transaction->quantity} عدد {$transaction->product->name}",
                        'time' => $transaction->created_at,
                        'color' => 'green'
                    ];
                });
            $recentActivities = $recentActivities->merge($inventoryActivities);
        }

        // فعالیت‌های مالی
        if ($user->hasPermission('view expenses')) {
            $expenseActivities = Expense::latest()
                ->take(3)
                ->get()
                ->map(function($expense) {
                    return [
                        'type' => 'expense',
                        'title' => 'هزینه جدید',
                        'description' => "{$expense->title} - " . number_format($expense->amount) . " تومان",
                        'time' => $expense->created_at,
                        'color' => 'orange'
                    ];
                });
            $recentActivities = $recentActivities->merge($expenseActivities);
        }

        $data['recentActivities'] = $recentActivities->sortByDesc('time')->take(5);

        return view('dashboard', $data);
    }

    /**
     * دریافت داده‌های real-time برای آپدیت داشبورد
     */
    public function getDashboardData()
    {
        $user = auth()->user();
        $data = [];

        if ($user->hasPermission('view dashboard')) {
            // آمار real-time
            $data['todaySales'] = number_format(Order::whereDate('created_at', today())
                ->whereIn('status', ['confirmed', 'processing', 'completed', 'delivered'])
                ->sum('final_price'));

            $data['todayOrders'] = Order::whereDate('created_at', today())->count();

            $data['totalCustomers'] = Customer::where('status', 'active')->count();

            $data['lowStockProducts'] = Product::whereHas('currentInventory', function($query) {
                $query->whereRaw('physical_quantity <= min_stock');
            })->count();
        }

        return response()->json($data);
    }

    /**
     * اعلان‌های کاربر
     */
    public function notifications()
    {
        $user = auth()->user();
        $notifications = collect();

        // اعلان‌های موجودی کم
        if ($user->hasPermission('view inventories')) {
            $lowStockCount = Product::whereHas('currentInventory', function($query) {
                $query->whereRaw('physical_quantity <= min_stock');
            })->count();

            if ($lowStockCount > 0) {
                $notifications->push([
                    'type' => 'warning',
                    'title' => 'موجودی کم',
                    'message' => "{$lowStockCount} محصول موجودی کمی دارد",
                    'url' => route('inventories.index'),
                    'time' => now()
                ]);
            }
        }

        // اعلان‌های سفارشات در انتظار
        if ($user->hasPermission('view orders')) {
            $pendingOrders = Order::where('status', 'pending')->count();
            if ($pendingOrders > 0) {
                $notifications->push([
                    'type' => 'info',
                    'title' => 'سفارشات در انتظار',
                    'message' => "{$pendingOrders} سفارش در انتظار پردازش",
                    'url' => route('orders.index', ['status' => 'pending']),
                    'time' => now()
                ]);
            }
        }

        // اعلان‌های پیش‌فاکتورهای ارسال شده
        if ($user->hasPermission('view proformas')) {
            $sentProformas = ProformaInvoice::where('status', 'sent')->count();
            if ($sentProformas > 0) {
                $notifications->push([
                    'type' => 'info',
                    'title' => 'پیش‌فاکتورهای ارسال شده',
                    'message' => "{$sentProformas} پیش‌فاکتور در انتظار پاسخ",
                    'url' => route('proforma-invoices.index', ['status' => 'sent']),
                    'time' => now()
                ]);
            }
        }

        return response()->json($notifications);
    }

    /**
     * علامت‌گذاری اعلان به عنوان خوانده شده
     */
    public function markAsRead($id)
    {
        // در اینجا می‌توانید منطق علامت‌گذاری اعلان را پیاده‌سازی کنید
        return response()->json(['success' => true]);
    }

    /**
     * علامت‌گذاری همه اعلان‌ها به عنوان خوانده شده
     */
    public function markAllAsRead()
    {
        // در اینجا می‌توانید منطق علامت‌گذاری همه اعلان‌ها را پیاده‌سازی کنید
        return response()->json(['success' => true]);
    }
}
