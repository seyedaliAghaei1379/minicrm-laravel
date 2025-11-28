<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    /**
     * لیست دسته‌بندی‌ها
     */
    public function index(Request $request)
    {
        $query = ProductCategory::with(['parent', 'creator'])
            ->withCount('products');

        // فیلتر بر اساس وضعیت
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // فیلتر بر اساس والد
        if ($request->has('parent_id')) {
            if ($request->parent_id === 'null') {
                $query->parents();
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        // جستجو
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->ordered()->paginate(20);

        return view('categories.index', compact('categories'));
    }

    /**
     * نمایش فرم ایجاد
     */
    public function create()
    {
        $parentCategories = ProductCategory::parents()->active()->ordered()->get();
        return view('categories.create', compact('parentCategories'));
    }

    /**
     * ذخیره دسته جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:product_categories,slug',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:product_categories,id',
            'icon' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['created_by'] = auth()->id();

        $category = ProductCategory::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    /**
     * نمایش جزئیات دسته
     */
    public function show(ProductCategory $category)
    {
        $category->load(['parent', 'children', 'products' => function ($query) {
            $query->active()->take(10);
        }]);

        return view('categories.show', compact('category'));
    }

    /**
     * نمایش فرم ویرایش
     */
    public function edit(ProductCategory $category)
    {
        $parentCategories = ProductCategory::parents()
            ->active()
            ->where('id', '!=', $category->id)
            ->ordered()
            ->get();

        return view('categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * به‌روزرسانی دسته
     */
    public function update(Request $request, ProductCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:product_categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:product_categories,id',
            'icon' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // جلوگیری از انتخاب خود یا فرزندانش به عنوان والد
        if (isset($validated['parent_id'])) {
            $descendantIds = $category->getDescendantIds();
            if ($validated['parent_id'] == $category->id || in_array($validated['parent_id'], $descendantIds)) {
                return back()->withErrors(['parent_id' => 'نمی‌توانید این دسته را به عنوان والد انتخاب کنید.']);
            }
        }

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'دسته‌بندی با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف دسته
     */
    public function destroy(ProductCategory $category)
    {
        // بررسی وجود محصول در دسته
        if ($category->products()->exists()) {
            return back()->withErrors(['error' => 'این دسته دارای محصول است و قابل حذف نیست.']);
        }

        // بررسی وجود زیردسته
        if ($category->children()->exists()) {
            return back()->withErrors(['error' => 'این دسته دارای زیردسته است و قابل حذف نیست.']);
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }

    /**
     * دریافت دسته‌ها به صورت درختی (API)
     */
    public function tree()
    {
        $categories = ProductCategory::with('allChildren')
            ->parents()
            ->active()
            ->ordered()
            ->get();

        return response()->json($categories);
    }

    /**
     * تغییر وضعیت دسته
     */
    public function toggleStatus(ProductCategory $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'وضعیت دسته‌بندی تغییر یافت.');
    }

    // در ProductCategoryController
    /**
     * نمایش محصولات یک دسته‌بندی
     */
    public function products(ProductCategory $category, Request $request)
    {
        $query = $category->products()
            ->with(['supplier', 'category'])
            ->withCount('orders');

        // فیلترها
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->has('stock_status')) {
            $query->where('stock_status', $request->stock_status);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('is_trackable')) {
            $query->where('is_trackable', $request->is_trackable);
        }

        $products = $query->paginate($request->per_page ?? 15);

        // آمارها
        $activeProductsCount = $category->products()->active()->count();
        $lowStockCount = $category->products()->lowStock()->count();
        $totalInventoryValue = $category->products->sum('inventory_value');

        return view('categories.products', compact(
            'category',
            'products',
            'activeProductsCount',
            'lowStockCount',
            'totalInventoryValue'
        ));
    }
}
