<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    private $locations = ['انبار A', 'انبار B', 'انبار C', 'قفسه ۱', 'قفسه ۲', 'سردخانه'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $supplier = $request->get('supplier');
        $stockStatus = $request->get('stock_status');

        $products = Product::with('supplier')
            ->when($search, function ($query, $search) {
                return $query->search($search);
            })
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($supplier, function ($query, $supplier) {
                return $query->where('supplier_id', $supplier);
            })
            ->when($stockStatus, function ($query, $stockStatus) {
                if ($stockStatus === 'low') {
                    return $query->lowStock();
                } elseif ($stockStatus === 'out') {
                    return $query->where('stock_quantity', 0);
                } elseif ($stockStatus === 'inactive') {
                    return $query->where('is_active', false);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // آمار کلی
        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $lowStockProducts = Product::lowStock()->count();
        $outOfStockProducts = Product::where('stock_quantity', 0)->count();

        // فیلترها
        $categories = Product::distinct()->whereNotNull('category')->pluck('category');
        $suppliers = Supplier::all();

        return view('products.index', compact(
            'products',
            'search',
            'category',
            'supplier',
            'stockStatus',
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'categories',
            'suppliers'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $suppliers = Supplier::all();
        $categories = ['الکترونیکی', 'پوشاک', 'خواروبار', 'لوازم خانگی', 'کالای دیجیتال', 'سایر'];
        $units = ['عدد', 'کیلوگرم', 'گرم', 'لیتر', 'متر', 'کارتن', 'بسته'];
        $locations = $this->locations;

        return view('products.create', compact('suppliers', 'categories', 'units', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'unit' => 'required|string|max:50',
            'warehouse_id' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        DB::beginTransaction();

        try {
            // آپلود تصویر
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // مدیریت فیلد is_active
            $validated['is_active'] = $request->has('is_active');

            // ایجاد محصول
            $product = Product::create($validated);

            // ایجاد خودکار رکورد انبار
            Inventory::create([
                'product_id' => $product->id,
                'quantity' => $validated['stock_quantity'],
                'min_stock' => $validated['min_stock'],
                'max_stock' => $validated['min_stock'] * 3,
                'location' => $validated['warehouse_id'],
                'batch_number' => null,
                'expiry_date' => null,
                'cost_price' => $validated['cost_price'] ?? 0,
                'notes' => 'ایجاد خودکار از محصول - ' . now()->format('Y/m/d H:i')
            ]);

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'محصول و موجودی انبار با موفقیت ایجاد شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            // حذف تصویر در صورت خطا
            if (isset($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'خطا در ایجاد محصول: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $product = Product::with(['supplier', 'orderItems.order'])->findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $product = Product::with('inventory')->findOrFail($id);
        $suppliers = Supplier::all();
        $categories = ['الکترونیکی', 'پوشاک', 'خواروبار', 'لوازم خانگی', 'کالای دیجیتال', 'سایر'];
        $units = ['عدد', 'کیلوگرم', 'گرم', 'لیتر', 'متر', 'کارتن', 'بسته'];
        $locations = $this->locations;

        return view('products.edit', compact('product', 'suppliers', 'categories', 'units', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'unit' => 'required|string|max:50',
            'warehouse_id' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'supplier_id' => 'nullable|exists:suppliers,id',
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

            // مدیریت فیلد is_active
            $validated['is_active'] = $request->has('is_active');

            // بروزرسانی محصول
            $product->update($validated);

            // بروزرسانی انبار
            $inventory = Inventory::where('product_id', $product->id)->first();

            if ($inventory) {
                $inventory->update([
                    'quantity' => $validated['stock_quantity'],
                    'min_stock' => $validated['min_stock'],
                    'max_stock' => $validated['min_stock'] * 3,
                    'location' => $validated['warehouse_id'],
                    'cost_price' => $validated['cost_price'] ?? 0,
                    'notes' => 'بروزرسانی از محصول - ' . now()->format('Y/m/d H:i')
                ]);
            } else {
                // اگر رکورد انبار وجود نداشت، ایجاد کن
                Inventory::create([
                    'product_id' => $product->id,
                    'quantity' => $validated['stock_quantity'],
                    'min_stock' => $validated['min_stock'],
                    'max_stock' => $validated['min_stock'] * 3,
                    'location' => $validated['warehouse_id'],
                    'batch_number' => null,
                    'expiry_date' => null,
                    'cost_price' => $validated['cost_price'] ?? 0,
                    'notes' => 'ایجاد خودکار در حین ویرایش - ' . now()->format('Y/m/d H:i')
                ]);
            }

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'محصول و موجودی انبار با موفقیت بروزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'خطا در بروزرسانی محصول: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        DB::beginTransaction();

        try {
            // حذف تصویر
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // حذف رکوردهای انبار مرتبط
            Inventory::where('product_id', $product->id)->delete();

            // حذف محصول
            $product->delete();

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'محصول و موجودی انبار با موفقیت حذف شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'خطا در حذف محصول: ' . $e->getMessage());
        }
    }

    /**
     * تغییر وضعیت فعال/غیرفعال
     */
    public function toggleStatus(string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);

        $status = $product->is_active ? 'فعال' : 'غیرفعال';
        return redirect()->back()
            ->with('success', "وضعیت محصول به {$status} تغییر یافت.");
    }

    /**
     * به روزرسانی سریع موجودی
     */
    public function updateStock(Request $request, string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $product->update(['stock_quantity' => $request->stock_quantity]);

            // بروزرسانی انبار
            $inventory = Inventory::where('product_id', $product->id)->first();
            if ($inventory) {
                $inventory->update([
                    'quantity' => $request->stock_quantity,
                    'notes' => 'بروزرسانی سریع - ' . now()->format('Y/m/d H:i')
                ]);
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'موجودی محصول و انبار با موفقیت بروزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'خطا در بروزرسانی موجودی: ' . $e->getMessage());
        }
    }
}
