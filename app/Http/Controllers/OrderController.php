<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\OrderService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $orderService;
    protected $inventoryService;

    public function __construct(OrderService $orderService, InventoryService $inventoryService)
    {
        $this->orderService = $orderService;
        $this->inventoryService = $inventoryService;
//        $this->middleware('auth');
    }

    /**
     * نمایش لیست سفارشات
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'warehouse', 'creator']);

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        // فیلتر براساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر براساس مشتری
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // فیلتر براساس انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // فیلتر براساس تاریخ
        if ($request->filled('date_from')) {
            $query->where('ordered_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('ordered_at', '<=', $request->date_to);
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'ordered_at');
        $sortDir = $request->get('sort_dir', 'desc');

        // اعتبارسنجی ستون مرتب‌سازی
        $allowedSorts = ['ordered_at', 'order_number', 'total_amount', 'status', 'created_at'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'ordered_at';
        }

        $query->orderBy($sortBy, $sortDir);


        $orders = $query->paginate($request->get('per_page', 15));

        // آمار کلی
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'confirmed_orders' => Order::where('status', 'confirmed')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'completed_orders' => Order::where('status', 'delivered')->count(), // اصلاح شد
            'total_revenue' => Order::whereIn('status', ['shipped', 'delivered']) // اصلاح شد
            ->sum('final_price'), // اصلاح شد
        ];

        return view('orders.index', compact('orders', 'stats'));
    }


    /**
     * نمایش فرم ایجاد سفارش جدید
     */
    public function create(Request $request)
    {
        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 'active')
