<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\InventoryBatch;
use App\Models\WarehouseTransaction;
use App\Models\Expense;
use App\Models\ProformaInvoice;
use App\Models\CurrentInventory;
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
                ->whereIn('status', ['processing', 'shipped', 'delivered'])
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
                $query->whereRaw('physical_quantity <= min_stock')
                    ->where('physical_quantity', '>', 0);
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
                ->whereIn('status', ['processing', 'shipped', 'delivered'])
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $data['salesChartData'] = $salesData->pluck('total')->map(function($amount) {
                return (float) $amount;
            })->toArray();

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
                // استفاده از آرایه ساده برای ترجمه
                $statusLabels = [
                    'pending' => 'در انتظار',
                    'processing' => 'در حال پردازش',
                    'shipped' => 'ارسال شده',
                    'delivered' => 'تحویل داده شده',
                    'cancelled' => 'لغو شده'
                ];
                return $statusLabels[$status] ?? $status;
            })->toArray();
        }

        // ==========================================
        // 📋 آخرین سفارشات
        // ==========================================
        if ($user->hasPermission('view orders')) {
            $data['recentOrders'] = Order::with('customer')
                ->latest()
                ->take(5)
                ->get()
                ->map(function($order) {
                    $customerName = $order->customer ? $order->customer->name : 'مشتری ناشناس';
                    return (object)[
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'customer_name' => $customerName,
                        'final_price' => $order->final_price,
                        'status' => $order->status,
                        'created_at' => $order->created_at,
                    ];
                });
        }

        // ==========================================
        // ⚠️ محصولات کم موجود
        // ==========================================
        if ($user->hasPermission('view inventories')) {
            $data['lowStockItems'] = Product::with(['currentInventory'])
                ->whereHas('currentInventory', function($query) {
                    $query->whereRaw('physical_quantity <= min_stock')
                        ->where('physical_quantity', '>', 0);
                })
                ->take(5)
                ->get()
                ->map(function($product) {
                    $currentInventory = $product->currentInventory->first();
                    return (object)[
                        'product' => $product,
                        'physical_quantity' => $currentInventory ? $currentInventory->physical_quantity : 0,
                        'min_stock_alert' => $product->min_stock,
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
                    $customerName = $order->customer ? $order->customer->name : 'مشتری ناشناس';
                    $description = 'سفارش شماره ' . $order->order_number . ' از ' . $customerName;

                    return [
                        'type' => 'order',
                        'title' => 'سفارش جدید',
                        'description' => $description,
                        'time' => $order->created_at,
                        'color' => 'blue',
                        'icon' => 'shopping-cart'
                    ];
                });
            $recentActivities = $recentActivities->merge($orderActivities);
        }

        // فعالیت‌های موجودی
        if ($user->hasPermission('view inventories')) {
            $inventoryActivities = WarehouseTransaction::with(['product', 'warehouse'])
                ->where('status', 'APPROVED')
                ->latest()
                ->take(3)
                ->get()
                ->map(function($transaction) {
                    $typeText = $transaction->transaction_type == 'IN' ? 'ورود' : 'خروج';
                    $description = $typeText . ' ' . $transaction->quantity . ' عدد ' . $transaction->product->name;

                    return [
                        'type' => 'inventory',
                        'title' => 'تراکنش انبار',
                        'description' => $description,
                        'time' => $transaction->created_at,
                        'color' => 'green',
                        'icon' => 'package'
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
                    $amountFormatted = number_format($expense->amount);
                    $description = $expense->title . ' - ' . $amountFormatted . ' تومان';

                    return [
                        'type' => 'expense',
                        'title' => 'هزینه جدید',
                        'description' => $description,
                        'time' => $expense->created_at,
                        'color' => 'orange',
                        'icon' => 'dollar-sign'
                    ];
                });
            $recentActivities = $recentActivities->merge($expenseActivities);
        }

        $data['recentActivities'] = $recentActivities->sortByDesc('time')->take(5)->values();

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
            $todaySales = Order::whereDate('created_at', today())
                ->whereIn('status', ['processing', 'shipped', 'delivered'])
                ->sum('final_price');

            $data['todaySales'] = number_format($todaySales);
            $data['todayOrders'] = Order::whereDate('created_at', today())->count();
            $data['totalCustomers'] = Customer::where('status', 'active')->count();

            $data['lowStockProducts'] = Product::whereHas('currentInventory', function($query) {
                $query->whereRaw('physical_quantity <= min_stock')
                    ->where('physical_quantity', '>', 0);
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
                $query->whereRaw('physical_quantity <= min_stock')
                    ->where('physical_quantity', '>', 0);
            })->count();

            if ($lowStockCount > 0) {
                $message = $lowStockCount . ' محصول موجودی کمی دارد';
                $notifications->push([
                    'id' => 'low_stock',
                    'type' => 'warning',
                    'title' => 'موجودی کم',
                    'message' => $message,
                    'url' => route('inventories.index'),
                    'time' => now()->format('Y-m-d H:i:s'),
                    'icon' => 'package'
                ]);
            }
        }

        // اعلان‌های سفارشات در انتظار
        if ($user->hasPermission('view orders')) {
            $pendingOrders = Order::where('status', 'pending')->count();
            if ($pendingOrders > 0) {
                $message = $pendingOrders . ' سفارش در انتظار پردازش';
                $notifications->push([
                    'id' => 'pending_orders',
                    'type' => 'info',
                    'title' => 'سفارشات در انتظار',
                    'message' => $message,
                    'url' => route('orders.index', ['status' => 'pending']),
                    'time' => now()->format('Y-m-d H:i:s'),
                    'icon' => 'shopping-cart'
                ]);
            }
        }

        // اعلان‌های پیش‌فاکتورهای ارسال شده
        if ($user->hasPermission('view proformas')) {
            $sentProformas = ProformaInvoice::where('status', 'sent')->count();
            if ($sentProformas > 0) {
                $message = $sentProformas . ' پیش‌فاکتور در انتظار پاسخ';
                $notifications->push([
                    'id' => 'sent_proformas',
                    'type' => 'info',
                    'title' => 'پیش‌فاکتورهای ارسال شده',
                    'message' => $message,
                    'url' => route('proforma-invoices.index', ['status' => 'sent']),
                    'time' => now()->format('Y-m-d H:i:s'),
                    'icon' => 'file-text'
                ]);
            }
        }

        // اعلان‌های تراکنش‌های در انتظار تایید
        if ($user->hasPermission('approve transactions')) {
            $pendingTransactions = WarehouseTransaction::where('status', 'PENDING')->count();
            if ($pendingTransactions > 0) {
                $message = $pendingTransactions . ' تراکنش نیاز به تایید دارد';
                $notifications->push([
                    'id' => 'pending_transactions',
                    'type' => 'warning',
                    'title' => 'تراکنش‌های در انتظار',
                    'message' => $message,
                    'url' => route('warehouse-transactions.index', ['status' => 'PENDING']),
                    'time' => now()->format('Y-m-d H:i:s'),
                    'icon' => 'check-circle'
                ]);
            }
        }

        return response()->json($notifications->values());
    }

    /**
     * علامت‌گذاری اعلان به عنوان خوانده شده
     */
    public function markAsRead($id)
    {
        return response()->json([
            'success' => true,
            'message' => 'اعلان با موفقیت علامت گذاری شد'
        ]);
    }

    /**
     * علامت‌گذاری همه اعلان‌ها به عنوان خوانده شده
     */
    public function markAllAsRead()
    {
        return response()->json([
            'success' => true,
            'message' => 'همه اعلان‌ها با موفقیت علامت گذاری شدند'
        ]);
    }

    /**
     * دریافت آمار خلاصه برای ویجت‌ها
     */
    public function getSummaryStats()
    {
        $user = auth()->user();
        $stats = [];

        if ($user->hasPermission('view dashboard')) {
            // فروش ماه جاری
            $currentMonthSales = Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->whereIn('status', ['processing', 'shipped', 'delivered'])
                ->sum('final_price');

            // سفارشات ماه جاری
            $currentMonthOrders = Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();

            // مشتریان جدید ماه جاری
            $newCustomersThisMonth = Customer::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();

            $stats = [
                'currentMonthSales' => number_format($currentMonthSales),
                'currentMonthOrders' => $currentMonthOrders,
                'newCustomersThisMonth' => $newCustomersThisMonth,
                'currency' => 'تومان'
            ];
        }

        return response()->json($stats);
    }


    public function test(){
        return view('test.index');

    }
}
