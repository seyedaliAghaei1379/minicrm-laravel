<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\Product;
use App\Models\CurrentInventory;
use App\Models\ProductCategory;
use App\Models\WarehouseTransaction;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * نمایش لیست انبارها
     */
    public function index(Request $request)
    {
        $query = Warehouse::withCount('currentInventory');

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // فیلتر براساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $warehouses = $query->orderBy('name')->paginate(15);

        return view('warehouses.index', compact('warehouses'));
    }

    /**
     * نمایش فرم ایجاد انبار
     */
    public function create()
    {
        return view('warehouses.create');
    }

    /**
     * ذخیره انبار جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:warehouses,code',
            'address' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive',
        ]);

        $warehouse = Warehouse::create($validated);

        return redirect()->route('warehouses.show', $warehouse)
            ->with('success', 'انبار با موفقیت ایجاد شد.');
    }

    /**
     * نمایش جزئیات انبار
     */
    public function show(Warehouse $warehouse)
    {
        $warehouse->load(['currentInventory.product', 'manager']);

        // آمار انبار
        $stats = [
            'total_products' => $warehouse->currentInventory->count(),
            'total_units' => $warehouse->getTotalUnits(),
            'total_value' => $warehouse->getTotalInventoryValue(),
            'low_stock_count' => $warehouse->currentInventory->filter(function ($inv) {
                return $inv->physical_quantity <= ($inv->product->min_stock ?? 0);
            })->count(),
        ];

        return view('warehouses.show', compact('warehouse', 'stats'));
    }

    /**
     * نمایش فرم ویرایش
     */
    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    /**
     * به‌روزرسانی انبار
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:warehouses,code,' . $warehouse->id,
            'address' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive',
        ]);

        $warehouse->update($validated);

        return redirect()->route('warehouses.show', $warehouse)
            ->with('success', 'انبار با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف انبار
     */
    public function destroy(Warehouse $warehouse)
    {
        // بررسی وجود موجودی
        if ($warehouse->currentInventory()->where('physical_quantity', '>', 0)->exists()) {
            return back()->with('error', 'امکان حذف انبار با موجودی غیر صفر وجود ندارد.');
        }

        $warehouse->delete();

        return redirect()->route('warehouses.index')
            ->with('success', 'انبار با موفقیت حذف شد.');
    }

    /**
     * نمایش موجودی انبار
     */
    public function inventory(Warehouse $warehouse, Request $request)
    {
        $query = $warehouse->currentInventory()->with('product');

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // فیلتر محصولات با موجودی کم
        if ($request->boolean('low_stock')) {
            $query->whereHas('product', function ($q) {
                $q->whereColumn('current_inventory.physical_quantity', '<=', 'products.min_stock');
            });
        }

        // فیلتر براساس دسته‌بندی
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // فقط موجودی‌های موجود
        $inventories = $query->where('physical_quantity', '>', 0)
            ->orderBy('physical_quantity', 'asc')
            ->paginate(20);

        $categories = ProductCategory::active()->orderBy('name')->get();

        return view('warehouses.inventory', compact('warehouse', 'inventories', 'categories'));
    }

    /**
     * گزارش موجودی انبار
     */
    public function inventoryReport(Warehouse $warehouse)
    {
        $report = $this->inventoryService->getWarehouseInventoryReport($warehouse->id);

        return view('warehouses.inventory-report', compact('warehouse', 'report'));
    }

    /**
     * نمایش بچ‌های موجود در انبار (FIFO)
     */
    public function batches(Warehouse $warehouse, Request $request)
    {
        $query = $warehouse->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->with('product');

        // فیلتر براساس محصول
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // مرتب‌سازی براساس FIFO (قدیمی‌ترین اول)
        $batches = $query->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(20);

        $products = Product::active()->orderBy('name')->get();

        return view('warehouses.batches', compact('warehouse', 'batches', 'products'));
    }

    /**
     * نمایش بچ‌های منقضی یا نزدیک به انقضا
     */
    public function expiringBatches(Warehouse $warehouse, Request $request)
    {
        $days = $request->get('days', 30);
        $batches = $this->inventoryService->getExpiringBatches($warehouse->id, $days);

        return view('warehouses.expiring-batches', compact('warehouse', 'batches', 'days'));
    }

    /**
     * نمایش تاریخچه تراکنش‌های انبار
     */
    public function transactions(Warehouse $warehouse, Request $request)
    {
        $query = $warehouse->transactions()->with(['product', 'creator']);

        // فیلتر براساس نوع تراکنش
        if ($request->filled('type')) {
            $query->where('transaction_type', strtoupper($request->type));
        }

        // فیلتر براساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', strtoupper($request->status));
        }

        // فیلتر براساس تاریخ
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        // جستجو در محصول یا کاربر
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('product', function($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                })
                    ->orWhereHas('creator', function($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(30)
            ->appends($request->except('page'));

        // آمار (بدون در نظر گرفتن فیلتر type)
        $baseQuery = $warehouse->transactions();

        if ($request->filled('date_from')) {
            $baseQuery->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $baseQuery->whereDate('transaction_date', '<=', $request->date_to);
        }

        $receiveCount = (clone $baseQuery)->where('transaction_type', 'IN')->count();
        $issueCount = (clone $baseQuery)->where('transaction_type', 'OUT')->count();
        $transferCount = (clone $baseQuery)->where('transaction_type', 'TRANSFER')->count();
        $adjustmentCount = (clone $baseQuery)->where('transaction_type', 'ADJUSTMENT')->count();

        return view('warehouses.transactions', compact(
            'warehouse',
            'transactions',
            'receiveCount',
            'issueCount',
            'transferCount',
            'adjustmentCount'
        ));
    }


    /**
     * نمایش فرم دریافت کالا
     */
    public function receiveForm(Warehouse $warehouse)
    {
        $products = Product::active()
            ->where('is_trackable', true)
            ->with(['currentInventory' => function($query) use ($warehouse) {
                $query->where('warehouse_id', $warehouse->id);
            }, 'category']) // ✅ اضافه کردن category
            ->orderBy('name')
            ->get();

        // اضافه کردن suppliers به ویو
        $suppliers = \App\Models\Supplier::active()->get();

        // آمار سریع (استفاده از transaction_type)
        $todayReceives = $warehouse->transactions()
            ->where('transaction_type', 'IN')
            ->whereDate('transaction_date', today())
            ->count();

        $monthReceives = $warehouse->transactions()
            ->where('transaction_type', 'IN')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->count();

        $activeBatches = $warehouse->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->count();

        $recentReceives = $warehouse->inventoryBatches()
            ->with('product')
            ->latest()
            ->take(5)
            ->get();

        return view('warehouses.receive', compact(
            'warehouse',
            'products',
            'suppliers', // ✅ اضافه شد
            'todayReceives',
            'monthReceives',
            'activeBatches',
            'recentReceives'
        ));
    }

    /**
     * ثبت دریافت کالا (FIFO - ایجاد بچ جدید)
     */
    public function receive(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'required|numeric|min:0',
            'batch_number' => 'nullable|string|max:100',
            'received_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:received_date',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_order_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            $validated['warehouse_id'] = $warehouse->id;
            $batch = $this->inventoryService->receive($validated);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "دریافت {$validated['quantity']} واحد کالا با موفقیت ثبت شد.",
                    'batch_id' => $batch->id
                ]);
            }

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', "دریافت {$validated['quantity']} واحد کالا با موفقیت ثبت شد.");

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'خطا در ثبت دریافت کالا: ' . $e->getMessage()
                ], 500);
            }

            return back()->withInput()
                ->with('error', 'خطا در ثبت دریافت کالا: ' . $e->getMessage());
        }
    }

    /**
     * نمایش فرم صدور کالا
     */
    public function issueForm(Warehouse $warehouse)
    {
        // محصولاتی که موجودی دارند
        $availableProducts = CurrentInventory::where('warehouse_id', $warehouse->id)
            ->where('physical_quantity', '>', 0)
            ->with('product')
            ->get()
            ->pluck('product');
        return view('warehouses.issue', compact('warehouse', 'availableProducts'));
    }

    /**
     * ثبت صدور کالا (FIFO)
     */
    public function issue(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'customer_id' => 'nullable|exists:customers,id',
            'order_id' => 'nullable|exists:orders,id',
            'reference_type' => 'nullable|in:SALE,PRODUCTION,RETURN',
            'reference_id' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        try {
            $validated['warehouse_id'] = $warehouse->id;
            $transaction = $this->inventoryService->issue($validated);

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', "صدور {$validated['quantity']} واحد کالا با موفقیت ثبت شد.");

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'خطا در ثبت صدور کالا: ' . $e->getMessage());
        }
    }

    /**
     * نمایش فرم انتقال کالا
     */
    public function transferForm(Warehouse $warehouse)
    {
        // محصولاتی که در این انبار موجودی دارند
        $availableProducts = CurrentInventory::where('warehouse_id', $warehouse->id)
            ->where('physical_quantity', '>', 0)
            ->with('product')
            ->get()
            ->pluck('product');

        // سایر انبارهای فعال
        $otherWarehouses = Warehouse::where('id', '!=', $warehouse->id)
            ->active()
            ->orderBy('name')
            ->get();

        return view('warehouses.transfer', compact('warehouse', 'availableProducts', 'otherWarehouses'));
    }

    /**
     * ثبت انتقال کالا (FIFO)
     */
    public function transfer(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        try {
            // ✅ اضافه کردن from_warehouse_id
            $validated['from_warehouse_id'] = $warehouse->id;

            // ✅ فراخوانی با آرایه (تغییر نمی‌کند)
            $transaction = $this->inventoryService->transfer($validated);

            $toWarehouse = Warehouse::find($validated['to_warehouse_id']);

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', "انتقال {$validated['quantity']} واحد کالا به انبار {$toWarehouse->name} با موفقیت ثبت شد.");

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'خطا در ثبت انتقال کالا: ' . $e->getMessage());
        }
    }


    /**
     * نمایش فرم تعدیل موجودی
     */
    public function adjustForm(Warehouse $warehouse, Request $request)
    {
        $productId = $request->get('product_id');

        // تمام محصولات موجود در این انبار
        $inventories = CurrentInventory::where('warehouse_id', $warehouse->id)
            ->with('product')
            ->get();

        $selectedInventory = null;
        if ($productId) {
            $selectedInventory = $inventories->where('product_id', $productId)->first();
        }

        return view('warehouses.adjust', compact('warehouse', 'inventories', 'selectedInventory'));
    }

    /**
     * ثبت تعدیل موجودی
     */
    public function adjust(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_quantity' => 'required|numeric|min:0',
            'notes' => 'required|string|max:500',
        ]);

        try {
            $validated['warehouse_id'] = $warehouse->id;
            $transaction = $this->inventoryService->adjust($validated);

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', 'تعدیل موجودی با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'خطا در ثبت تعدیل موجودی: ' . $e->getMessage());
        }
    }

    /**
     * فعال/غیرفعال کردن انبار
     */
    public function toggleStatus(Warehouse $warehouse)
    {
        if ($warehouse->is_active) {
            $warehouse->deactivate();
            $message = 'انبار غیرفعال شد.';
        } else {
            $warehouse->activate();
            $message = 'انبار فعال شد.';
        }

        return back()->with('success', $message);
    }

    /**
     * آمار و گزارش کلی انبار
     */
    public function statistics(Warehouse $warehouse)
    {
        $stats = [
            'total_products' => $warehouse->getTotalItems(),
            'total_units' => $warehouse->getTotalUnits(),
            'total_value' => $warehouse->getTotalInventoryValue(),
            'total_batches' => $warehouse->inventoryBatches()->where('remaining_quantity', '>', 0)->count(),
            'low_stock_items' => $warehouse->currentInventory()
                ->whereHas('product', function ($q) {
                    $q->whereColumn('current_inventory.physical_quantity', '<=', 'products.min_stock');
                })->count(),
        ];

        // آخرین تراکنش‌ها
        $recentTransactions = $warehouse->transactions()
            ->with('product')
            ->orderBy('transaction_date', 'desc')
            ->limit(10)
            ->get();

        return view('warehouses.statistics', compact('warehouse', 'stats', 'recentTransactions'));
    }

    /**
     * دریافت داده‌های آماری برای نمودارها
     */
    public function statisticsData(Warehouse $warehouse, Request $request)
    {
        $range = $request->get('range', '30days');
        $dateRange = $this->calculateDateRange($range);

        $data = [
            'chart_data' => $this->getTransactionTrends($warehouse->id, $dateRange),
            'category_distribution' => $this->getCategoryDistribution($warehouse->id),
            'transaction_stats' => $this->getTransactionStatistics($warehouse->id, $dateRange),
            'top_products' => $this->getTopProducts($warehouse->id),
        ];

        return response()->json($data);
    }

    /**
     * محاسبه بازه تاریخی
     */
    private function calculateDateRange($range)
    {
        $now = now();

        return match($range) {
            '7days' => ['start' => $now->copy()->subDays(7), 'end' => $now],
            '30days' => ['start' => $now->copy()->subDays(30), 'end' => $now],
            '90days' => ['start' => $now->copy()->subDays(90), 'end' => $now],
            '6months' => ['start' => $now->copy()->subMonths(6), 'end' => $now],
            '1year' => ['start' => $now->copy()->subYear(), 'end' => $now],
            default => ['start' => $now->copy()->subDays(30), 'end' => $now],
        };
    }

    /**
     * دریافت روند تراکنش‌ها
     */
    private function getTransactionTrends($warehouseId, $dateRange)
    {
        $warehouse = Warehouse::find($warehouseId);

        $inTransactions = $warehouse->transactions()
            ->where('transaction_type', 'IN')
            ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
            ->selectRaw('DATE(transaction_date) as date, SUM(quantity) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $outTransactions = $warehouse->transactions()
            ->where('transaction_type', 'OUT')
            ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
            ->selectRaw('DATE(transaction_date) as date, SUM(quantity) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        return [
            'labels' => $inTransactions->keys()->merge($outTransactions->keys())->unique()->sort()->values(),
            'receive' => $inTransactions->values(),
            'issue' => $outTransactions->values(),
        ];
    }

    /**
     * دریافت توزیع دسته‌بندی‌ها
     */
    private function getCategoryDistribution($warehouseId)
    {
        $distribution = CurrentInventory::where('warehouse_id', $warehouseId)
            ->join('products', 'current_inventory.product_id', '=', 'products.id')
            ->join('product_categories', 'products.category_id', '=', 'product_categories.id')
            ->selectRaw('product_categories.name, SUM(current_inventory.physical_quantity) as total')
            ->groupBy('product_categories.id', 'product_categories.name')
            ->get();

        return [
            'labels' => $distribution->pluck('name'),
            'data' => $distribution->pluck('total'),
        ];
    }

    /**
     * دریافت آمار تراکنش‌ها
     */
    private function getTransactionStatistics($warehouseId, $dateRange)
    {
        $warehouse = Warehouse::find($warehouseId);

        return [
            'receive_count' => $warehouse->transactions()
                ->where('transaction_type', 'IN')
                ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
                ->count(),
            'receive_quantity' => $warehouse->transactions()
                ->where('transaction_type', 'IN')
                ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
                ->sum('quantity'),
            'issue_count' => $warehouse->transactions()
                ->where('transaction_type', 'OUT')
                ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
                ->count(),
            'issue_quantity' => $warehouse->transactions()
                ->where('transaction_type', 'OUT')
                ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
                ->sum('quantity'),
            'transfer_count' => $warehouse->transactions()
                ->where('transaction_type', 'TRANSFER')
                ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
                ->count(),
            'transfer_quantity' => $warehouse->transactions()
                ->where('transaction_type', 'TRANSFER')
                ->whereBetween('transaction_date', [$dateRange['start'], $dateRange['end']])
                ->sum('quantity'),
        ];
    }

    /**
     * دریافت پربارترین محصولات
     */
    private function getTopProducts($warehouseId)
    {
        return CurrentInventory::where('warehouse_id', $warehouseId)
            ->where('physical_quantity', '>', 0)
            ->with('product')
            ->orderBy('physical_quantity', 'desc')
            ->limit(5)
            ->get();
    }


    /**
     * داشبورد عملیات انبار
     */
    public function dashboard()
    {
        // آمار کلی تمام انبارها
        $totalWarehouses = Warehouse::active()->count();
        $totalProducts = CurrentInventory::sum('physical_quantity');
        $totalValue = CurrentInventory::with('product')
            ->get()
            ->sum(function($item) {
                return $item->physical_quantity * ($item->product->cost_price ?? 0);
            });

        // سفارشات در مراحل مختلف انبار
        $pendingOrders = \App\Models\Order::where('warehouse_status', 'pending')->count();
        $preparingOrders = \App\Models\Order::where('warehouse_status', 'preparing')->count();
        $readyOrders = \App\Models\Order::where('warehouse_status', 'ready_to_ship')->count();
        $shippedOrders = \App\Models\Order::where('warehouse_status', 'shipped')
            ->whereDate('shipped_at', '>=', now()->subDays(7))
            ->count();

        // آخرین تراکنش‌های امروز
        $todayTransactions = WarehouseTransaction::whereDate('transaction_date', today())
            ->with(['product', 'warehouse', 'creator'])
            ->latest()
            ->take(10)
            ->get();

        // محصولات با موجودی کم
        $lowStockProducts = CurrentInventory::with(['product', 'warehouse'])
            ->whereHas('product', function($q) {
                $q->whereColumn('current_inventory.physical_quantity', '<=', 'products.min_stock');
            })
            ->where('physical_quantity', '>', 0)
            ->orderBy('physical_quantity', 'asc')
            ->take(10)
            ->get();

        // بچ‌های نزدیک به انقضا (30 روز آینده)
        $expiringBatches = \App\Models\InventoryBatch::where('remaining_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->with(['product', 'warehouse'])
            ->orderBy('expiry_date', 'asc')
            ->take(10)
            ->get();

        // نمودار دریافت/صدور هفته جاری
        $weeklyChart = $this->getWeeklyTransactionChart();

        // سفارشات محول شده به من
        $myAssignedOrders = \App\Models\Order::where('assigned_to', auth()->id())
            ->whereNotIn('warehouse_status', ['delivered', 'cancelled'])
            ->with('customer')
            ->latest('ordered_at')
            ->take(5)
            ->get();

        return view('warehouse.dashboard', compact(
            'totalWarehouses',
            'totalProducts',
            'totalValue',
            'pendingOrders',
            'preparingOrders',
            'readyOrders',
            'shippedOrders',
            'todayTransactions',
            'lowStockProducts',
            'expiringBatches',
            'weeklyChart',
            'myAssignedOrders'
        ));
    }

    /**
     * دریافت داده نمودار تراکنش‌های هفته جاری
     */
    private function getWeeklyTransactionChart()
    {
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $receives = WarehouseTransaction::where('transaction_type', 'IN')
            ->whereBetween('transaction_date', [$startOfWeek, $endOfWeek])
            ->selectRaw('DATE(transaction_date) as date, SUM(quantity) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $issues = WarehouseTransaction::where('transaction_type', 'OUT')
            ->whereBetween('transaction_date', [$startOfWeek, $endOfWeek])
            ->selectRaw('DATE(transaction_date) as date, SUM(quantity) as total')
                ->groupBy('date')
            ->pluck('total', 'date');

        // ایجاد آرایه برای تمام روزهای هفته
        $dates = collect();
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
            $dates->put($date, [
                'label' => \Morilog\Jalali\Jalalian::fromCarbon($startOfWeek->copy()->addDays($i))->format('l'),
                'receive' => $receives->get($date, 0),
                'issue' => $issues->get($date, 0),
            ]);
        }

        return $dates;
    }


}
