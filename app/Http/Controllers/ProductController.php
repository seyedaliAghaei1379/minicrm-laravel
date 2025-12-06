<?php

namespace App\Http\Controllers;

use App\Helpers\DateHelper;
use App\Helpers\ImageHelper;
use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * نمایش لیست محصولات
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier', 'currentInventory.warehouse']);

        // جستجو
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%')
                    ->orWhere('barcode', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // فیلتر دسته‌بندی
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // فیلتر تامین‌کننده
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // فیلتر وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر موجودی کم
        if ($request->filled('low_stock') && $request->low_stock == '1') {
            $query->where(function($q) {
                $q->whereHas('inventoryBatches', function ($subQ) {
                    $subQ->select('product_id', DB::raw('SUM(remaining_quantity) as total'))
                        ->where('remaining_quantity', '>', 0)
                        ->groupBy('product_id')
                        ->havingRaw('SUM(remaining_quantity) <= products.min_stock');
                })->orWhereDoesntHave('inventoryBatches', function ($subQ) {
                    $subQ->where('remaining_quantity', '>', 0);
                });
            });
        }

        // فیلتر ناموجود
        if ($request->filled('out_of_stock') && $request->out_of_stock == '1') {
            $query->where(function ($q) {
                $q->whereDoesntHave('inventoryBatches', function($subQ) {
                    $subQ->where('remaining_quantity', '>', 0);
                });
            });
        }

        // مرتب‌سازی
        $sortField = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        // تبدیل نام‌های فارسی به فیلدهای دیتابیس
        $sortMapping = [
            'name' => 'name',
            'price' => 'price',
            'total_stock' => function($query, $direction) {
                $query->leftJoin('inventory_batches', function($join) {
                    $join->on('products.id', '=', 'inventory_batches.product_id')
                        ->where('inventory_batches.remaining_quantity', '>', 0);
                })
                    ->select('products.*', DB::raw('COALESCE(SUM(inventory_batches.remaining_quantity), 0) as total_stock_sum'))
                    ->groupBy('products.id')
                    ->orderBy('total_stock_sum', $direction);
            },
            'created_at' => 'created_at'
        ];

        if (isset($sortMapping[$sortField])) {
            if ($sortField === 'total_stock') {
                $sortMapping[$sortField]($query, $sortDirection);
            } else {
                $query->orderBy($sortField, $sortDirection);
            }
        }

        $products = $query->paginate($request->get('per_page', 15))->withQueryString();

        // محاسبه آمار برای هر محصول
        $products->getCollection()->transform(function ($product) {
            $product->total_stock = $product->total_stock;
            $product->average_cost = $product->average_cost;
            $product->inventory_value = $product->inventory_value;
            $product->profit_margin = $product->profit_margin;
            $product->stock_status = $product->stock_status;
            $product->stock_status_text = $product->stock_status_text;
            return $product;
        });

        // دریافت داده‌های فیلترها
        $categories = ProductCategory::active()->ordered()->get();
        $suppliers = Supplier::active()->get();

        // محاسبه آمار کلی
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();

        // محاسبه محصولات با موجودی کم
        $lowStockProducts = Product::whereHas('inventoryBatches', function($q) {
            $q->select('product_id', DB::raw('SUM(remaining_quantity) as total'))
                ->where('remaining_quantity', '>', 0)
                ->groupBy('product_id')
                ->havingRaw('SUM(remaining_quantity) <= products.min_stock');
        })->count();

        // محاسبه محصولات ناموجود
        $outOfStockProducts = Product::whereDoesntHave('inventoryBatches', function($q) {
            $q->where('remaining_quantity', '>', 0);
        })->count();

        return view('products.index', compact(
            'products',
            'categories',
            'suppliers',
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'outOfStockProducts'
        ));
    }
    /**
     * نمایش فرم ایجاد محصول
     */
    public function create()
    {
        $categories = ProductCategory::active()->ordered()->get();
        $suppliers = Supplier::active()->get();
        $warehouses = Warehouse::active()->get();

        return view('products.create', compact('categories', 'suppliers','warehouses'));
    }



    /**
     * ذخیره محصول جدید
     */
    public function store(Request $request)
    {
        try {
            Log::info('شروع ایجاد محصول', ['request_data' => $request->all()]);

            // اعتبارسنجی اولیه
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'nullable|string|max:100|unique:products,sku',
                'barcode' => 'nullable|string|max:100|unique:products,barcode',
                'description' => 'nullable|string',
                'category_id' => 'nullable|exists:product_categories,id',
                'supplier_id' => 'nullable|exists:suppliers,id',
                'unit' => 'required|string|max:50',
                'price' => 'required|numeric|min:0',
                'min_stock' => 'required|numeric|min:0',
                'max_stock' => 'nullable|numeric|min:0|gte:min_stock',
                'reorder_point' => 'nullable|numeric|min:0',
                'status' => 'required|in:active,inactive,discontinued',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'notes' => 'nullable|string',

                // فیلدهای ورود به انبار
                'warehouse_id' => 'nullable|exists:warehouses,id',
                'warehouse_supplier_id' => 'nullable|exists:suppliers,id',
                'initial_quantity' => 'nullable|numeric|min:0.001',
                'unit_cost' => 'nullable|numeric|min:0',
                'batch_number' => 'nullable|string|max:100',
                'received_date' => 'nullable|date',
                'expiry_date' => 'nullable|date|after:received_date',
            ]);

            Log::info('اعتبارسنجی موفق', ['validated_data' => $validated]);

            // بررسی شرطی برای فیلدهای انبار
            $isTrackable = $request->boolean('is_trackable', true);
            $addToWarehouse = $request->boolean('add_to_warehouse', false) && $isTrackable;

            if ($addToWarehouse) {
                $request->validate([
                    'warehouse_id' => 'required|exists:warehouses,id',
                    'initial_quantity' => 'required|numeric|min:0.001',
                    'unit_cost' => 'required|numeric|min:0',
                ]);

                Log::info('✅ اعتبارسنجی انبار موفق', [
                    'warehouse_id' => $request->warehouse_id,
                    'quantity' => $request->initial_quantity
                ]);
            }

            DB::beginTransaction();

            // تولید SKU اگر وارد نشده
            if (empty($validated['sku'])) {
                $validated['sku'] = 'PRD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            }

            // تنظیمات اضافی
            $validated['is_trackable'] = $isTrackable;
            $validated['created_by'] = auth()->id();

            // آپلود تصویر با استفاده از Helper
            if ($request->hasFile('image')) {
                $imagePath = ImageHelper::store($request->file('image'), 'products');
                $validated['image'] = $imagePath;
                Log::info('تصویر آپلود شد', ['path' => $imagePath]);
            }

            // ایجاد محصول
            $product = Product::create($validated);
            Log::info('✅ محصول ایجاد شد', [
                'product_id' => $product->id,
                'is_trackable' => $product->is_trackable
            ]);

            // ورود به انبار اگر فعال باشد
            if ($addToWarehouse) {
                Log::info('🚀 شروع فرآیند ورود به انبار');

                // تولید شماره بچ اگر وارد نشده
                $batchNumber = $validated['batch_number'] ??
                    'INIT-' . date('Ymd') . '-' . strtoupper(Str::random(6));

                // تبدیل تاریخ‌ها
                $receivedDate = isset($validated['received_date'])
                    ? Carbon::parse($validated['received_date'])
                    : now();

                $expiryDate = isset($validated['expiry_date'])
                    ? Carbon::parse($validated['expiry_date'])
                    : null;

                // اگر تاریخ‌ها شمسی هستند، تبدیل به میلادی
                if (isset($validated['received_date']) && DateHelper::isJalali($validated['received_date'])) {
                    $receivedDate = DateHelper::toGregorian($validated['received_date']);
                }

                if (isset($validated['expiry_date']) && DateHelper::isJalali($validated['expiry_date'])) {
                    $expiryDate = DateHelper::toGregorian($validated['expiry_date']);
                }

                try {
                    $receiveData = [
                        'product_id' => $product->id,
                        'warehouse_id' => $request->warehouse_id,
                        'quantity' => $request->initial_quantity,
                        'unit_cost' => $request->unit_cost ?? $product->price, // fallback به قیمت فروش
                        'batch_number' => $batchNumber,
                        'received_date' => $receivedDate,
                        'expiry_date' => $expiryDate,
                        'supplier_id' => $request->warehouse_supplier_id ?? $validated['supplier_id'] ?? null,
                        'notes' => 'ورود اولیه هنگام ثبت محصول',
                        'created_by' => auth()->id(),
                    ];

                    Log::info('📦 داده‌های ارسالی به InventoryService', $receiveData);

                    $result = $this->inventoryService->receive($receiveData);

                    Log::info('✅ ورود به انبار موفق', ['result' => $result]);

                } catch (\Exception $e) {
                    Log::error('❌ خطا در ورود به انبار', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw $e;
                }
            } else {
                Log::info('⚠️ محصول به انبار اضافه نشد', [
                    'reason' => 'add_to_warehouse یا is_trackable غیرفعال است',
                    'add_to_warehouse' => $request->boolean('add_to_warehouse'),
                    'is_trackable' => $isTrackable
                ]);
            }

            DB::commit();

            Log::info('✅ عملیات با موفقیت تکمیل شد', ['product_id' => $product->id]);

            // تنظیم پیام موفقیت
            $message = 'محصول با موفقیت ایجاد شد';
            if ($addToWarehouse) {
                $message .= ' و ' . number_format($request->initial_quantity, 3) .
                    ' ' . $product->unit . ' به انبار اضافه شد';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'product_id' => $product->id,
                    'added_to_warehouse' => $addToWarehouse,
                ],
                'redirect' => route('products.show', $product->id)
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            Log::error('❌ خطای اعتبارسنجی', ['errors' => $e->errors()]);

            return response()->json([
                'success' => false,
                'message' => 'خطا در اعتبارسنجی داده‌ها',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            // حذف تصویر آپلود شده در صورت خطا
            if (isset($imagePath)) {
                ImageHelper::delete($imagePath);
                Log::info('🗑️ تصویر حذف شد بخاطر خطا', ['path' => $imagePath]);
            }

            Log::error('❌ خطا در ایجاد محصول', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'خطای سرور: ' . $e->getMessage()
            ], 500);
        }
    }




    /**
     * نمایش جزئیات محصول
     */
    public function show($id)
    {
        $product = Product::with([
            'category',
            'supplier',
            'inventoryBatches' => function ($query) {
                $query->where('remaining_quantity', '>', 0)
                    ->orderBy('received_date', 'desc');
            },
        ])->findOrFail($id);

        // محاسبه آمار
        $stats = [
            'total_stock' => $product->total_stock,
            'average_cost' => $product->average_cost,
            'inventory_value' => $product->inventory_value,
            'profit_margin' => $product->profit_margin,
            'stock_status' => $product->stock_status,
            'stock_status_text' => $product->stock_status_text,
            'stock_status_color' => $product->stock_status_color,
        ];

        // موجودی در هر انبار - از inventory_batches محاسبه می‌کنیم
        $warehouseStock = DB::table('inventory_batches')
            ->join('warehouses', 'inventory_batches.warehouse_id', '=', 'warehouses.id')
            ->where('inventory_batches.product_id', $product->id)
            ->where('inventory_batches.remaining_quantity', '>', 0)
            ->select(
                'warehouses.id as warehouse_id',
                'warehouses.name as warehouse_name',
                DB::raw('SUM(inventory_batches.remaining_quantity) as quantity'),
                DB::raw('MAX(inventory_batches.updated_at) as last_updated')
            )
            ->groupBy('warehouses.id', 'warehouses.name')
            ->orderBy('warehouses.name')
            ->get()
            ->map(function($item) {
                return [
                    'warehouse_id' => $item->warehouse_id,
                    'warehouse_name' => $item->warehouse_name,
                    'quantity' => (float) $item->quantity,
                    'last_updated' => $item->last_updated ? Carbon::parse($item->last_updated) : null,
                ];
            });

        // اگر هیچ موجودی نداریم، لیست تمام انبارها را با موجودی صفر نشان بدهیم
        if ($warehouseStock->isEmpty()) {
            $warehouseStock = Warehouse::where('status', 'active')
                ->select('id as warehouse_id', 'name as warehouse_name')
                ->get()
                ->map(function($warehouse) {
                    return [
                        'warehouse_id' => $warehouse->warehouse_id,
                        'warehouse_name' => $warehouse->warehouse_name,
                        'quantity' => 0,
                        'last_updated' => null,
                    ];
                });
        }

        return view('products.show', compact('product', 'stats', 'warehouseStock'));
    }


    /**
     * نمایش فرم ویرایش محصول
     */
    public function edit($id)
    {
        $product = Product::with(['category', 'supplier'])->findOrFail($id);
        $categories = ProductCategory::active()->ordered()->get();
        $suppliers = Supplier::active()->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * بروزرسانی محصول
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $id,
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $id,
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:product_categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'max_stock' => 'nullable|numeric|min:0|gte:min_stock',
            'reorder_point' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,discontinued',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
            'is_trackable' => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            // آپلود تصویر جدید
            if ($request->hasFile('image')) {
                // حذف تصویر قبلی
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // مدیریت checkbox
            $validated['is_trackable'] = $request->has('is_trackable');

            $product->update($validated);

            DB::commit();

            return redirect()
                ->route('products.show', $product->id)
                ->with('success', 'محصول با موفقیت بروزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            // حذف تصویر جدید در صورت خطا
            if (isset($validated['image']) && $validated['image'] !== $product->image) {
                Storage::disk('public')->delete($validated['image']);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'خطا در بروزرسانی محصول: ' . $e->getMessage());
        }
    }

    /**
     * حذف محصول (Soft Delete)
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // بررسی وجود موجودی
        if ($product->total_stock > 0) {
            return redirect()
                ->back()
                ->with('error', 'امکان حذف محصول با موجودی موجود وجود ندارد. ابتدا موجودی را به صفر برسانید.');
        }

        // بررسی وجود تراکنش‌های مرتبط
        if ($product->orderItems()->exists() || $product->proformaInvoiceItems()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'این محصول در سفارشات یا پیش‌فاکتورها استفاده شده و قابل حذف نیست.');
        }

        DB::beginTransaction();

        try {
            $product->delete();

            DB::commit();

            return redirect()
                ->route('products.index')
                ->with('success', 'محصول با موفقیت حذف شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'خطا در حذف محصول: ' . $e->getMessage());
        }
    }

    /**
     * دریافت تاریخچه تراکنش‌های محصول
     */
    public function transactions($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $warehouseId = $request->get('warehouse_id');

        $transactions = $this->inventoryService->getProductTransactionHistory(
            $id,
            $warehouseId,
            $request->get('limit', 50)
        );

        $warehouses = Warehouse::active()->get();

        return view('products.transactions', compact('product', 'transactions', 'warehouses', 'warehouseId'));
    }

    /**
     * دریافت بچ‌های موجود محصول
     */
    public function batches($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $warehouseId = $request->get('warehouse_id');

        $batches = $product->getAvailableBatches($warehouseId);
        $warehouses = Warehouse::active()->get();

        return view('products.batches', compact('product', 'batches', 'warehouses', 'warehouseId'));
    }

    /**
     * گزارش محصولات با موجودی کم
     */
    public function lowStock(Request $request)
    {
        $warehouseId = $request->get('warehouse_id');
        $products = $this->inventoryService->getLowStockProducts($warehouseId);
        $warehouses = Warehouse::active()->get();

        return view('products.low-stock', compact('products', 'warehouses', 'warehouseId'));
    }

    /**
     * نمایش محصولات حذف شده
     */
    public function trashed(Request $request)
    {
        $query = Product::onlyTrashed()->with(['category', 'supplier']);

        // جستجو در محصولات حذف شده
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        $products = $query->orderBy('deleted_at', 'desc')->paginate(15);

        return view('products.trashed', compact('products'));
    }

    /**
     * بازیابی محصول حذف شده
     */
    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if (!$product->trashed()) {
            return redirect()
                ->back()
                ->with('error', 'این محصول حذف نشده است.');
        }

        $product->restore();

        return redirect()
            ->route('products.show', $product->id)
            ->with('success', 'محصول با موفقیت بازیابی شد.');
    }

    /**
     * حذف دائمی محصول
     */
    public function forceDelete($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if (!$product->trashed()) {
            return redirect()
                ->back()
                ->with('error', 'ابتدا محصول را حذف نرم کنید.');
        }

        DB::beginTransaction();

        try {
            // حذف تصویر
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->forceDelete();

            DB::commit();

            return redirect()
                ->route('products.trashed')
                ->with('success', 'محصول به طور دائم حذف شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'خطا در حذف دائمی محصول: ' . $e->getMessage());
        }
    }

    /**
     * محاسبه قیمت تمام شده برای فروش (AJAX)
     */
    public function calculateCost(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.01',
            'warehouse_id' => 'nullable|exists:warehouses,id',
        ]);

        $product = Product::findOrFail($id);

        try {
            $costData = $product->calculateCostForSale(
                $validated['quantity'],
                $validated['warehouse_id'] ?? null
            );

            return response()->json([
                'success' => true,
                'data' => $costData,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * بررسی موجودی محصول (AJAX)
     */
    public function checkAvailability(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.01',
            'warehouse_id' => 'nullable|exists:warehouses,id',
        ]);

        $product = Product::findOrFail($id);

        $isAvailable = $product->isAvailable(
            $validated['quantity'],
            $validated['warehouse_id'] ?? null
        );

        $currentStock = $validated['warehouse_id']
            ? $product->getStockInWarehouse($validated['warehouse_id'])
            : $product->total_stock;

        return response()->json([
            'success' => true,
            'is_available' => $isAvailable,
            'current_stock' => $currentStock,
            'requested_quantity' => $validated['quantity'],
        ]);
    }
    /**
     * دریافت بچ‌های موجود محصول برای صدور کالا (AJAX)
     *
     * @param Product $product
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductBatches(Product $product, Request $request)
    {
        try {
            $warehouseId = $request->input('warehouse_id');

            Log::info('دریافت بچ‌های محصول', [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'warehouse_id' => $warehouseId,
                'request_data' => $request->all()
            ]);

            if (!$warehouseId) {
                return response()->json([
                    'success' => false,
                    'message' => 'شناسه انبار الزامی است.',
                ], 400);
            }

            // بررسی وجود انبار
            $warehouse = Warehouse::find($warehouseId);
            if (!$warehouse) {
                return response()->json([
                    'success' => false,
                    'message' => 'انبار مورد نظر یافت نشد.',
                ], 404);
            }

            // دریافت بچ‌های موجود با FIFO
            $batches = InventoryBatch::where('product_id', $product->id)
                ->where('warehouse_id', $warehouseId)
                ->where('remaining_quantity', '>', 0)
                ->orderBy('received_date', 'asc')
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($batch) {
                    return [
                        'id' => $batch->id,
                        'batch_number' => $batch->batch_number,
                        'remaining_quantity' => (float) $batch->remaining_quantity,
                        'unit_cost' => (float) $batch->unit_cost,
                        'received_date' => $batch->received_date->format('Y-m-d'),
                        'expiry_date' => $batch->expiry_date ? $batch->expiry_date->format('Y-m-d') : null,
                        'supplier_name' => $batch->supplier->name ?? 'نامشخص',
                    ];
                });

            // محاسبه موجودی کل
            $totalStock = $batches->sum('remaining_quantity');

            // محاسبه میانگین هزینه (Weighted Average)
            $totalCost = $batches->sum(function ($batch) {
                return $batch['remaining_quantity'] * $batch['unit_cost'];
            });

            $averageCost = $totalStock > 0 ? $totalCost / $totalStock : 0;

            $responseData = [
                'success' => true,
                'data' => [
                    'batches' => $batches,
                    'total_stock' => round($totalStock, 3),
                    'average_cost' => round($averageCost, 2),
                    'total_value' => round($totalCost, 2),
                    'product' => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'unit' => $product->unit,
                        'price' => $product->price,
                    ],
                    'warehouse' => [
                        'id' => $warehouse->id,
                        'name' => $warehouse->name,
                    ]
                ],
            ];

            Log::info('پاسخ بچ‌های محصول', [
                'product_id' => $product->id,
                'total_batches' => count($batches),
                'total_stock' => $totalStock,
                'average_cost' => $averageCost
            ]);

            return response()->json($responseData);

        } catch (\Exception $e) {
            Log::error('خطا در دریافت بچ‌های محصول', [
                'product_id' => $product->id,
                'warehouse_id' => $request->input('warehouse_id'),
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'خطا در دریافت اطلاعات بچ‌ها: ' . $e->getMessage(),
            ], 500);
        }
    }


}
