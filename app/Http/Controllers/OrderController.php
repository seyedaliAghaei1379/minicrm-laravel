<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        // دریافت پارامترهای فیلتر
        $search = $request->input('search');
        $status = $request->input('status');
        $paymentStatus = $request->input('payment_status');
        $customerId = $request->input('customer');

        // کوئری اصلی
        $query = Order::with(['customer', 'items']);

        // اعمال فیلترها
        if ($search) {
            $query->search($search);
        }

        if ($status) {
            $query->status($status);
        }

        if ($paymentStatus) {
            $query->paymentStatus($paymentStatus);
        }

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        // دریافت سفارشات با صفحه‌بندی
        $orders = $query->latest()->paginate(15);

        // محاسبه آمار
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('final_price');
        $pendingOrders = Order::where('status', 'pending')->count();
        $pendingPayments = Order::where('payment_status', 'pending')->count();

        // دریافت لیست وضعیت‌ها
        $statuses = [
            'pending' => 'در انتظار',
            'confirmed' => 'تایید شده',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
        ];

        $paymentStatuses = [
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'failed' => 'پرداخت ناموفق',
            'refunded' => 'عودت داده شده',
        ];

        // دریافت لیست مشتریان برای فیلتر
        $customers = Customer::active()
            ->select('id', 'name', 'company_name')
            ->orderBy('name')
            ->get();

        return view('orders.index', compact(
            'orders',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'pendingPayments',
            'statuses',
            'paymentStatuses',
            'customers'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // دریافت مشتریان فعال با استفاده از اسکوپ active
        $customers = Customer::active()
            ->select('id', 'name', 'company_name', 'mobile', 'phone', 'email')
            ->orderBy('name')
            ->get();

        // دریافت محصولات فعال با موجودی بیشتر از صفر
        $products = Product::active()
            ->where('stock_quantity', '>', 0)
            ->select('id', 'name', 'sku', 'description', 'price', 'cost_price', 'stock_quantity', 'min_stock')
            ->orderBy('name')
            ->get();

        $paymentMethods = ['نقدی', 'کارت بانکی', 'آنلاین', 'چک', 'اعتباری', 'نسیه'];

        return view('orders.create', compact('customers', 'products', 'paymentMethods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'shipping_cost' => 'nullable|numeric|min:0',
                'payment_method' => 'nullable|string|max:255',
                'shipping_address' => 'nullable|string|max:1000',
                'billing_address' => 'nullable|string|max:1000',
                'notes' => 'nullable|string|max:1000',
                'customer_notes' => 'nullable|string|max:1000',
            ]);

            // محاسبه جمع کل
            $totalPrice = 0;
            foreach ($validated['items'] as $item) {
                $totalPrice += $item['quantity'] * $item['unit_price'];
            }

            $finalPrice = $totalPrice
                - ($validated['discount'] ?? 0)
                + ($validated['tax'] ?? 0)
                + ($validated['shipping_cost'] ?? 0);

            // ایجاد سفارش
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $validated['customer_id'],
                'total_price' => $totalPrice,
                'discount' => $validated['discount'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'shipping_cost' => $validated['shipping_cost'] ?? 0,
                'final_price' => $finalPrice,
                'payment_method' => $validated['payment_method'],
                'shipping_address' => $validated['shipping_address'],
                'billing_address' => $validated['billing_address'],
                'notes' => $validated['notes'],
                'customer_notes' => $validated['customer_notes'],
                'ordered_at' => now(),
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            // ایجاد آیتم‌های سفارش
            foreach ($validated['items'] as $item) {
                // دریافت قیمت تمام شده از محصول
                $product = Product::find($item['product_id']);
                $costPrice = $product->cost_price ?? 0;
                $totalCost = $item['quantity'] * $costPrice;
                $itemTotalPrice = $item['quantity'] * $item['unit_price'];
                $profit = $itemTotalPrice - $totalCost;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $costPrice,
                    'total_price' => $itemTotalPrice,
                    'total_cost' => $totalCost,
                    'profit' => $profit,
                ]);

                // کاهش موجودی محصول
                $product->decrement('stock_quantity', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'سفارش با موفقیت ایجاد شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'خطا در ایجاد سفارش: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        $customers = Customer::active()->get();
        $products = Product::active()->where('stock_quantity', '>', 0)->get();
        $paymentMethods = ['نقدی', 'کارت بانکی', 'آنلاین', 'چک', 'اعتباری', 'نسیه'];

        return view('orders.edit', compact('order', 'customers', 'products', 'paymentMethods'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $order = Order::with('items')->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_method' => 'nullable|string|max:255',
            'shipping_address' => 'nullable|string|max:1000',
            'billing_address' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'customer_notes' => 'nullable|string|max:1000',
        ]);

        // به روزرسانی تاریخ‌ها بر اساس وضعیت
        $updateData = $validated;

        if ($validated['status'] === 'shipped' && !$order->shipped_at) {
            $updateData['shipped_at'] = now();
        }

        if ($validated['status'] === 'delivered' && !$order->delivered_at) {
            $updateData['delivered_at'] = now();
        }

        $order->update($updateData);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'سفارش با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $order = Order::with('items')->findOrFail($id);

        // بازگرداندن موجودی محصولات
        foreach ($order->items as $item) {
            $product = $item->product;
            if ($product) {
                $product->increment('stock_quantity', $item->quantity);
            }
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'سفارش با موفقیت حذف شد.');
    }

    /**
     * تغییر وضعیت سفارش
     */
    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'shipped' && !$order->shipped_at) {
            $updateData['shipped_at'] = now();
        }

        if ($request->status === 'delivered' && !$order->delivered_at) {
            $updateData['delivered_at'] = now();
        }

        $order->update($updateData);

        return redirect()->back()
            ->with('success', 'وضعیت سفارش با موفقیت بروزرسانی شد.');
    }

    /**
     * تغییر وضعیت پرداخت
     */
    public function updatePaymentStatus(Request $request, string $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        return redirect()->back()
            ->with('success', 'وضعیت پرداخت با موفقیت بروزرسانی شد.');
    }

    /**
     * چاپ فاکتور
     */
    public function printInvoice(string $id): View
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        return view('orders.print', compact('order'));
    }
}
