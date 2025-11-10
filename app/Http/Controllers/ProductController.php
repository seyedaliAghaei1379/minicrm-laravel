<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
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

        return view('products.create', compact('suppliers', 'categories', 'units'));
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
            'is_active' => 'boolean',
            'notes' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        // آپلود تصویر
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'محصول با موفقیت ایجاد شد.');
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
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all();
        $categories = ['الکترونیکی', 'پوشاک', 'خواروبار', 'لوازم خانگی', 'کالای دیجیتال', 'سایر'];
        $units = ['عدد', 'کیلوگرم', 'گرم', 'لیتر', 'متر', 'کارتن', 'بسته'];

        return view('products.edit', compact('product', 'suppliers', 'categories', 'units'));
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
            'is_active' => 'boolean',
            'notes' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        // آپلود تصویر جدید
        if ($request->hasFile('image')) {
            // حذف تصویر قبلی
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'محصول با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        // حذف تصویر
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'محصول با موفقیت حذف شد.');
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

        $product->update(['stock_quantity' => $request->stock_quantity]);

        return redirect()->back()
            ->with('success', 'موجودی محصول با موفقیت بروزرسانی شد.');
    }
}
