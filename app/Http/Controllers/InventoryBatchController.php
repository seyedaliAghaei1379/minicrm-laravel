<?php

namespace App\Http\Controllers;

use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventoryBatchController extends Controller
{
    /**
     * 📋 نمایش لیست تمام بچ‌ها
     */
    public function index(Request $request)
    {
        $query = InventoryBatch::with(['product', 'warehouse', 'supplier']);

        // فیلتر بر اساس محصول
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // فیلتر بر اساس انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر بر اساس تامین‌کننده
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // فیلتر بچ‌های فعال (موجودی دارند)
        if ($request->filled('active_only')) {
            $query->where('status', 'active')
                ->where('available_quantity', '>', 0);
        }

        // فیلتر بچ‌های منقضی شده
        if ($request->filled('expired')) {
            $query->whereNotNull('expiry_date')
                ->where('expiry_date', '<', now());
        }

        // فیلتر بچ‌های در حال انقضا (30 روز آینده)
        if ($request->filled('expiring_soon')) {
            $query->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addDays(30)]);
        }

        // جستجوی شماره بچ
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('batch_number', 'LIKE', "%{$search}%")
                    ->orWhere('reference_number', 'LIKE', "%{$search}%");
            });
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $batches = $query->paginate(50);

        // آمار کلی
        $stats = [
            'total_batches' => InventoryBatch::count(),
            'active_batches' => InventoryBatch::where('status', 'active')
                ->where('available_quantity', '>', 0)
                ->count(),
            'expired_batches' => InventoryBatch::where('status', 'active')
                ->whereNotNull('expiry_date')
                ->where('expiry_date', '<', now())
                ->count(),
            'total_value' => InventoryBatch::where('status', 'active')
                ->sum(DB::raw('available_quantity * unit_cost')),
        ];

        // داده‌های مورد نیاز برای فیلترها
        $products = Product::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->get();

        return view('inventories-batches.index', compact(
            'batches',
            'stats',
            'products',
            'warehouses',
            'suppliers'
        ));
    }

    /**
     * 📄 نمایش جزئیات یک بچ
     */
    public function show($id)
    {
        $batch = InventoryBatch::with([
            'product',
            'warehouse',
            'supplier',
            'transactions' => function($query) {
                $query->orderBy('transaction_date', 'desc');
            }
        ])->findOrFail($id);

        // محاسبه اطلاعات بیشتر
        $batchInfo = [
            'utilization_rate' => $batch->initial_quantity > 0
                ? (($batch->initial_quantity - $batch->available_quantity) / $batch->initial_quantity) * 100
                : 0,
            'days_until_expiry' => $batch->expiry_date
                ? now()->diffInDays($batch->expiry_date, false)
                : null,
            'is_expired' => $batch->expiry_date && $batch->expiry_date < now(),
            'total_value' => $batch->available_quantity * $batch->unit_cost,
            'age_in_days' => $batch->created_at->diffInDays(now()),
        ];

        return view('inventories-batches.show', compact('batch', 'batchInfo'));
    }

    /**
     * 📝 فرم ایجاد بچ جدید
     */
    public function create()
    {
        $products = Product::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->get();

        return view('inventories-batches.create', compact('products', 'warehouses', 'suppliers'));
    }

    /**
     * 💾 ذخیره بچ جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'batch_number' => 'required|string|max:100|unique:inventory_batches',
            'reference_number' => 'nullable|string|max:100',
            'initial_quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacturing_date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // ایجاد بچ جدید
            $batch = InventoryBatch::create([
                'product_id' => $validated['product_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'supplier_id' => $validated['supplier_id'] ?? null,
                'batch_number' => $validated['batch_number'],
                'reference_number' => $validated['reference_number'] ?? null,
                'initial_quantity' => $validated['initial_quantity'],
                'available_quantity' => $validated['initial_quantity'],
                'unit_cost' => $validated['unit_cost'],
                'manufacturing_date' => $validated['manufacturing_date'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'active',
            ]);

            // به‌روزرسانی موجودی جاری
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                $batch->initial_quantity,
                $batch->unit_cost
            );

            // ثبت تراکنش انبار
            $this->recordWarehouseTransaction(
                $batch,
                'in',
                $batch->initial_quantity,
                'Initial batch receipt'
            );

            DB::commit();

            return redirect()
                ->route('inventories-batches.show', $batch->id)
                ->with('success', 'بچ جدید با موفقیت ایجاد شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'خطا در ایجاد بچ: ' . $e->getMessage());
        }
    }

    /**
     * ✏️ فرم ویرایش بچ
     */
    public function edit($id)
    {
        $batch = InventoryBatch::findOrFail($id);

        // فقط بچ‌هایی که هنوز استفاده نشده‌اند قابل ویرایش هستند
        if ($batch->available_quantity !== $batch->initial_quantity) {
            return back()->with('error', 'بچ‌های استفاده شده قابل ویرایش نیستند.');
        }

        $products = Product::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->get();

        return view('inventories-batches.edit', compact('batch', 'products', 'warehouses', 'suppliers'));
    }

    /**
     * 🔄 به‌روزرسانی بچ
     */
    public function update(Request $request, $id)
    {
        $batch = InventoryBatch::findOrFail($id);

        // فقط بچ‌هایی که هنوز استفاده نشده‌اند قابل ویرایش هستند
        if ($batch->available_quantity !== $batch->initial_quantity) {
            return back()->with('error', 'بچ‌های استفاده شده قابل ویرایش نیستند.');
        }

        $validated = $request->validate([
            'supplier_id' => 'nullable|exists:suppliers,id',
            'reference_number' => 'nullable|string|max:100',
            'unit_cost' => 'required|numeric|min:0',
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacturing_date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $oldCost = $batch->unit_cost;

            $batch->update([
                'supplier_id' => $validated['supplier_id'] ?? null,
                'reference_number' => $validated['reference_number'] ?? null,
                'unit_cost' => $validated['unit_cost'],
                'manufacturing_date' => $validated['manufacturing_date'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // اگر هزینه واحد تغییر کرده، موجودی جاری را به‌روزرسانی کن
            if ($oldCost != $validated['unit_cost']) {
                $this->recalculateCurrentInventoryCost(
                    $batch->product_id,
                    $batch->warehouse_id
                );
            }

            DB::commit();

            return redirect()
                ->route('inventories-batches.show', $batch->id)
                ->with('success', 'بچ با موفقیت به‌روزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'خطا در به‌روزرسانی بچ: ' . $e->getMessage());
        }
    }

    /**
     * 🗑️ غیرفعال کردن بچ
     */
    public function destroy($id)
    {
        $batch = InventoryBatch::findOrFail($id);

        // فقط بچ‌هایی که استفاده نشده‌اند قابل حذف هستند
        if ($batch->available_quantity !== $batch->initial_quantity) {
            return back()->with('error', 'فقط بچ‌های استفاده نشده قابل حذف هستند.');
        }

        try {
            DB::beginTransaction();

            // کاهش موجودی جاری
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                -$batch->available_quantity,
                $batch->unit_cost
            );

            // ثبت تراکنش حذف
            $this->recordWarehouseTransaction(
                $batch,
                'adjustment',
                -$batch->available_quantity,
                'Batch deleted/cancelled'
            );

            // غیرفعال کردن بچ
            $batch->update([
                'status' => 'inactive',
                'available_quantity' => 0,
            ]);

            DB::commit();

            return redirect()
                ->route('inventories-batches.index')
                ->with('success', 'بچ با موفقیت غیرفعال شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در حذف بچ: ' . $e->getMessage());
        }
    }

    /**
     * 📊 نمایش بچ‌های یک محصول خاص
     */
    public function productBatches($productId)
    {
        $product = Product::findOrFail($productId);

        $batches = InventoryBatch::where('product_id', $productId)
            ->where('status', 'active')
            ->where('available_quantity', '>', 0)
            ->with(['warehouse', 'supplier'])
            ->orderBy('created_at', 'asc') // FIFO
            ->get();

        $stats = [
            'total_batches' => $batches->count(),
            'total_quantity' => $batches->sum('available_quantity'),
            'total_value' => $batches->sum(function($batch) {
                return $batch->available_quantity * $batch->unit_cost;
            }),
            'average_cost' => $batches->count() > 0
                ? $batches->sum(function($batch) {
                    return $batch->available_quantity * $batch->unit_cost;
                }) / $batches->sum('available_quantity')
                : 0,
        ];

        return view('inventories-batches.product-batches', compact('product', 'batches', 'stats'));
    }

    /**
     * 📊 نمایش بچ‌های یک انبار خاص
     */
    public function warehouseBatches($warehouseId)
    {
        $warehouse = Warehouse::findOrFail($warehouseId);

        $batches = InventoryBatch::where('warehouse_id', $warehouseId)
            ->where('status', 'active')
            ->where('available_quantity', '>', 0)
            ->with(['product', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $stats = [
            'total_batches' => $batches->total(),
            'total_products' => InventoryBatch::where('warehouse_id', $warehouseId)
                ->where('status', 'active')
                ->where('available_quantity', '>', 0)
                ->distinct('product_id')
                ->count(),
            'total_value' => InventoryBatch::where('warehouse_id', $warehouseId)
                ->where('status', 'active')
                ->sum(DB::raw('available_quantity * unit_cost')),
        ];

        return view('inventories-batches.warehouse-batches', compact('warehouse', 'batches', 'stats'));
    }

    /**
     * ⚠️ نمایش بچ‌های منقضی شده
     */
    public function expiredBatches()
    {
        $batches = InventoryBatch::where('status', 'active')
            ->where('available_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->with(['product', 'warehouse', 'supplier'])
            ->orderBy('expiry_date', 'asc')
            ->paginate(50);

        $stats = [
            'total_expired' => $batches->total(),
            'total_quantity' => $batches->sum('available_quantity'),
            'total_value' => $batches->sum(function($batch) {
                return $batch->available_quantity * $batch->unit_cost;
            }),
        ];

        return view('inventories-batches.expired', compact('batches', 'stats'));
    }

    /**
     * ⏰ نمایش بچ‌های در حال انقضا
     */
    public function expiringBatches(Request $request)
    {
        // تعداد روزهای پیش‌رو (پیش‌فرض: 30 روز)
        $days = $request->get('days', 30);
        $endDate = now()->addDays($days);

        $batches = InventoryBatch::where('status', 'active')
            ->where('available_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), $endDate])
            ->with(['product', 'warehouse', 'supplier'])
            ->orderBy('expiry_date', 'asc')
            ->paginate(50);

        // دسته‌بندی بر اساس زمان انقضا
        $categorized = [
            'this_week' => InventoryBatch::where('status', 'active')
                ->where('available_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addWeek()])
                ->count(),
            'this_month' => InventoryBatch::where('status', 'active')
                ->where('available_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addMonth()])
                ->count(),
            'this_quarter' => InventoryBatch::where('status', 'active')
                ->where('available_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addMonths(3)])
                ->count(),
        ];

        return view('inventories-batches.expiring', compact('batches', 'categorized', 'days'));
    }

    /**
     * 🔄 تبدیل بچ منقضی شده به ضایعات
     */
    public function markAsWaste($id)
    {
        $batch = InventoryBatch::findOrFail($id);

        if (!$batch->expiry_date || $batch->expiry_date >= now()) {
            return back()->with('error', 'این بچ هنوز منقضی نشده است.');
        }

        try {
            DB::beginTransaction();

            // کاهش موجودی
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                -$batch->available_quantity,
                $batch->unit_cost
            );

            // ثبت تراکنش
            $this->recordWarehouseTransaction(
                $batch,
                'adjustment',
                -$batch->available_quantity,
                'Marked as waste - Expired on ' . $batch->expiry_date->format('Y-m-d')
            );

            // به‌روزرسانی بچ
            $batch->update([
                'status' => 'waste',
                'available_quantity' => 0,
            ]);

            DB::commit();

            return back()->with('success', 'بچ با موفقیت به عنوان ضایعات ثبت شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در ثبت ضایعات: ' . $e->getMessage());
        }
    }

    /**
     * 🔧 متدهای کمکی (Helper Methods)
     */

    /**
     * به‌روزرسانی موجودی جاری
     */
    private function updateCurrentInventory($productId, $warehouseId, $quantityChange, $unitCost)
    {
        $inventory = \App\Models\CurrentInventory::firstOrCreate(
            [
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
            ],
            [
                'quantity' => 0,
                'unit_cost' => $unitCost,
            ]
        );

        $newQuantity = $inventory->quantity + $quantityChange;

        // محاسبه میانگین وزنی هزینه
        if ($quantityChange > 0 && $newQuantity > 0) {
            $totalCost = ($inventory->quantity * $inventory->unit_cost) + ($quantityChange * $unitCost);
            $newUnitCost = $totalCost / $newQuantity;
        } else {
            $newUnitCost = $inventory->unit_cost;
        }

        $inventory->update([
            'quantity' => $newQuantity,
            'unit_cost' => $newUnitCost,
            'last_updated' => now(),
        ]);
    }

    /**
     * محاسبه مجدد هزینه موجودی جاری
     */
    private function recalculateCurrentInventoryCost($productId, $warehouseId)
    {
        $batches = InventoryBatch::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->where('status', 'active')
            ->where('available_quantity', '>', 0)
            ->get();

        $totalQuantity = $batches->sum('available_quantity');
        $totalCost = $batches->sum(function($batch) {
            return $batch->available_quantity * $batch->unit_cost;
        });

        $averageCost = $totalQuantity > 0 ? $totalCost / $totalQuantity : 0;

        \App\Models\CurrentInventory::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->update(['unit_cost' => $averageCost]);
    }

    /**
     * ثبت تراکنش انبار
     */
    private function recordWarehouseTransaction($batch, $type, $quantity, $notes = null)
    {
        \App\Models\WarehouseTransaction::create([
            'product_id' => $batch->product_id,
            'warehouse_id' => $batch->warehouse_id,
            'batch_id' => $batch->id,
            'type' => $type,
            'quantity' => abs($quantity),
            'unit_cost' => $batch->unit_cost,
            'transaction_date' => now(),
            'reference_number' => $batch->reference_number,
            'notes' => $notes,
            'user_id' => auth()->id(),
        ]);
    }
}
