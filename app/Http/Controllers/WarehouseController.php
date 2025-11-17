<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\Product;
use App\Models\CurrentInventory;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
//        $this->middleware('auth');
    }

    /**
     * نمایش لیست انبارها
     */
    public function index(Request $request)
    {
        $query = Warehouse::withCount('currentInventories');

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // فیلتر براساس نوع
        if ($request->filled('type')) {
            $query->where('type', $request->type);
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
            'type' => 'required|in:main,branch,storage,virtual',
            'location' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'capacity' => 'nullable|numeric|min:0',
            'manager_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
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
        $warehouse->load('currentInventories.product.unit');

        // آمار انبار
        $stats = [
            'total_products' => $warehouse->currentInventories->count(),
            'total_quantity' => $warehouse->currentInventories->sum('quantity'),
            'total_value' => $warehouse->currentInventories->sum(function ($inv) {
                return $inv->quantity * $inv->average_cost;
            }),
            'low_stock_count' => $warehouse->currentInventories->filter(function ($inv) {
                return $inv->quantity <= $inv->product->min_stock;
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
            'type' => 'required|in:main,branch,storage,virtual',
            'location' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'capacity' => 'nullable|numeric|min:0',
            'manager_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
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
        if ($warehouse->currentInventories()->where('quantity', '>', 0)->exists()) {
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
        $query = $warehouse->currentInventories()->with('product.unit');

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
                $q->whereColumn('current_inventory.quantity', '<=', 'products.min_stock');
            });
        }

        // فیلتر براساس دسته‌بندی
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $inventories = $query->orderBy('quantity', 'asc')->paginate(20);

        return view('warehouses.inventory', compact('warehouse', 'inventories'));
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
     * نمایش بچ‌های موجود در انبار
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

        // مرتب‌سازی براساس تاریخ دریافت (FIFO)
        $batches = $query->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(20);

        return view('warehouses.batches', compact('warehouse', 'batches'));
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
        $query = $warehouse->transactions()->with(['product', 'user']);

        // فیلتر براساس نوع تراکنش
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // فیلتر براساس تاریخ
        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(30);

        return view('warehouses.transactions', compact('warehouse', 'transactions'));
    }

    /**
     * نمایش فرم دریافت کالا
     */
    public function receiveForm(Warehouse $warehouse)
    {
        $products = Product::where('status', 'active')
            ->where('track_inventory', true)
            ->orderBy('name')
            ->get();

        return view('warehouses.receive', compact('warehouse', 'products'));
    }

    /**
     * ثبت دریافت کالا
     */
    public function receive(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_cost' => 'required|numeric|min:0',
            'batch_number' => 'nullable|string|max:100',
            'received_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:received_date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'notes' => 'nullable|string',
        ]);

        try {
            $validated['warehouse_id'] = $warehouse->id;
            $batch = $this->inventoryService->receive($validated);

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', "دریافت {$validated['quantity']} عدد کالا با موفقیت ثبت شد.");

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'خطا در ثبت دریافت کالا: ' . $e->getMessage());
        }
    }

    /**
     * نمایش فرم صدور کالا
     */
    public function issueForm(Warehouse $warehouse)
    {
        $products = $warehouse->currentInventories()
            ->where('quantity', '>', 0)
            ->with('product')
            ->get()
            ->pluck('product');

        return view('warehouses.issue', compact('warehouse', 'products'));
    }

    /**
     * ثبت صدور کالا
     */
    public function issue(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'customer_id' => 'nullable|exists:customers,id',
            'notes' => 'nullable|string',
        ]);

        try {
            $validated['warehouse_id'] = $warehouse->id;
            $transaction = $this->inventoryService->issue($validated);

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', "صدور {$validated['quantity']} عدد کالا با موفقیت ثبت شد.");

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
        $products = $warehouse->currentInventories()
            ->where('quantity', '>', 0)
            ->with('product')
            ->get()
            ->pluck('product');

        $otherWarehouses = Warehouse::where('id', '!=', $warehouse->id)
            ->where('status', 'active')
            ->get();

        return view('warehouses.transfer', compact('warehouse', 'products', 'otherWarehouses'));
    }

    /**
     * ثبت انتقال کالا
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
            $validated['from_warehouse_id'] = $warehouse->id;
            $validated['status'] = 'completed'; // یا می‌تونید pending بذارید که بعداً تأیید بشه

            $transaction = $this->inventoryService->transfer($validated);

            return redirect()->route('warehouses.show', $warehouse)
                ->with('success', "انتقال {$validated['quantity']} عدد کالا با موفقیت ثبت شد.");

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

        $products = $warehouse->currentInventories()
            ->with('product')
            ->get()
            ->pluck('product');

        $selectedInventory = null;
        if ($productId) {
            $selectedInventory = $warehouse->currentInventories()
                ->where('product_id', $productId)
                ->first();
        }

        return view('warehouses.adjust', compact('warehouse', 'products', 'selectedInventory'));
    }

    /**
     * ثبت تعدیل موجودی
     */
    public function adjust(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_quantity' => 'required|numeric|min:0',
            'notes' => 'required|string',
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
}
