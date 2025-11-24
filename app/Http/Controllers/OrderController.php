<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\OrderService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected $orderService;
    protected $inventoryService;

    public function __construct(OrderService $orderService, InventoryService $inventoryService)
    {
        $this->orderService = $orderService;
        $this->inventoryService = $inventoryService;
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
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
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
        $allowedSorts = ['ordered_at', 'order_number', 'final_price', 'status', 'created_at'];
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
            'completed_orders' => Order::where('status', 'delivered')->count(),
            'total_revenue' => Order::whereIn('status', ['shipped', 'delivered'])->sum('final_price'),
        ];

        $customers = Customer::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();

        return view('orders.index', compact('orders', 'stats', 'customers', 'warehouses'));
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
            'payment_method' => 'nullable|string|max:50',
            'shipping_address' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'customer_notes' => 'nullable|string',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // ایجاد سفارش
            $order = new Order();
            $order->order_number = Order::generateOrderNumber();
            $order->customer_id = $validated['customer_id'];
            $order->warehouse_id = $validated['warehouse_id'];
            $order->ordered_at = now();
            $order->status = 'pending';
            $order->payment_status = 'pending';
            $order->payment_method = $validated['payment_method'] ?? null;
            $order->shipping_address = $validated['shipping_address'] ?? null;
            $order->billing_address = $validated['billing_address'] ?? null;
            $order->notes = $validated['notes'] ?? null;
            $order->customer_notes = $validated['customer_notes'] ?? null;
            $order->created_by = auth()->id();

            // محاسبه subtotal از آیتم‌ها
            $subtotal = 0;
            foreach ($validated['items'] as $itemData) {
                $subtotal += $itemData['quantity'] * $itemData['unit_price'];
            }

            $order->subtotal = $subtotal;
            $order->total_price = $subtotal;
            $order->discount = $validated['discount'] ?? 0;
            $order->tax = $validated['tax'] ?? 0;
            $order->shipping_cost = $validated['shipping_cost'] ?? 0;

            // محاسبه مبلغ نهایی
            $order->final_price = $subtotal - $order->discount + $order->tax + $order->shipping_cost;

            $order->save();

            // ایجاد آیتم‌های سفارش
            foreach ($validated['items'] as $itemData) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $itemData['product_id'];
                $orderItem->quantity = $itemData['quantity'];
                $orderItem->unit_price = $itemData['unit_price'];
                $orderItem->total_price = $itemData['quantity'] * $itemData['unit_price'];

                // محاسبه قیمت تمام شده
                $product = Product::find($itemData['product_id']);
                if ($product) {
                    $orderItem->cost_price = $product->average_cost ?? 0;
                    $orderItem->total_cost = $itemData['quantity'] * ($product->average_cost ?? 0);
                    $orderItem->profit = $orderItem->total_price - $orderItem->total_cost;
                    $orderItem->profit_margin = $orderItem->total_price > 0
                        ? ($orderItem->profit / $orderItem->total_price) * 100
                        : 0;
                }

                $orderItem->save();
            }

            // محاسبه مجدد سود کل سفارش
            $order->total_cost = $order->items->sum('total_cost');
            $order->gross_profit = $order->final_price - $order->total_cost;
            $order->profit_margin = $order->final_price > 0
                ? ($order->gross_profit / $order->final_price) * 100
                : 0;
            $order->save();

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', "سفارش با شماره {$order->order_number} با موفقیت ایجاد شد.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating order: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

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
            'creator',
            'items.product'
        ]);

        return view('orders.show', compact('order'));
    }

    /**
     * نمایش فرم ویرایش سفارش
     */
    public function edit(Order $order)
    {
        // فقط سفارشات با وضعیت pending قابل ویرایش هستند
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار تایید قابل ویرایش هستند.');
        }

        $order->load('items.product');

        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 'active')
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
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار تایید قابل ویرایش هستند.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'payment_method' => 'nullable|string|max:50',
            'shipping_address' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'customer_notes' => 'nullable|string',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // حذف آیتم‌های قبلی
            $order->items()->delete();

            // به‌روزرسانی اطلاعات سفارش
            $order->customer_id = $validated['customer_id'];
            $order->warehouse_id = $validated['warehouse_id'];
            $order->payment_method = $validated['payment_method'] ?? null;
            $order->shipping_address = $validated['shipping_address'] ?? null;
            $order->billing_address = $validated['billing_address'] ?? null;
            $order->notes = $validated['notes'] ?? null;
            $order->customer_notes = $validated['customer_notes'] ?? null;
            $order->discount = $validated['discount'] ?? 0;
            $order->tax = $validated['tax'] ?? 0;
            $order->shipping_cost = $validated['shipping_cost'] ?? 0;

            // محاسبه subtotal از آیتم‌های جدید
            $subtotal = 0;
            foreach ($validated['items'] as $itemData) {
                $subtotal += $itemData['quantity'] * $itemData['unit_price'];
            }

            $order->subtotal = $subtotal;
            $order->total_price = $subtotal;
            $order->final_price = $subtotal - $order->discount + $order->tax + $order->shipping_cost;

            $order->save();

            // ایجاد آیتم‌های جدید
            foreach ($validated['items'] as $itemData) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $itemData['product_id'];
                $orderItem->quantity = $itemData['quantity'];
                $orderItem->unit_price = $itemData['unit_price'];
                $orderItem->total_price = $itemData['quantity'] * $itemData['unit_price'];

                // محاسبه قیمت تمام شده
                $product = Product::find($itemData['product_id']);
                if ($product) {
                    $orderItem->cost_price = $product->average_cost ?? 0;
                    $orderItem->total_cost = $itemData['quantity'] * ($product->average_cost ?? 0);
                    $orderItem->profit = $orderItem->total_price - $orderItem->total_cost;
                    $orderItem->profit_margin = $orderItem->total_price > 0
                        ? ($orderItem->profit / $orderItem->total_price) * 100
                        : 0;
                }

                $orderItem->save();
            }

            // محاسبه مجدد سود کل سفارش
            $order->total_cost = $order->items->sum('total_cost');
            $order->gross_profit = $order->final_price - $order->total_cost;
            $order->profit_margin = $order->final_price > 0
                ? ($order->gross_profit / $order->final_price) * 100
                : 0;
            $order->save();

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت به‌روزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating order: ' . $e->getMessage());

            return back()->withInput()
                ->with('error', 'خطا در به‌روزرسانی سفارش: ' . $e->getMessage());
        }
    }

    /**
     * حذف سفارش
     */
    public function destroy(Order $order)
    {
        // فقط سفارشات pending قابل حذف هستند
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار تایید قابل حذف هستند.');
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
            Log::error('Error deleting order: ' . $e->getMessage());

            return back()->with('error', 'خطا در حذف سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تایید سفارش
     */
    public function confirm(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار قابل تایید هستند.');
        }

        try {
            $order->status = 'confirmed';
            $order->save();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت تایید شد.');

        } catch (\Exception $e) {
            Log::error('Error confirming order: ' . $e->getMessage());
            return back()->with('error', 'خطا در تایید سفارش: ' . $e->getMessage());
        }
    }

    /**
     * پردازش سفارش
     */
    public function process(Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->with('error', 'فقط سفارشات تایید شده قابل پردازش هستند.');
        }

        try {
            $order->status = 'processing';
            $order->save();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش در حال پردازش است.');

        } catch (\Exception $e) {
            Log::error('Error processing order: ' . $e->getMessage());
            return back()->with('error', 'خطا در پردازش سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تحویل سفارش
     */
    public function deliver(Order $order)
    {
        if (!in_array($order->status, ['processing', 'confirmed'])) {
            return back()->with('error', 'این سفارش قابل تحویل نیست.');
        }

        try {
            $order->status = 'delivered';
            $order->delivered_at = now();
            $order->save();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت تحویل داده شد.');

        } catch (\Exception $e) {
            Log::error('Error delivering order: ' . $e->getMessage());
            return back()->with('error', 'خطا در ثبت تحویل: ' . $e->getMessage());
        }
    }

    /**
     * لغو سفارش
     */
    public function cancel(Request $request, Order $order)
    {
        if (in_array($order->status, ['delivered', 'cancelled'])) {
            return back()->with('error', 'این سفارش قابل لغو نیست.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        try {
            $order->status = 'cancelled';
            $order->notes = ($order->notes ? $order->notes . "\n" : '') .
                'علت لغو: ' . $validated['cancellation_reason'];
            $order->save();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت لغو شد.');

        } catch (\Exception $e) {
            Log::error('Error cancelling order: ' . $e->getMessage());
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
            'items.product',
        ]);

        return view('orders.invoice', compact('order'));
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
            ->get(['id', 'order_number', 'customer_id', 'status', 'final_price']);

        return response()->json($orders);
    }
}
