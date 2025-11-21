<?php
//
//namespace App\Http\Controllers;
//
//use App\Models\Inventory;
//use App\Models\Product;
//use Illuminate\Http\Request;
//use Illuminate\View\View;
//use Illuminate\Http\RedirectResponse;
//use App\Helpers\DateHelper;
//
//class InventoryController extends Controller
//{
//    /**
//     * Display a listing of the resource.
//     */
//    public function index(Request $request): View
//    {
//        $search = $request->get('search');
//        $location = $request->get('location');
//        $stockStatus = $request->get('stock_status');
//
//        $inventories = Inventory::with('product')
//            ->when($search, function ($query, $search) {
//                return $query->whereHas('product', function ($q) use ($search) {
//                    $q->where('name', 'like', "%{$search}%")
//                        ->orWhere('sku', 'like', "%{$search}%");
//                })->orWhere('batch_number', 'like', "%{$search}%");
//            })
//            ->when($location, function ($query, $location) {
//                return $query->where('location', $location);
//            })
//            ->when($stockStatus, function ($query, $stockStatus) {
//                if ($stockStatus === 'low') {
//                    return $query->whereRaw('quantity <= min_stock');
//                } elseif ($stockStatus === 'high') {
//                    return $query->whereRaw('quantity >= max_stock');
//                } elseif ($stockStatus === 'normal') {
//                    return $query->whereRaw('quantity > min_stock AND quantity < max_stock');
//                } elseif ($stockStatus === 'expired') {
//                    return $query->where('expiry_date', '<', now());
//                } elseif ($stockStatus === 'near_expiry') {
//                    return $query->whereBetween('expiry_date', [now(), now()->addDays(30)]);
//                }
//            })
//            ->orderBy('quantity')
//            ->paginate(15);
//
//        // آمار کلی
//        $totalProducts = Inventory::count();
//        $lowStockCount = Inventory::whereRaw('quantity <= min_stock')->count();
//        $expiredCount = Inventory::where('expiry_date', '<', now())->count();
//
//        // مکان‌های منحصربه‌فرد
//        $locations = Inventory::distinct()->whereNotNull('location')->pluck('location');
//
//        return view('inventories.index', compact(
//            'inventories',
//            'search',
//            'location',
//            'stockStatus',
//            'totalProducts',
//            'lowStockCount',
//            'expiredCount',
//            'locations'
//        ));
//    }
//
//    /**
//     * Show the form for creating a new resource.
//     */
//    public function create(): View
//    {
//        $products = Product::whereDoesntHave('inventories')->get();
//        $locations = ['انبار A', 'انبار B', 'انبار C', 'قفسه ۱', 'قفسه ۲', 'سردخانه'];
//
//        return view('inventories.create', compact('products', 'locations'));
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     */
//    public function store(Request $request): RedirectResponse
//    {
//        $validated = $request->validate([
//            'product_id' => 'required|exists:products,id|unique:inventories,product_id',
//            'quantity' => 'required|integer|min:0',
//            'min_stock' => 'required|integer|min:0',
//            'max_stock' => 'required|integer|min:0|gt:min_stock',
//            'location' => 'required|string|max:255',
//            'batch_number' => 'nullable|string|max:255',
//            'expiry_date' => 'nullable|string',
//            'cost_price' => 'nullable|numeric|min:0',
//            'notes' => 'nullable|string|max:1000',
//        ]);
//
//        // تبدیل تاریخ شمسی به میلادی
//        if (!empty($validated['expiry_date'])) {
//            $gregorian = DateHelper::toGregorian($validated['expiry_date']);
//            $validated['expiry_date'] = $gregorian ? $gregorian->format('Y-m-d') : null;
//        }
//
//        Inventory::create($validated);
//
//        // به روزرسانی موجودی محصول
//        $product = Product::find($validated['product_id']);
//        $product->update(['stock_quantity' => $validated['quantity']]);
//
//        return redirect()->route('inventories.index')
//            ->with('success', 'موجودی انبار با موفقیت ثبت شد.');
//    }
//
//    /**
//     * Display the specified resource.
//     */
//    public function show(string $id): View
//    {
//        $inventory = Inventory::with('product')->findOrFail($id);
//        return view('inventories.show', compact('inventory'));
//    }
//
//    /**
//     * Show the form for editing the specified resource.
//     */
//    public function edit(string $id): View
//    {
//        $inventory = Inventory::with('product')->findOrFail($id);
//        $locations = ['انبار A', 'انبار B', 'انبار C', 'قفسه ۱', 'قفسه ۲', 'سردخانه'];
//
//        return view('inventories.edit', compact('inventory', 'locations'));
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(Request $request, string $id): RedirectResponse
//    {
//        $inventory = Inventory::findOrFail($id);
//
//        $validated = $request->validate([
//            'quantity' => 'required|integer|min:0',
//            'min_stock' => 'required|integer|min:0',
//            'max_stock' => 'required|integer|min:0|gt:min_stock',
//            'location' => 'required|string|max:255',
//            'batch_number' => 'nullable|string|max:255',
//            'expiry_date' => 'nullable|string',
//            'cost_price' => 'nullable|numeric|min:0',
//            'notes' => 'nullable|string|max:1000',
//        ]);
//
//        // تبدیل تاریخ شمسی به میلادی
//        if (!empty($validated['expiry_date'])) {
//            $gregorian = DateHelper::toGregorian($validated['expiry_date']);
//            $validated['expiry_date'] = $gregorian ? $gregorian->format('Y-m-d') : $inventory->expiry_date;
//        }
//
//        $inventory->update($validated);
//
//        // به روزرسانی موجودی محصول
//        $inventory->product->update(['stock_quantity' => $validated['quantity']]);
//
//        return redirect()->route('inventories.index')
//            ->with('success', 'موجودی انبار با موفقیت بروزرسانی شد.');
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy(string $id): RedirectResponse
//    {
//        $inventory = Inventory::findOrFail($id);
//        $product = $inventory->product;
//
//        $inventory->delete();
//
//        // صفر کردن موجودی محصول
//        $product->update(['stock_quantity' => 0]);
//
//        return redirect()->route('inventories.index')
//            ->with('success', 'رکورد انبار با موفقیت حذف شد.');
//    }
//
//    /**
//     * افزایش موجودی
//     */
//    public function increaseStock(Request $request, string $id): RedirectResponse
//    {
//        $inventory = Inventory::findOrFail($id);
//
//        $request->validate([
//            'quantity' => 'required|integer|min:1',
//        ]);
//
//        $inventory->increment('quantity', $request->quantity);
//        $inventory->product->increment('stock_quantity', $request->quantity);
//
//        return redirect()->back()
//            ->with('success', "موجودی {$request->quantity} عدد افزایش یافت.");
//    }
//
//    /**
//     * کاهش موجودی
//     */
//    public function decreaseStock(Request $request, string $id): RedirectResponse
//    {
//        $inventory = Inventory::findOrFail($id);
//
//        $request->validate([
//            'quantity' => "required|integer|min:1|max:{$inventory->quantity}",
//        ]);
//
//        $inventory->decrement('quantity', $request->quantity);
//        $inventory->product->decrement('stock_quantity', $request->quantity);
//
//        return redirect()->back()
//            ->with('success', "موجودی {$request->quantity} عدد کاهش یافت.");
//    }
//}