//            ->where('is_trackable', true) // Changed from 'track_inventory'
//            ->with('unit')
            ->orderBy('name')
            ->get();

        // اگر مشتری از قبل انتخاب شده
        $selectedCustomer = null;
        if ($request->filled('customer_id')) {
            $selectedCustomer = Customer::find($request->customer_id);
        }

        return view('orders.create', compact('customers', 'warehouses', 'products', 'selectedCustomer'));
    }

    /**
     * ذخیره سفارش جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'shipping_address' => 'nullable|string',
            'discount_type' => 'nullable|in:fixed,percentage',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',

            // آیتم‌های سفارش
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_type' => 'nullable|in:fixed,percentage',
            'items.*.discount_value' => 'nullable|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::beginTransaction();

        try {
            // ایجاد سفارش با استفاده از OrderService
            $order = $this->orderService->createOrder($validated);

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', "سفارش با شماره {$order->order_number} با موفقیت ایجاد شد.");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', 'خطا در ایجاد سفارش: ' . $e->getMessage());
        }
    }

    /**
     * نمایش جزئیات سفارش
     */
    public function show(Order $order)
    {
        $order->load([
            'customer',
            'warehouse',
            'user',
            'items.product.unit',
            'payments',
        ]);

        // محاسبه اطلاعات پرداخت
        $paymentInfo = [
            'total_paid' => $order->payments()->where('status', 'completed')->sum('amount'),
            'remaining' => $order->total_amount - $order->payments()->where('status', 'completed')->sum('amount'),
            'payment_status' => $this->getPaymentStatus($order),
        ];

        return view('orders.show', compact('order', 'paymentInfo'));
    }

    /**
     * نمایش فرم ویرایش سفارش
     */
    public function edit(Order $order)
    {
        // فقط سفارشات با وضعیت draft یا pending قابل ویرایش هستند
        if (!in_array($order->status, ['draft', 'pending'])) {
            return back()->with('error', 'این سفارش قابل ویرایش نیست.');
        }

        $order->load('items.product');

        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('status', 'active')
            ->orderBy('name')
            ->get();


        $products = Product::where('status', 'active')
            ->where('is_trackable', true) // Changed from 'track_inventory'
            ->with('unit')
            ->orderBy('name')
            ->get();

        return view('orders.edit', compact('order', 'customers', 'warehouses', 'products'));
    }

    /**
     * به‌روزرسانی سفارش
     */
    public function update(Request $request, Order $order)
    {
        // بررسی امکان ویرایش
        if (!in_array($order->status, ['draft', 'pending'])) {
            return back()->with('error', 'این سفارش قابل ویرایش نیست.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'shipping_address' => 'nullable|string',
            'discount_type' => 'nullable|in:fixed,percentage',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',

            // آیتم‌های سفارش
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_type' => 'nullable|in:fixed,percentage',
            'items.*.discount_value' => 'nullable|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::beginTransaction();

        try {
            // حذف آیتم‌های قبلی
            $order->items()->delete();

            // به‌روزرسانی سفارش
            $order = $this->orderService->updateOrder($order, $validated);

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت به‌روزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', 'خطا در به‌روزرسانی سفارش: ' . $e->getMessage());
        }
    }

    /**
     * حذف سفارش
     */
    public function destroy(Order $order)
    {
        // فقط سفارشات draft و cancelled قابل حذف هستند
        if (!in_array($order->status, ['draft', 'cancelled'])) {
            return back()->with('error', 'فقط سفارشات پیش‌نویس یا لغو شده قابل حذف هستند.');
        }

        DB::beginTransaction();

        try {
            $order->items()->delete();
            $order->delete();

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'سفارش با موفقیت حذف شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در حذف سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تایید سفارش (بررسی موجودی)
     */
    public function confirm(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار قابل تایید هستند.');
        }

        DB::beginTransaction();

        try {
            $confirmed = $this->orderService->confirmOrder($order);

            if (!$confirmed) {
                DB::rollBack();
                return back()->with('error', 'موجودی کافی برای تایید سفارش وجود ندارد.');
            }

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت تایید شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در تایید سفارش: ' . $e->getMessage());
        }
    }

    /**
     * پردازش سفارش (کاهش موجودی)
     */
    public function process(Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->with('error', 'فقط سفارشات تایید شده قابل پردازش هستند.');
        }

        DB::beginTransaction();

        try {
            $processed = $this->orderService->processOrder($order);

            if (!$processed) {
                DB::rollBack();
                return back()->with('error', 'خطا در پردازش سفارش. موجودی کافی نیست.');
            }

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت پردازش شد و موجودی کاهش یافت.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در پردازش سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تکمیل سفارش
     */
    public function complete(Order $order)
    {
        if ($order->status !== 'processing') {
            return back()->with('error', 'فقط سفارشات در حال پردازش قابل تکمیل هستند.');
        }

        try {
            $this->orderService->completeOrder($order);

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت تکمیل شد.');

        } catch (\Exception $e) {
            return back()->with('error', 'خطا در تکمیل سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تحویل سفارش
     */
    public function deliver(Order $order)
    {
        if (!in_array($order->status, ['completed', 'processing'])) {
            return back()->with('error', 'این سفارش قابل تحویل نیست.');
        }

        $validated = request()->validate([
            'delivery_date' => 'required|date',
            'delivery_notes' => 'nullable|string',
        ]);

        try {
            $this->orderService->deliverOrder($order, $validated);

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت تحویل داده شد.');

        } catch (\Exception $e) {
            return back()->with('error', 'خطا در ثبت تحویل: ' . $e->getMessage());
        }
    }

    /**
     * لغو سفارش
     */
    public function cancel(Request $request, Order $order)
    {
        if (in_array($order->status, ['completed', 'delivered', 'cancelled'])) {
            return back()->with('error', 'این سفارش قابل لغو نیست.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $cancelled = $this->orderService->cancelOrder($order, $validated['cancellation_reason']);

            if (!$cancelled) {
                DB::rollBack();
                return back()->with('error', 'خطا در لغو سفارش.');
            }

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت لغو شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در لغو سفارش: ' . $e->getMessage());
        }
    }

    /**
     * چاپ فاکتور سفارش
     */
    public function printInvoice(Order $order)
    {
        $order->load([
            'customer',
            'warehouse',
            'items.product.unit',
        ]);

        return view('orders.invoice', compact('order'));
    }

    /**
     * دانلود PDF فاکتور
     */
    public function downloadInvoice(Order $order)
    {
        // این متد بعداً با استفاده از کتابخانه PDF پیاده‌سازی می‌شود
        // فعلاً فقط یک placeholder است

        return back()->with('info', 'قابلیت دانلود PDF به زودی اضافه می‌شود.');
    }

    /**
     * نمایش صورتحساب سفارش
     */
    public function billing(Order $order)
    {
        $order->load(['customer', 'payments']);

        $paymentInfo = [
            'total_amount' => $order->total_amount,
            'total_paid' => $order->payments()->where('status', 'completed')->sum('amount'),
            'remaining' => $order->total_amount - $order->payments()->where('status', 'completed')->sum('amount'),
            'payment_status' => $this->getPaymentStatus($order),
        ];

        return view('orders.billing', compact('order', 'paymentInfo'));
    }

    /**
     * ثبت پرداخت برای سفارش
     */
    public function addPayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,transfer,check,other',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $payment = $order->payments()->create([
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => $validated['payment_date'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'completed',
                'user_id' => Auth::id(),
            ]);

            // به‌روزرسانی وضعیت پرداخت سفارش
            $totalPaid = $order->payments()->where('status', 'completed')->sum('amount');

            if ($totalPaid >= $order->total_amount) {
                $order->update(['payment_status' => 'paid']);
            } elseif ($totalPaid > 0) {
                $order->update(['payment_status' => 'partial']);
            }

            DB::commit();

            return back()->with('success', 'پرداخت با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', 'خطا در ثبت پرداخت: ' . $e->getMessage());
        }
    }

    /**
     * گزارش سود سفارش
     */
    public function profitReport(Order $order)
    {
        if (!in_array($order->status, ['completed', 'delivered'])) {
            return back()->with('error', 'گزارش سود فقط برای سفارشات تکمیل شده در دسترس است.');
        }

        $order->load('items.product');

        $profitData = [
            'total_cost' => $order->total_cost,
            'total_revenue' => $order->total_amount,
            'gross_profit' => $order->gross_profit,
            'profit_margin' => $order->profit_margin,
            'items' => $order->items->map(function ($item) {
                return [
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->unit_cost,
                    'unit_price' => $item->unit_price,
                    'total_cost' => $item->total_cost,
                    'subtotal' => $item->subtotal,
                    'profit' => $item->subtotal - $item->total_cost,
                    'profit_margin' => $item->subtotal > 0
                        ? (($item->subtotal - $item->total_cost) / $item->subtotal) * 100
                        : 0,
                ];
            }),
        ];

        return view('orders.profit-report', compact('order', 'profitData'));
    }

    /**
     * بررسی موجودی برای سفارش
     */
    public function checkStock(Order $order)
    {
        $stockStatus = [];

        foreach ($order->items as $item) {
            $available = $item->product->isAvailable($item->quantity, $order->warehouse_id);
            $currentStock = $item->product->getWarehouseStock($order->warehouse_id);

            $stockStatus[] = [
                'product' => $item->product,
                'required' => $item->quantity,
                'available' => $currentStock,
                'is_sufficient' => $available,
                'shortage' => max(0, $item->quantity - $currentStock),
            ];
        }

        return view('orders.stock-check', compact('order', 'stockStatus'));
    }

    /**
     * کلون (کپی) سفارش
     */
    public function duplicate(Order $order)
    {
        DB::beginTransaction();

        try {
            $newOrder = $order->replicate();
            $newOrder->order_number = Order::generateOrderNumber();
            $newOrder->order_date = now();
            $newOrder->status = 'draft';
            $newOrder->payment_status = 'unpaid';
            $newOrder->user_id = Auth::id();
            $newOrder->save();

            // کپی آیتم‌ها
            foreach ($order->items as $item) {
                $newItem = $item->replicate();
                $newItem->order_id = $newOrder->id;
                $newItem->save();
            }

            // محاسبه مجدد مبالغ
            $this->orderService->recalculateOrderTotals($newOrder);

            DB::commit();

            return redirect()->route('orders.edit', $newOrder)
                ->with('success', 'سفارش با موفقیت کپی شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در کپی سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تاریخچه تغییرات سفارش
     */
    public function history(Order $order)
    {
        $history = $order->auditLogs()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('orders.history', compact('order', 'history'));
    }

    /**
     * Export سفارشات
     */
    public function export(Request $request)
    {
        // این متد بعداً با استفاده از Laravel Excel پیاده‌سازی می‌شود

        return back()->with('info', 'قابلیت Export به زودی اضافه می‌شود.');
    }

    /**
     * دریافت وضعیت پرداخت سفارش
     */
    protected function getPaymentStatus(Order $order)
    {
        $totalPaid = $order->payments()->where('status', 'completed')->sum('amount');

        if ($totalPaid >= $order->total_amount) {
            return 'paid';
        } elseif ($totalPaid > 0) {
            return 'partial';
        }

        return 'unpaid';
    }

    /**
     * API: دریافت اطلاعات سفارش (JSON)
     */
    public function getOrderInfo(Request $request)
    {
        $order = Order::where('order_number', $request->order_number)
            ->with(['customer', 'items.product', 'warehouse'])
            ->first();

        if (!$order) {
            return response()->json(['error' => 'سفارش یافت نشد'], 404);
        }

        return response()->json($order);
    }

    /**
     * API: جستجوی سفارشات (Autocomplete)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $orders = Order::where('order_number', 'like', "%{$query}%")
            ->orWhereHas('customer', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->with('customer')
            ->limit(10)
            ->get(['id', 'order_number', 'customer_id', 'status', 'total_amount']);

        return response()->json($orders);
    }
}
