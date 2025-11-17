<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
                    ->orWhere('barcode', 'like', '%' . $request->search . '%');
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
        if ($request->boolean('low_stock')) {
            $query->whereHas('currentInventory', function ($q) {
                $q->selectRaw('product_id, SUM(quantity) as total')
                    ->groupBy('product_id')
                    ->havingRaw('SUM(quantity) <= (SELECT min_stock FROM products WHERE id = product_id)');
            });
        }

        // فیلتر ناموجود
        if ($request->boolean('out_of_stock')) {
            $query->whereDoesntHave('currentInventory')
                ->orWhereHas('currentInventory', function ($q) {
                    $q->selectRaw('product_id, SUM(quantity) as total')
                        ->groupBy('product_id')
                        ->havingRaw('SUM(quantity) <= 0');
                });
        }

        // مرتب‌سازی
        $sortField = $request->get('sort_by', 'name');
        $sortDirection = $request->get('sort_direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        $products = $query->paginate($request->get('per_page', 15));

        // محاسبه آمار
        $products->getCollection()->transform(function ($product) {
            $product->total_stock = $product->total_stock;
            $product->average_cost = $product->average_cost;
            $product->inventory_value = $product->inventory_value;
            $product->stock_status = $product->stock_status;
            return $product;
        });

        return response()->json([
            'success' => true,
            'data' => $products,
            'categories' => Category::active()->get(),
            'suppliers' => Supplier::active()->get(),
        ]);
    }

    /**
     * نمایش فرم ایجاد محصول
     */
    public function create()
    {
        return response()->json([
            'success' => true,
            'categories' => Category::active()->get(),
            'suppliers' => Supplier::active()->get(),
        ]);
    }

    /**
     * ذخیره محصول جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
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
            // تولید SKU اگر وارد نشده
            if (empty($validated['sku'])) {
                $validated['sku'] = 'PRD-' . strtoupper(Str::random(8));
            }

            // آپلود تصویر
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            $validated['created_by'] = auth()->id();

            $product = Product::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'محصول با موفقیت ایجاد شد.',
                'data' => $product->load(['category', 'supplier']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }

            return response()->json([
                'success' => false,
                'message' => 'خطا در ایجاد محصول: ' . $e->getMessage(),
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
            'currentInventory.warehouse',
            'inventoryBatches' => function ($query) {
                $query->where('remaining_quantity', '>', 0)
                    ->orderBy('received_date', 'asc');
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

        // موجودی در هر انبار
        $warehouseStock = $product->currentInventory->map(function ($inventory) {
            return [
                'warehouse_id' => $inventory->warehouse_id,
                'warehouse_name' => $inventory->warehouse->name ?? 'نامشخص',
                'quantity' => $inventory->quantity,
                'last_updated' => $inventory->last_stock_update,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $product,
            'stats' => $stats,
            'warehouse_stock' => $warehouseStock,
        ]);
    }

    /**
     * نمایش فرم ویرایش محصول
     */
    public function edit($id)
    {
        $product = Product::with(['category', 'supplier'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product,
            'categories' => Category::active()->get(),
            'suppliers' => Supplier::active()->get(),
        ]);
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
            'category_id' => 'nullable|exists:categories,id',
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

            $product->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'محصول با موفقیت بروزرسانی شد.',
                'data' => $product->load(['category', 'supplier']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($validated['image']) && $validated['image'] !== $product->image) {
                Storage::disk('public')->delete($validated['image']);
            }

            return response()->json([
                'success' => false,
                'message' => 'خطا در بروزرسانی محصول: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * حذف محصول
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // بررسی وجود موجودی
        if ($product->total_stock > 0) {
            return response()->json([
                'success' => false,
                'message' => 'امکان حذف محصول با موجودی موجود وجود ندارد. ابتدا موجودی را به صفر برسانید.',
            ], 422);
        }

        // بررسی وجود تراکنش‌های مرتبط
        if ($product->orderItems()->exists() || $product->proformaInvoiceItems()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'این محصول در سفارشات یا پیش‌فاکتورها استفاده شده و قابل حذف نیست.',
            ], 422);
        }

        DB::beginTransaction();

        try {
            // حذف تصویر
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'محصول با موفقیت حذف شد.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'خطا در حذف محصول: ' . $e->getMessage(),
            ], 500);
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

        return response()->json([
            'success' => true,
            'data' => $transactions,
        ]);
    }

    /**
     * دریافت بچ‌های موجود محصول
     */
    public function batches($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $warehouseId = $request->get('warehouse_id');

        $batches = $product->getAvailableBatches($warehouseId);

        return response()->json([
            'success' => true,
            'data' => $batches,
        ]);
    }

    /**
     * محاسبه قیمت تمام شده برای فروش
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
     * بررسی موجودی محصول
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
     * گزارش محصولات با موجودی کم
     */
    public function lowStock(Request $request)
    {
        $warehouseId = $request->get('warehouse_id');
        $products = $this->inventoryService->getLowStockProducts($warehouseId);

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * بازیابی محصول حذف شده
     */
    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if (!$product->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'این محصول حذف نشده است.',
            ], 422);
        }

        $product->restore();

        return response()->json([
            'success' => true,
            'message' => 'محصول با موفقیت بازیابی شد.',
            'data' => $product,
        ]);
    }
}
