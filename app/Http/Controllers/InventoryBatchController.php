<?php

namespace App\Http\Controllers;

use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\CurrentInventory;
use App\Models\WarehouseTransaction;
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

        // فیلتر بر اساس تامین‌کننده
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // فیلتر بچ‌های فعال (موجودی دارند)
        if ($request->boolean('active_only')) {
            $query->where('remaining_quantity', '>', 0);
        }

        // فیلتر بچ‌های منقضی شده
        if ($request->boolean('expired')) {
            $query->whereNotNull('expiry_date')
                ->where('expiry_date', '<', now());
        }

        // فیلتر بچ‌های در حال انقضا (30 روز آینده)
        if ($request->boolean('expiring_soon')) {
            $query->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addDays(30)]);
        }

        // جستجوی شماره بچ
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('batch_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('product', function ($q2) use ($search) {
                        $q2->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['created_at', 'batch_number', 'received_date', 'expiry_date', 'remaining_quantity'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $batches = $query->paginate(50)->withQueryString();

        // آمار کلی
        $stats = $this->calculateStats();

        // داده‌های مورد نیاز برای فیلترها
        $products = Product::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('name')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();

        return view('inventories-batches.index', compact(
            'batches',
            'stats',
            'products',
            'warehouses',
            'suppliers'
        ));
    }

    /**
     * 📊 محاسبه آمار کلی بچ‌ها
     */
    private function calculateStats(): array
    {
        return [
            'total_batches' => InventoryBatch::count(),
            'active_batches' => InventoryBatch::where('remaining_quantity', '>', 0)->count(),
            'expired_batches' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->where('expiry_date', '<', now())
                ->count(),
            'expiring_soon' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addDays(30)])
                ->count(),
            'total_value' => InventoryBatch::where('remaining_quantity', '>', 0)
                    ->selectRaw('SUM(remaining_quantity * unit_cost) as total')
                    ->value('total') ?? 0,
        ];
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
            'transaction',
            'batchDetails.transaction'
        ])->findOrFail($id);

        // محاسبه اطلاعات بیشتر
        $batchInfo = [
            'used_quantity' => $batch->initial_quantity - $batch->remaining_quantity,
            'utilization_rate' => $batch->initial_quantity > 0
                ? round((($batch->initial_quantity - $batch->remaining_quantity) / $batch->initial_quantity) * 100, 2)
                : 0,
            'days_until_expiry' => $batch->expiry_date
                ? now()->diffInDays($batch->expiry_date, false)
                : null,
            'is_expired' => $batch->expiry_date && $batch->expiry_date < now(),
            'current_value' => round($batch->remaining_quantity * $batch->unit_cost, 2),
            'age_in_days' => $batch->received_date
                ? $batch->received_date->diffInDays(now())
                : $batch->created_at->diffInDays(now()),
        ];

        return view('inventories-batches.show', compact('batch', 'batchInfo'));
    }

    /**
     * 📝 فرم ایجاد بچ جدید
     */
    public function create()
    {
        $products = Product::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('name')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();

        // تولید شماره بچ پیشنهادی
        $suggestedBatchNumber = $this->generateBatchNumber();

        return view('inventories-batches.create', compact(
            'products',
            'warehouses',
            'suppliers',
            'suggestedBatchNumber'
        ));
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
            'batch_number' => 'required|string|max:100|unique:inventory_batches,batch_number',
            'received_date' => 'required|date|before_or_equal:today',
            'initial_quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date|after:received_date',
            'notes' => 'nullable|string|max:1000',
        ], [
            'product_id.required' => 'انتخاب محصول الزامی است.',
            'warehouse_id.required' => 'انتخاب انبار الزامی است.',
            'batch_number.required' => 'شماره بچ الزامی است.',
            'batch_number.unique' => 'این شماره بچ قبلاً ثبت شده است.',
            'received_date.required' => 'تاریخ دریافت الزامی است.',
            'received_date.before_or_equal' => 'تاریخ دریافت نمی‌تواند در آینده باشد.',
            'initial_quantity.required' => 'مقدار اولیه الزامی است.',
            'initial_quantity.min' => 'مقدار اولیه باید بزرگتر از صفر باشد.',
            'unit_cost.required' => 'قیمت واحد الزامی است.',
            'expiry_date.after' => 'تاریخ انقضا باید بعد از تاریخ دریافت باشد.',
        ]);

        try {
            DB::beginTransaction();

            // محاسبه هزینه کل
            $totalCost = $validated['initial_quantity'] * $validated['unit_cost'];

            // ایجاد بچ جدید
            $batch = InventoryBatch::create([
                'product_id' => $validated['product_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'supplier_id' => $validated['supplier_id'] ?? null,
                'batch_number' => $validated['batch_number'],
                'received_date' => $validated['received_date'],
                'initial_quantity' => $validated['initial_quantity'],
                'remaining_quantity' => $validated['initial_quantity'],
                'unit_cost' => $validated['unit_cost'],
                'total_cost' => $totalCost,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // به‌روزرسانی موجودی جاری
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                $batch->initial_quantity,
                $batch->unit_cost
            );

            // ثبت تراکنش انبار
            $transaction = $this->recordWarehouseTransaction(
                $batch,
                'in',
                $batch->initial_quantity,
                'دریافت بچ جدید'
            );

            // به‌روزرسانی transaction_id در بچ
            $batch->update(['transaction_id' => $transaction->id]);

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

        // فقط بچ‌هایی که هنوز استفاده نشده‌اند قابل ویرایش کامل هستند
        $isFullyEditable = $batch->remaining_quantity == $batch->initial_quantity;

        $products = Product::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('name')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();

        return view('inventories-batches.edit', compact(
            'batch',
            'products',
            'warehouses',
            'suppliers',
            'isFullyEditable'
        ));
    }

    /**
     * 🔄 به‌روزرسانی بچ
     */
    public function update(Request $request, $id)
    {
        $batch = InventoryBatch::findOrFail($id);
        $isFullyEditable = $batch->remaining_quantity == $batch->initial_quantity;

        // قوانین اعتبارسنجی بر اساس وضعیت بچ
        $rules = [
            'supplier_id' => 'nullable|exists:suppliers,id',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ];

        // اگر بچ استفاده نشده، فیلدهای بیشتری قابل ویرایش است
        if ($isFullyEditable) {
            $rules['unit_cost'] = 'required|numeric|min:0';
            $rules['received_date'] = 'required|date|before_or_equal:today';
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $updateData = [
                'supplier_id' => $validated['supplier_id'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ];

            // اگر بچ استفاده نشده، هزینه واحد هم قابل تغییر است
            if ($isFullyEditable) {
                $oldCost = $batch->unit_cost;
                $updateData['unit_cost'] = $validated['unit_cost'];
                $updateData['received_date'] = $validated['received_date'];
                $updateData['total_cost'] = $batch->initial_quantity * $validated['unit_cost'];

                // اگر هزینه واحد تغییر کرده، موجودی جاری را به‌روزرسانی کن
                if ($oldCost != $validated['unit_cost']) {
                    $this->recalculateCurrentInventoryCost(
                        $batch->product_id,
                        $batch->warehouse_id
                    );
                }
            }

            $batch->update($updateData);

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
     * 🗑️ حذف بچ
     */
    public function destroy($id)
    {
        $batch = InventoryBatch::findOrFail($id);

        // فقط بچ‌هایی که استفاده نشده‌اند قابل حذف هستند
        if ($batch->remaining_quantity != $batch->initial_quantity) {
            return back()->with('error', 'فقط بچ‌های استفاده نشده قابل حذف هستند.');
        }

        try {
            DB::beginTransaction();

            // کاهش موجودی جاری
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                -$batch->remaining_quantity,
                $batch->unit_cost
            );

            // ثبت تراکنش حذف
            $this->recordWarehouseTransaction(
                $batch,
                'adjustment',
                -$batch->remaining_quantity,
                'حذف بچ - لغو دریافت'
            );

            // حذف بچ
            $batch->delete();

            DB::commit();

            return redirect()
                ->route('inventories-batches.index')
                ->with('success', 'بچ با موفقیت حذف شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در حذف بچ: ' . $e->getMessage());
        }
    }

    /**
     * 📊 جزئیات بچ (API-like)
     */
    public function details($id)
    {
        $batch = InventoryBatch::with([
            'product:id,name,sku,unit',
            'warehouse:id,name',
            'supplier:id,name',
            'batchDetails' => function ($query) {
                $query->with('transaction:id,type,transaction_date')
                    ->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);

        $history = $batch->batchDetails->map(function ($detail) {
            return [
                'date' => $detail->created_at->format('Y-m-d H:i'),
                'type' => $detail->transaction->type ?? 'unknown',
                'quantity' => $detail->quantity,
                'unit_cost' => $detail->unit_cost,
                'total_cost' => $detail->total_cost,
            ];
        });

        return response()->json([
            'batch' => [
                'id' => $batch->id,
                'batch_number' => $batch->batch_number,
                'product' => $batch->product->name,
                'warehouse' => $batch->warehouse->name,
                'supplier' => $batch->supplier?->name,
                'initial_quantity' => $batch->initial_quantity,
                'remaining_quantity' => $batch->remaining_quantity,
                'unit_cost' => $batch->unit_cost,
                'expiry_date' => $batch->expiry_date?->format('Y-m-d'),
                'is_expired' => $batch->is_expired,
                'days_until_expiry' => $batch->days_until_expiry,
            ],
            'history' => $history,
        ]);
    }

    /**
     * 🔧 تنظیم موجودی بچ (Adjustment)
     */
    public function adjust(Request $request, $id)
    {
        $batch = InventoryBatch::findOrFail($id);

        $validated = $request->validate([
            'adjustment_type' => 'required|in:increase,decrease,set',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|max:500',
        ], [
            'adjustment_type.required' => 'نوع تنظیم الزامی است.',
            'quantity.required' => 'مقدار الزامی است.',
            'reason.required' => 'دلیل تنظیم الزامی است.',
        ]);

        try {
            DB::beginTransaction();

            $oldQuantity = $batch->remaining_quantity;
            $newQuantity = $oldQuantity;

            switch ($validated['adjustment_type']) {
                case 'increase':
                    $newQuantity = $oldQuantity + $validated['quantity'];
                    break;
                case 'decrease':
                    $newQuantity = max(0, $oldQuantity - $validated['quantity']);
                    break;
                case 'set':
                    $newQuantity = $validated['quantity'];
                    break;
            }

            // نمی‌توان بیشتر از مقدار اولیه تنظیم کرد
            if ($newQuantity > $batch->initial_quantity) {
                return back()->with('error', 'موجودی نمی‌تواند بیشتر از مقدار اولیه باشد.');
            }

            $quantityChange = $newQuantity - $oldQuantity;

            // به‌روزرسانی بچ
            $batch->update(['remaining_quantity' => $newQuantity]);

            // به‌روزرسانی موجودی جاری
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                $quantityChange,
                $batch->unit_cost
            );

            // ثبت تراکنش
            $this->recordWarehouseTransaction(
                $batch,
                'adjustment',
                $quantityChange,
                $validated['reason']
            );

            DB::commit();

            return back()->with('success', 'موجودی بچ با موفقیت تنظیم شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در تنظیم موجودی: ' . $e->getMessage());
        }
    }

    /**
     * ⏰ نمایش بچ‌های در حال انقضا
     */
    public function expiring(Request $request)
    {
        $days = $request->get('days', 30);
        $days = min(max($days, 1), 365); // محدود کردن بین 1 تا 365 روز

        $batches = InventoryBatch::where('remaining_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)])
            ->with(['product', 'warehouse', 'supplier'])
            ->orderBy('expiry_date', 'asc')
            ->paginate(50)
            ->withQueryString();

        // دسته‌بندی بر اساس زمان انقضا
        $categorized = [
            'this_week' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addWeek()])
                ->count(),
            'this_month' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addMonth()])
                ->count(),
            'this_quarter' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addMonths(3)])
                ->count(),
        ];

        $stats = [
            'total_expiring' => $batches->total(),
            'total_quantity' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->whereBetween('expiry_date', [now(), now()->addDays($days)])
                ->sum('remaining_quantity'),
            'total_value' => InventoryBatch::where('remaining_quantity', '>', 0)
                    ->whereNotNull('expiry_date')
                    ->whereBetween('expiry_date', [now(), now()->addDays($days)])
                    ->selectRaw('SUM(remaining_quantity * unit_cost) as total')
                    ->value('total') ?? 0,
        ];

        return view('inventories-batches.expiring', compact('batches', 'categorized', 'stats', 'days'));
    }

    /**
     * 📉 نمایش بچ‌های کم موجود
     */
    public function lowStock(Request $request)
    {
        $threshold = $request->get('threshold', 10);

        $batches = InventoryBatch::where('remaining_quantity', '>', 0)
            ->where('remaining_quantity', '<=', $threshold)
            ->with(['product', 'warehouse', 'supplier'])
            ->orderBy('remaining_quantity', 'asc')
            ->paginate(50)
            ->withQueryString();

        $stats = [
            'total_low_stock' => $batches->total(),
            'total_quantity' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->where('remaining_quantity', '<=', $threshold)
                ->sum('remaining_quantity'),
        ];

        return view('inventories-batches.low-stock', compact('batches', 'stats', 'threshold'));
    }

    /**
     * ⚠️ نمایش بچ‌های منقضی شده
     */
    public function expired()
    {
        $batches = InventoryBatch::where('remaining_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->with(['product', 'warehouse', 'supplier'])
            ->orderBy('expiry_date', 'asc')
            ->paginate(50);

        $stats = [
            'total_expired' => $batches->total(),
            'total_quantity' => InventoryBatch::where('remaining_quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->where('expiry_date', '<', now())
                ->sum('remaining_quantity'),
            'total_value' => InventoryBatch::where('remaining_quantity', '>', 0)
                    ->whereNotNull('expiry_date')
                    ->where('expiry_date', '<', now())
                    ->selectRaw('SUM(remaining_quantity * unit_cost) as total')
                    ->value('total') ?? 0,
        ];

        return view('inventories-batches.expired', compact('batches', 'stats'));
    }

    /**
     * 🗑️ تبدیل بچ منقضی به ضایعات
     */
    public function markAsWaste(Request $request, $id)
    {
        $batch = InventoryBatch::findOrFail($id);

        if (!$batch->expiry_date || $batch->expiry_date >= now()) {
            return back()->with('error', 'این بچ هنوز منقضی نشده است.');
        }

        if ($batch->remaining_quantity <= 0) {
            return back()->with('error', 'این بچ موجودی ندارد.');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $wasteQuantity = $batch->remaining_quantity;

            // کاهش موجودی جاری
            $this->updateCurrentInventory(
                $batch->product_id,
                $batch->warehouse_id,
                -$wasteQuantity,
                $batch->unit_cost
            );

            // ثبت تراکنش ضایعات
            $this->recordWarehouseTransaction(
                $batch,
                'waste',
                -$wasteQuantity,
                $validated['reason'] ?? 'ضایعات - انقضای ' . $batch->expiry_date->format('Y-m-d')
            );

            // به‌روزرسانی بچ
            $batch->update(['remaining_quantity' => 0]);

            DB::commit();

            return back()->with('success', "بچ با موفقیت به عنوان ضایعات ثبت شد. مقدار: {$wasteQuantity}");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در ثبت ضایعات: ' . $e->getMessage());
        }
    }

    /**
     * 📊 نمایش بچ‌های یک محصول خاص
     */
    public function productBatches($productId)
    {
        $product = Product::findOrFail($productId);

        $batches = InventoryBatch::where('product_id', $productId)
            ->where('remaining_quantity', '>', 0)
            ->with(['warehouse', 'supplier'])
            ->orderBy('received_date', 'asc') // FIFO
            ->orderBy('id', 'asc')
            ->get();

        $totalQuantity = $batches->sum('remaining_quantity');
        $totalValue = $batches->sum(fn($b) => $b->remaining_quantity * $b->unit_cost);

        $stats = [
            'total_batches' => $batches->count(),
            'total_quantity' => $totalQuantity,
            'total_value' => round($totalValue, 2),
            'average_cost' => $totalQuantity > 0 ? round($totalValue / $totalQuantity, 2) : 0,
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
            ->where('remaining_quantity', '>', 0)
            ->with(['product', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $stats = [
            'total_batches' => $batches->total(),
            'total_products' => InventoryBatch::where('warehouse_id', $warehouseId)
                ->where('remaining_quantity', '>', 0)
                ->distinct('product_id')
                ->count('product_id'),
            'total_value' => InventoryBatch::where('warehouse_id', $warehouseId)
                    ->where('remaining_quantity', '>', 0)
                    ->selectRaw('SUM(remaining_quantity * unit_cost) as total')
                    ->value('total') ?? 0,
        ];

        return view('inventories-batches.warehouse-batches', compact('warehouse', 'batches', 'stats'));
    }

    // ==========================================
    // 🔧 متدهای کمکی (Helper Methods)
    // ==========================================

    /**
     * تولید شماره بچ خودکار
     */
    private function generateBatchNumber(): string
    {
        $prefix = 'BTH';
        $date = now()->format('Ymd');
        $lastBatch = InventoryBatch::where('batch_number', 'LIKE', "{$prefix}-{$date}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastBatch) {
            $lastNumber = (int) substr($lastBatch->batch_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "{$prefix}-{$date}-{$newNumber}";
    }

    /**
     * به‌روزرسانی موجودی جاری
     */
    private function updateCurrentInventory(int $productId, int $warehouseId, float $quantityChange, float $unitCost): void
    {
        $inventory = CurrentInventory::firstOrCreate(
            [
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
            ],
            [
                'quantity' => 0,
                'physical_quantity' => 0,
                'reserved_quantity' => 0,
                'unit_cost' => $unitCost,
            ]
        );

        $oldQuantity = $inventory->quantity;
        $newQuantity = $oldQuantity + $quantityChange;

        // محاسبه میانگین وزنی هزینه (فقط برای افزایش موجودی)
        if ($quantityChange > 0 && $newQuantity > 0) {
            $totalCost = ($oldQuantity * $inventory->unit_cost) + ($quantityChange * $unitCost);
            $newUnitCost = $totalCost / $newQuantity;
        } else {
            $newUnitCost = $inventory->unit_cost;
        }

        $inventory->update([
            'quantity' => max(0, $newQuantity),
            'physical_quantity' => max(0, $newQuantity),
            'unit_cost' => round($newUnitCost, 2),
        ]);
    }

    /**
     * محاسبه مجدد هزینه موجودی جاری
     */
    private function recalculateCurrentInventoryCost(int $productId, int $warehouseId): void
    {
        $batches = InventoryBatch::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->where('remaining_quantity', '>', 0)
            ->get();

        $totalQuantity = $batches->sum('remaining_quantity');
        $totalCost = $batches->sum(fn($b) => $b->remaining_quantity * $b->unit_cost);

        $averageCost = $totalQuantity > 0 ? round($totalCost / $totalQuantity, 2) : 0;

        CurrentInventory::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->update(['unit_cost' => $averageCost]);
    }

    /**
     * ثبت تراکنش انبار
     */
    private function recordWarehouseTransaction(InventoryBatch $batch, string $type, float $quantity, ?string $notes = null): WarehouseTransaction
    {
        return WarehouseTransaction::create([
            'product_id' => $batch->product_id,
            'warehouse_id' => $batch->warehouse_id,
            'type' => $type,
            'quantity' => abs($quantity),
            'transaction_date' => now(),
            'reference_type' => 'batch',
            'reference_id' => $batch->id,
            'notes' => $notes,
            'user_id' => auth()->id(),
            'status' => 'completed',
        ]);
    }
}
