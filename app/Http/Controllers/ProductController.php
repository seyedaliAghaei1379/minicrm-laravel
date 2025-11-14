<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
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
        $this->middleware('auth');
    }

    /**
     * نمایش لیست محصولات
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'unit', 'currentInventories.warehouse']);

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // فیلتر براساس دسته‌بندی
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // فیلتر براساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر محصولات با موجودی کم
        if ($request->boolean('low_stock')) {
            $query->whereHas('currentInventories', function ($q) {
                $q->whereColumn('quantity', '<=', 'products.min_stock');
            });
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'name');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $products = $query->paginate($request->get('per_page', 15));

        return view('products.index', compact('products'));
    }

    /**
     * نمایش فرم ایجاد محصول
     */
    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        $units = Unit::where('status', 'active')->get();

        return view('products.create', compact('categories', 'units'));
    }

    /**
     * ذخیره محصول جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'is_service' => 'boolean',
            'track_inventory' => 'boolean',
            'allow_backorder' => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            // آپلود تصویر
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // تولید slug
            $validated['slug'] = Str::slug($validated['name']);

            // ایجاد محصول
            $product = Product::create($validated);

            DB::commit();

            return redirect()->route('products.show', $product)
                ->with('success', 'محصول با موفقیت ایجاد شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            // حذف تصویر در صورت خطا
            if (isset($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }

            return back()->withInput()
                ->with('error', 'خطا در ایجاد محصول: ' . $e->getMessage());
        }
    }

    /**
     * نمایش جزئیات محصول
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'unit',
            'currentInventories.warehouse',
            'inventoryBatches' => function ($query) {
                $query->where('remaining_quantity', '>', 0)
                    ->orderBy('received_date', 'asc');
            },
        ]);

        // دریافت تاریخچه تراکنش‌ها
        $transactions = $this->inventoryService->getProductTransactionHistory($product->id, null, 20);

        // محاسبه آمار
        $stats = [
            'total_stock' => $product->current_stock,
            'total_value' => $product->current_stock * $product->average_cost,
            'warehouses_count' => $product->currentInventories->count(),
            'batches_count' => $product->inventoryBatches->count(),
            'low_stock_alert' => $product->current_stock <= $product->min_stock,
        ];

        return view('products.show', compact('product', 'transactions', 'stats'));
    }

    /**
     * نمایش فرم ویرایش
     */
    public function edit(Product $product)
    {
        $categories = Category::where('status', 'active')->get();
        $units = Unit::where('status', 'active')->get();

        return view('products.edit', compact('product', 'categories', 'units'));
    }

    /**
     * به‌روزرسانی محصول
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'is_service' => 'boolean',
            'track_inventory' => 'boolean',
            'allow_backorder' => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            // مدیریت تصویر
            if ($request->hasFile('image')) {
                // حذف تصویر قبلی
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // به‌روزرسانی slug در صورت تغییر نام
            if ($product->name !== $validated['name']) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $product->update($validated);

            DB::commit();

            return redirect()->route('products.show', $product)
                ->with('success', 'محصول با موفقیت به‌روزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', 'خطا در به‌روزرسانی محصول: ' . $e->getMessage());
        }
    }

    /**
     * حذف محصول
     */
    public function destroy(Product $product)
    {
        // بررسی وجود موجودی
        if ($product->current_stock > 0) {
            return back()->with('error', 'امکان حذف محصول با موجودی غیر صفر وجود ندارد.');
        }

        // بررسی استفاده در سفارشات
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'این محصول در سفارشات استفاده شده و قابل حذف نیست.');
        }

        DB::beginTransaction();

        try {
            // حذف تصویر
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'محصول با موفقیت حذف شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در حذف محصول: ' . $e->getMessage());
        }
    }

    /**
     * نمایش موجودی محصول در انبارها
     */
    public function inventory(Product $product)
    {
        $inventories = $product->currentInventories()
            ->with('warehouse')
            ->get();

        $batches = $product->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->with('warehouse')
            ->orderBy('received_date', 'asc')
            ->get();

        return view('products.inventory', compact('product', 'inventories', 'batches'));
    }

    /**
     * نمایش تاریخچه تراکنش‌های محصول
     */
    public function transactions(Product $product, Request $request)
    {
        $warehouseId = $request->get('warehouse_id');
        $limit = $request->get('limit', 50);

        $transactions = $this->inventoryService->getProductTransactionHistory(
            $product->id,
            $warehouseId,
            $limit
        );

        return view('products.transactions', compact('product', 'transactions'));
    }

    /**
     * تنظیم قیمت محصول
     */
    public function updatePricing(Request $request, Product $product)
    {
        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
        ]);

        $product->update($validated);

        return back()->with('success', 'قیمت‌گذاری محصول به‌روزرسانی شد.');
    }

    /**
     * تنظیم تصویر محصول
     */
    public function updateImage(Request $request, Product $product)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // حذف تصویر قبلی
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // ذخیره تصویر جدید
            $path = $request->file('image')->store('products', 'public');
            $product->update(['image' => $path]);

            DB::commit();

            return back()->with('success', 'تصویر محصول به‌روزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در به‌روزرسانی تصویر: ' . $e->getMessage());
        }
    }

    /**
     * حذف تصویر محصول
     */
    public function deleteImage(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $product->update(['image' => null]);

            return back()->with('success', 'تصویر محصول حذف شد.');
        }

        return back()->with('error', 'این محصول تصویری ندارد.');
    }

    /**
     * دریافت لیست محصولات با موجودی کم
     */
    public function lowStock(Request $request)
    {
        $warehouseId = $request->get('warehouse_id');
        $products = $this->inventoryService->getLowStockProducts($warehouseId);

        return view('products.low-stock', compact('products'));
    }

    /**
     * Export محصولات به Excel/CSV
     */
    public function export(Request $request)
    {
        // این متد بعداً با استفاده از Laravel Excel پیاده‌سازی می‌شود
        // فعلاً یک placeholder است

        return back()->with('info', 'قابلیت Export به زودی اضافه می‌شود.');
    }

    /**
     * Import محصولات از Excel/CSV
     */
    public function import(Request $request)
    {
        // این متد بعداً با استفاده از Laravel Excel پیاده‌سازی می‌شود
        // فعلاً یک placeholder است

        return back()->with('info', 'قابلیت Import به زودی اضافه می‌شود.');
    }

    /**
     * دریافت اطلاعات محصول به صورت JSON (برای API)
     */
    public function getProductInfo(Request $request)
    {
        $product = Product::where('sku', $request->sku)
            ->orWhere('barcode', $request->barcode)
            ->with(['category', 'unit', 'currentInventories'])
            ->first();

        if (!$product) {
            return response()->json(['error' => 'محصول یافت نشد'], 404);
        }

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'barcode' => $product->barcode,
            'price' => $product->price,
            'cost' => $product->cost,
            'current_stock' => $product->current_stock,
            'unit' => $product->unit->name,
            'category' => $product->category->name,
            'image_url' => $product->image_url,
        ]);
    }

    /**
     * جستجوی محصولات (Autocomplete)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $products = Product::where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('sku', 'like', "%{$query}%")
                    ->orWhere('barcode', 'like', "%{$query}%");
            })
            ->with('unit')
            ->limit(10)
            ->get(['id', 'name', 'sku', 'barcode', 'price', 'unit_id']);

        return response()->json($products);
    }

    /**
     * بررسی موجودی محصول در انبار مشخص
     */
    public function checkAvailability(Request $request, Product $product)
    {
        $warehouseId = $request->get('warehouse_id');
        $quantity = $request->get('quantity', 1);

        $isAvailable = $product->isAvailable($quantity, $warehouseId);
        $currentStock = $product->getWarehouseStock($warehouseId);

        return response()->json([
            'available' => $isAvailable,
            'current_stock' => $currentStock,
            'requested_quantity' => $quantity,
        ]);
    }
}
