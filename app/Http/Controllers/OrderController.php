<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\CurrentInventory;
use App\Models\Installment;
use App\Models\Order;
use App\Models\Customer;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\CustomerLedgerService;
use App\Services\InstallmentService;
use App\Services\OrderService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Milon\Barcode\DNS1D;
use Milon\Barcode\DNS2D;
class OrderController extends Controller
{

    protected $paymentMethods;
    protected $orderService;
    protected $inventoryService;

    public function __construct(OrderService $orderService, InventoryService $inventoryService)
    {
        $this->orderService = $orderService;
        $this->inventoryService = $inventoryService;
        $this->paymentMethods = PaymentMethod::labels();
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

        // فیلتر براساس روش پرداخت
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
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
        $paymentMethods = $this->paymentMethods;

        return view('orders.index', compact('orders', 'stats', 'customers', 'warehouses', 'paymentMethods'));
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
        $paymentMethods = $this->paymentMethods;
        return view('orders.create', compact('customers', 'warehouses', 'products', 'selectedCustomer', 'paymentMethods'));
    }

    /**
     * ذخیره سفارش جدید
     */
    public function store(Request $request)
    {
        // 🔍 لاگ ورودی خام
        Log::channel('daily')->info('=== شروع ثبت سفارش جدید ===');
        Log::channel('daily')->info('📥 ورودی کامل Request:', [
            'all_data' => $request->all(),
            'payment_mode' => $request->input('payment_mode'),
            'installments' => $request->input('installments'),
        ]);

        try {
            // ==========================================
            // اعتبارسنجی
            // ==========================================
            $isInstallment = $request->input('payment_mode') === 'installment';

            $rules = [
                'customer_id' => 'required|exists:customers,id',
                'warehouse_id' => 'required|exists:warehouses,id',
                'payment_mode' => 'required|in:cash,installment',
                'payment_method' => 'required_if:payment_mode,cash|nullable|string',

                // فیلدهای اقساطی - با ساختار آرایه
                'installments' => $isInstallment ? 'required|array|min:1' : 'nullable|array',
                'installments.*.amount' => $isInstallment ? 'required|numeric|min:0' : 'nullable',
                'installments.*.due_date' => $isInstallment ? 'required|date|after_or_equal:today' : 'nullable',

                // آیتم‌ها
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|gt:0',
                'items.*.unit_price' => 'required|numeric|min:0',

                // فیلدهای اختیاری
                'discount' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'shipping_cost' => 'nullable|numeric|min:0',
                'shipping_address' => 'nullable|string',
                'billing_address' => 'nullable|string',
                'notes' => 'nullable|string',
                'customer_notes' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            // 🔍 لاگ خطاهای اعتبارسنجی
            if ($validator->fails()) {
                Log::channel('daily')->error('❌ خطای اعتبارسنجی:', [
                    'errors' => $validator->errors()->toArray(),
                    'failed_rules' => $validator->failed(),
                ]);

                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $validated = $validator->validated();

            Log::channel('daily')->info('✅ اعتبارسنجی موفق:', [
                'is_installment' => $isInstallment,
                'validated_keys' => array_keys($validated),
            ]);

            // ==========================================
            // شروع تراکنش
            // ==========================================
            DB::beginTransaction();

            // ==========================================
            // محاسبه قیمت
            // ==========================================
            $subtotal = collect($request->items)->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $discount = $request->input('discount', 0);
            $tax = $request->input('tax', 0);
            $shippingCost = $request->input('shipping_cost', 0);
            $finalPrice = $subtotal - $discount + $tax + $shippingCost;

            // تعیین payment_status
            $paymentStatus = match ($request->input('payment_mode')) {
                'installment' => PaymentStatus::INSTALLMENT,
                'cash' => PaymentStatus::PENDING,
                default => PaymentStatus::PENDING,
            };

            // ==========================================
            // ایجاد سفارش
            // ==========================================
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $validated['customer_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'created_by' => auth()->id(),
                'ordered_at' => now(),
                'status' => 'pending',
                'warehouse_status' => 'pending',
                'payment_status' => $paymentStatus,
                'payment_method' => $validated['payment_method'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'billing_address' => $validated['billing_address'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'customer_notes' => $validated['customer_notes'] ?? null,
                'subtotal' => $subtotal,
                'total_price' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'final_price' => $finalPrice,
                'total_cost' => 0,
                'gross_profit' => 0,
                'profit_margin' => 0,
            ]);

            Log::channel('daily')->info('📦 سفارش ایجاد شد:', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'final_price' => $finalPrice,
            ]);

            // ==========================================
            // ایجاد آیتم‌های سفارش
            // ==========================================
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                    'cost_price' => 0,
                    'total_cost' => 0,
                ]);
            }

            // ==========================================
            // ثبت در دفتر حساب مشتری
            // ==========================================
//            app(CustomerLedgerService::class)->recordSale($order);
            app(CustomerLedgerService::class)->recordSale(
                $order->customer_id,
                $order->id,
                $order->final_price,
                "ثبت سفارش شماره {$order->order_number}"
            );



            Log::channel('daily')->info('💰 بدهی در دفتر ثبت شد');

            // ==========================================
            // مدیریت پرداخت اقساطی
            // ==========================================
            if ($isInstallment && !empty($validated['installments'])) {
                Log::channel('daily')->info('📅 ایجاد اقساط از آرایه:', [
                    'installments' => $validated['installments'],
                    'count' => count($validated['installments']),
                ]);

                // ==========================================
                // 1️⃣ ثبت همه اقساط در جدول installments
                // ==========================================
                foreach ($validated['installments'] as $index => $installment) {
                    $installmentNumber = $index + 1;
//                    $isPrepayment = ($index === 0); // قسط اول = پیش‌پرداخت

                    Installment::create([
                        'order_id' => $order->id,
                        'customer_id' => $order->customer_id,
                        'installment_number' => $installmentNumber,
                        'amount' => $installment['amount'],
                        'due_date' => $installment['due_date'],
                        'status' => 'unpaid',
                    ]);

                    Log::channel('daily')->info("✅ قسط شماره {$installmentNumber} ثبت شد:", [
                        'customer_id' => $order->customer_id,
                        'amount' => $installment['amount'],
                        'due_date' => $installment['due_date'],
                        'status' => 'unpaid',
                    ]);
                }

                // ==========================================
                // 2️⃣ ثبت پیش‌پرداخت در دفتر حساب
                // ==========================================
                $firstInstallment = $validated['installments'][0];
                $downPayment = (float)$firstInstallment['amount'];

//                if ($downPayment > 0) {
//                    app(CustomerLedgerService::class)->recordPayment(
//                        $order,
//                        $downPayment,
//                        'پیش‌پرداخت سفارش'
//                    );
//                    Log::channel('daily')->info('✅ پیش‌پرداخت در دفتر ثبت شد:', ['amount' => $downPayment]);
//                }
            }


            // ==========================================
            // اتمام تراکنش
            // ==========================================
            DB::commit();

            Log::channel('daily')->info('=== ثبت سفارش با موفقیت انجام شد ===', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'سفارش با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::channel('daily')->error('❌ خطای ثبت سفارش:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'خطا در ثبت سفارش: ' . $e->getMessage());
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

        $paymentMethodLabel = $order->payment_method ?
            PaymentMethod::tryFrom($order->payment_method)?->label() ?? $order->payment_method
            : 'تعیین نشده';
        Log::info('data for show', [
            $order,
            $paymentMethodLabel
        ]);
        return view('orders.show', compact('order', 'paymentMethodLabel'));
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
        $paymentMethods = $this->paymentMethods;
        return view('orders.edit', compact('order', 'customers', 'warehouses', 'products', 'paymentMethods'));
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
            'payment_method' => 'nullable|string|in:' . implode(',', PaymentMethod::values()),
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

    public function confirm(Request $request, Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار قابل تایید هستند.');
        }

        DB::beginTransaction();

        try {
            // ✅ فقط رزرو موجودی
            foreach ($order->items as $item) {
                $inventory = CurrentInventory::where('product_id', $item->product_id)
                    ->where('warehouse_id', $order->warehouse_id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    throw new \Exception(
                        "موجودی محصول {$item->product->name} در انبار یافت نشد."
                    );
                }

                if ($inventory->physical_quantity < $item->quantity) {
                    throw new \Exception(
                        "موجودی کافی نیست: {$item->product->name} — موجودی: {$inventory->physical_quantity} — نیاز: {$item->quantity}"
                    );
                }

                $inventory->reserve($item->quantity);

                $estimatedCost = $inventory->average_cost ?? 0;

                $item->update([
                    'cost_price' => $estimatedCost,
                    'total_cost' => $item->quantity * $estimatedCost,
                    'profit' => $item->total_price - ($item->quantity * $estimatedCost),
                    'profit_margin' => $item->total_price > 0
                        ? ((($item->total_price - ($item->quantity * $estimatedCost)) / $item->total_price) * 100)
                        : 0,
                ]);
            }

            // بروزرسانی سود کل
            $order->refresh();
            $order->total_cost = $order->items->sum('total_cost');
            $order->gross_profit = $order->final_price - $order->total_cost;
            $order->profit_margin = $order->final_price > 0
                ? ($order->gross_profit / $order->final_price) * 100
                : 0;

            $order->update([
                'status' => 'confirmed',
                'warehouse_status' => 'preparing',
            ]);

            DB::commit();

            return back()->with('success', 'سفارش تایید شد و موجودی رزرو گردید.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Order confirm failed", [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'خطا در تایید سفارش: ' . $e->getMessage());
        }
    }

    /**
     * لغو سفارش و آزادسازی موجودی رزرو شده
     */
    public function cancel(Order $order)
    {
        if (!in_array($order->status, ['confirmed', 'processing', 'preparing'])) {
            return back()->with('error', 'فقط سفارشات تایید شده قابل لغو هستند.');
        }

        DB::beginTransaction();

        try {
            // فقط اگر status = confirmed باشه، رزرو آزاد می‌کنیم
            if (in_array($order->status, ['confirmed', 'processing', 'preparing'])) {
                foreach ($order->items as $item) {
                    $inventory = CurrentInventory::where('product_id', $item->product_id)
                        ->where('warehouse_id', $order->warehouse_id)
                        ->lockForUpdate()
                        ->first();

                    if ($inventory) {
                        $inventory->release($item->quantity);
                    }
                }
            }

            $order->update([
                'status' => 'cancelled',
                'warehouse_status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            DB::commit();

            Log::info("Order cancelled", ['order_id' => $order->id]);

            return back()->with('success', 'سفارش لغو و موجودی آزاد شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to cancel order", ['error' => $e->getMessage()]);
            return back()->with('error', 'خطا: ' . $e->getMessage());
        }
    }


    /**
     * ارسال سفارش - تبدیل رزرو به خروج واقعی + ثبت تراکنش FIFO
     */
    public function ship(Order $order)
    {
        if ($order->warehouse_status !== 'ready_to_ship') {
            return back()->with('error', 'سفارش آماده ارسال نیست.');
        }

        DB::beginTransaction();

        try {
            foreach ($order->items as $item) {
                // 1️⃣ ابتدا رزرو رو تبدیل به موجودی فیزیکی کن
                $inventory = CurrentInventory::where('product_id', $item->product_id)
                    ->where('warehouse_id', $order->warehouse_id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    throw new \Exception("موجودی محصول {$item->product->name} یافت نشد.");
                }

                // ✅ ابتدا رزرو رو آزاد می‌کنیم و به physical برمی‌گردونیم
                $inventory->confirmReserved($item->quantity);

                // 2️⃣ حالا issue() می‌کنیم (از physical کم می‌کنه + بچ‌ها رو بروز می‌کنه)
                $transaction = $this->inventoryService->issue([
                    'warehouse_id' => $order->warehouse_id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'notes' => "ارسال سفارش {$order->order_number} - {$item->product->name}",
                ]);

                // 3️⃣ بروزرسانی قیمت تمام شده واقعی بر اساس FIFO
                $item->update([
                    'cost_price' => $transaction->unit_cost,
                    'total_cost' => $transaction->total_cost,
                    'profit' => $item->total_price - $transaction->total_cost,
                    'profit_margin' => $item->total_price > 0
                        ? (($item->total_price - $transaction->total_cost) / $item->total_price) * 100
                        : 0,
                ]);
            }

            // بروزرسانی سود کل
            $order->refresh(); // ⚠️ مهم: رفرش کن تا items جدید لود شه
            $order->total_cost = $order->items->sum('total_cost');
            $order->gross_profit = $order->final_price - $order->total_cost;
            $order->profit_margin = $order->final_price > 0
                ? ($order->gross_profit / $order->final_price) * 100
                : 0;

            $order->update([
                'status' => 'shipped',
                'warehouse_status' => 'shipped',
                'shipped_at' => now(),
            ]);

            DB::commit();

            Log::info("Order shipped with FIFO cost", [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_cost' => $order->total_cost,
                'gross_profit' => $order->gross_profit,
            ]);

            return back()->with('success', 'سفارش ارسال شد و موجودی از بچ‌های FIFO کسر گردید.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Failed to ship order", [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'خطا در ارسال: ' . $e->getMessage());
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

    /**
     * داشبورد سفارشات انبار
     */
    public function warehouseOrders(Request $request)
    {
        $query = Order::with(['customer', 'warehouse', 'assignedUser'])
            ->whereNotIn('status', ['cancelled', 'delivered']);

        // فیلتر بر اساس warehouse_status
        if ($request->filled('warehouse_status')) {
            $query->where('warehouse_status', $request->warehouse_status);
        }

        // فقط سفارشات محول شده به من
        if ($request->boolean('my_orders')) {
            $query->where('assigned_to', auth()->id());
        }

        $orders = $query->latest('ordered_at')->paginate(20);

        return view('warehouse.orders.index', compact('orders'));
    }

    /**
     * فرم آماده‌سازی سفارش
     */
    public function prepareForm(Order $order)
    {
        abort_if($order->warehouse_status !== 'pending', 403, 'این سفارش قابل آماده‌سازی نیست');

        $order->load(['items.product', 'warehouse']);

        // بررسی موجودی FIFO برای هر آیتم
        foreach ($order->items as $item) {
            $item->available_stock = $item->product->getStockInWarehouse($order->warehouse_id);
        }

        return view('warehouse.orders.prepare', compact('order'));
    }

    /**
     * علامت‌گذاری به عنوان آماده‌سازی شده
     */
    public function markAsPrepared(Request $request, Order $order)
    {
        $request->validate([
            'warehouse_notes' => 'nullable|string|max:1000',
        ]);

        $order->update([
            'warehouse_status' => 'preparing',
            'prepared_at' => now(),
            'warehouse_notes' => $request->warehouse_notes,
        ]);

        return redirect()
            ->route('warehouse.orders')
            ->with('success', "سفارش {$order->order_number} در حال آماده‌سازی است");
    }

    /**
     * علامت‌گذاری آماده ارسال
     */
    public function markAsReady(Order $order)
    {
        abort_if($order->warehouse_status !== 'preparing', 403);

        $order->update([
            'warehouse_status' => 'ready_to_ship',
            'ready_at' => now(),
        ]);

        return back()->with('success', 'سفارش آماده ارسال شد');
    }

    /**
     * محول کردن سفارش
     */
    public function assignToUser(Request $request, Order $order)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $order->update(['assigned_to' => $request->user_id]);

        return back()->with('success', 'سفارش محول شد');
    }

    /**
     * فرم بسته‌بندی
     */
    public function packageForm(Order $order)
    {
        abort_if($order->warehouse_status !== 'preparing', 403, 'این سفارش در مرحله آماده‌سازی نیست');

        $order->load(['items.product', 'customer', 'warehouse']);

        return view('warehouse.orders.package', compact('order'));
    }

    /**
     * فرم ثبت ارسال
     */
    public function shipForm(Order $order)
    {
        abort_if($order->warehouse_status !== 'ready_to_ship', 403, 'این سفارش آماده ارسال نیست');

        $order->load(['items.product', 'customer', 'warehouse']);

        // لیست شرکت‌های حمل‌ونقل
        $shippingCompanies = [
            'پست پیشتاز',
            'تیپاکس',
            'اسنپ باکس',
            'باربری',
            'سایر'
        ];

        return view('warehouse.orders.ship', compact('order', 'shippingCompanies'));
    }


    /**
     * تایید تحویل
     */
    public function markAsDelivered(Request $request, Order $order)
    {
        abort_if($order->warehouse_status !== 'shipped', 403);

        $request->validate([
            'delivery_photo' => 'nullable|image|max:2048',
            'delivery_notes' => 'nullable|string|max:500',
        ]);

        $photoPath = null;
        if ($request->hasFile('delivery_photo')) {
            $photoPath = $request->file('delivery_photo')->store('delivery-photos', 'public');
        }

        $order->update([
            'status' => 'delivered',
            'warehouse_status' => 'delivered',
            'delivered_at' => now(),
            'notes' => $order->notes . "\n\nتحویل: " . ($request->delivery_notes ?? 'تحویل شد'),
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "سفارش {$order->order_number} تحویل داده شد");
    }

    /**
     * تاریخچه تغییرات وضعیت
     */
    public function statusHistory(Order $order)
    {
        $history = collect([
            [
                'status' => 'ثبت سفارش',
                'timestamp' => $order->ordered_at,
                'user' => $order->creator->name ?? 'سیستم',
                'notes' => 'سفارش ایجاد شد'
            ],
        ]);

        if ($order->prepared_at) {
            $history->push([
                'status' => 'آماده‌سازی',
                'timestamp' => $order->prepared_at,
                'user' => $order->assignedUser->name ?? 'کاربر حذف شده',
                'notes' => 'شروع آماده‌سازی'
            ]);
        }

        if ($order->ready_at) {
            $history->push([
                'status' => 'آماده ارسال',
                'timestamp' => $order->ready_at,
                'user' => 'انبار',
                'notes' => 'بسته‌بندی شد'
            ]);
        }

        if ($order->shipped_at) {
            $history->push([
                'status' => 'ارسال شده',
                'timestamp' => $order->shipped_at,
                'user' => 'انبار',
                'notes' => 'تحویل به پست شد'
            ]);
        }

        if ($order->delivered_at) {
            $history->push([
                'status' => 'تحویل شده',
                'timestamp' => $order->delivered_at,
                'user' => 'مشتری',
                'notes' => 'تحویل به مشتری'
            ]);
        }

        return view('orders.status-history', compact('order', 'history'));
    }

    public function addPayment(Request $request, Order $order)
    {
        Log::channel('addPayment')->info('📥 ورودی کامل Request:', [
            'all_data' => $request->all(),
        ]);
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:' . implode(',', PaymentMethod::values()),
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $payment = app(\App\Services\PaymentService::class)->recordPayment([
                'customer_id' => $order->customer_id,
                'order_id' => $order->id,
                'amount' => $validated['amount'],
                'method' => $validated['method'],
                'description' => $validated['description'] ?? "پرداخت برای سفارش {$order->order_number}",
                'payment_date' => now(),
            ]);

            // ✅ بروزرسانی وضعیت پرداخت سفارش
            $totalPaid = $order->payments()->where('status', 'confirmed')->sum('amount');

            // ✅ اگر اقساطی بود، پرداخت‌های اقساط رو هم لحاظ کن
            if ($order->payment_status === 'installment') {
                $installmentPayments = $order->installments()
                    ->with('payments')
                    ->get()
                    ->flatMap->payments
                    ->sum('amount');

                $totalPaid += $installmentPayments;
            }

            if ($totalPaid >= $order->final_price) {
                $order->update(['payment_status' => 'paid']);
            } elseif ($totalPaid > 0) {
                $order->update(['payment_status' => 'partial']);
            }

            DB::commit();

            return back()->with('success', 'پرداخت با موفقیت ثبت شد');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to add payment', ['error' => $e->getMessage()]);
            return back()->with('error', 'خطا: ' . $e->getMessage());
        }
    }


    public function payments(Order $order)
    {
        $payments = $order->payments()
            ->with('creator')
            ->latest()
            ->paginate(10);

        $installments = $order->installments()
            ->with('payments')
            ->orderBy('due_date')
            ->get();

        $totalPaid = $payments->sum('amount');
        $remainingAmount = $order->final_price - $totalPaid;

        return view('orders.payments', compact('order', 'payments', 'installments', 'totalPaid', 'remainingAmount'));
    }

// ****************************
    public function templates()
    {
        $templates = Order::with('items.product')
            ->where('is_template', true)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('orders.templates', compact('templates'));
    }


    public function saveAsTemplate(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'فقط سفارشات در انتظار قابل تبدیل به قالب هستند.');
        }

        $order->update(['is_template' => true]);

        return back()->with('success', 'سفارش به عنوان قالب ذخیره شد.');
    }


    public function duplicate(Order $order)
    {
        DB::beginTransaction();
        try {
            $new = $order->replicate();
            $new->order_number = Order::generateOrderNumber();
            $new->status = 'pending';
            $new->is_template = false;
            $new->created_at = now();
            $new->save();

            foreach ($order->items as $item) {
                $new->items()->create($item->replicate()->toArray());
            }

            DB::commit();
            return redirect()->route('orders.edit', $new)
                ->with('success', 'کپی سفارش ایجاد شد.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'خطا: ' . $e->getMessage());
        }
    }


    public function export()
    {
        $orders = Order::with('customer')->get();

        $filename = 'orders_export_' . now()->format('Ymd_His') . '.csv';

        $handle = fopen(storage_path('app/' . $filename), 'w+');

        fputcsv($handle, [
            'Order Number', 'Customer', 'Status', 'Final Price', 'Created At'
        ]);

        foreach ($orders as $order) {
            fputcsv($handle, [
                $order->order_number,
                $order->customer->name ?? '-',
                $order->status,
                $order->final_price,
                $order->created_at,
            ]);
        }

        fclose($handle);

        return response()->download(storage_path('app/' . $filename));
    }


    public function profitAnalysis()
    {
        $orders = Order::with('items')->whereNotNull('final_price')->get();

        $total_profit = $orders->sum('gross_profit');
        $total_revenue = $orders->sum('final_price');
        $avg_margin = $orders->avg('profit_margin');

        return view('orders.profit-analysis', compact('orders', 'total_profit', 'total_revenue', 'avg_margin'));
    }

    public function statistics()
    {
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'revenue' => Order::sum('final_price'),
        ];

        return view('orders.statistics', compact('stats'));
    }


    public function bulkDelete(Request $request)
    {
        $ids = $request->ids ?? [];

        foreach ($ids as $id) {
            $order = Order::find($id);
            if ($order && $order->status === 'pending') {
                $order->items()->delete();
                $order->delete();
            }
        }

        return back()->with('success', 'حذف گروهی انجام شد.');
    }


    public function bulkShip(Request $request)
    {
        $ids = $request->ids ?? [];

        foreach ($ids as $id) {
            $order = Order::find($id);

            if ($order && $order->warehouse_status === 'ready_to_ship') {
                $this->ship($order);
            }
        }

        return back()->with('success', 'ارسال گروهی انجام شد.');
    }


    public function bulkCancel(Request $request)
    {
        $ids = $request->ids ?? [];

        foreach ($ids as $id) {
            $order = Order::find($id);
            if ($order) {
                $this->cancel($order);
            }
        }

        return back()->with('success', 'سفارشات لغو شدند.');
    }


    public function bulkConfirm(Request $request)
    {
        $ids = $request->ids ?? [];

        foreach ($ids as $id) {
            $order = Order::find($id);
            if ($order && $order->status === 'pending') {
                $this->confirm(new Request(), $order);
            }
        }

        return back()->with('success', 'سفارشات تایید شدند.');
    }


    public function emailInvoice(Order $order)
    {
//        try {
//            $pdf = \PDF::loadView('orders.invoice', compact('order'));
//
//            \Mail::send([], [], function($message) use ($order, $pdf) {
//                $message->to($order->customer->email)
//                    ->subject("فاکتور سفارش {$order->order_number}")
//                    ->attachData($pdf->output(), "invoice.pdf");
//            });
//
//            return back()->with('success', 'فاکتور به ایمیل مشتری ارسال شد.');
//
//        } catch (\Exception $e) {
//            return back()->with('error', 'خطا در ارسال ایمیل: ' . $e->getMessage());
//        }
    }


    public function sendNotification(Request $request, Order $order)
    {
        $request->validate(['message' => 'required|string|max:500']);

        try {
            // مثال (بلوک SMS)
            // SmsService::send($order->customer->mobile, $request->message);

            return back()->with('success', 'پیام ارسال شد.');

        } catch (\Exception $e) {
            return back()->with('error', 'خطا: ' . $e->getMessage());
        }
    }


    public function generateBarcode(Order $order)
    {
        $dns = new DNS1D();
        $dns->setStorPath(storage_path('app/barcodes/'));

        $barcodeSvg = $dns->getBarcodeSVG(
            $order->order_number,
            'C128',
            2,
            80,
            'black',
            true
        );

        return view('orders.barcode', compact('order', 'barcodeSvg'));
    }


    public function shippingLabel(Order $order)
    {
        $order->load(['customer', 'warehouse']);
        return view('orders.shipping-label', compact('order'));
    }


    public function packingSlip(Order $order)
    {
        $order->load(['items.product', 'customer', 'warehouse']);
        return view('orders.packing-slip', compact('order'));
    }


    public function tracking(Order $order)
    {
        $history = [
            'ordered_at' => $order->ordered_at,
            'prepared_at' => $order->prepared_at,
            'shipped_at' => $order->shipped_at,
            'delivered_at' => $order->delivered_at,
        ];

        return view('orders.tracking', compact('order', 'history'));
    }


    public function timeline(Order $order)
    {
        $events = [];

        if ($order->ordered_at) $events[] = ['label' => 'ثبت سفارش', 'time' => $order->ordered_at];
        if ($order->prepared_at) $events[] = ['label' => 'آماده‌سازی', 'time' => $order->prepared_at];
        if ($order->ready_at) $events[] = ['label' => 'آماده ارسال', 'time' => $order->ready_at];
        if ($order->shipped_at) $events[] = ['label' => 'ارسال', 'time' => $order->shipped_at];
        if ($order->delivered_at) $events[] = ['label' => 'تحویل', 'time' => $order->delivered_at];

        return view('orders.timeline', compact('order', 'events'));
    }


    public function auditLog(Order $order)
    {
        $logs = $order->auditLogs()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.audit-log', compact('order', 'logs'));
    }

    public function profit(Order $order)
    {
        $order->load('items');
        return view('orders.profit', compact('order'));
    }

    public function billing(Order $order)
    {
        $order->load(['items.product', 'customer']);
        return view('orders.billing', compact('order'));
    }

    public function items(Order $order)
    {
        $order->load('items.product');
        return view('orders.items', compact('order'));
    }

    public function adjustReservation(Request $request, Order $order)
    {
        $request->validate([
            'item_id' => 'required|exists:order_items,id',
            'batches' => 'required|array',
        ]);

        $item = $order->items()->findOrFail($request->item_id);

        // منطق رزرو جدید (در آینده می‌توانی کامل‌ترش کنی)
        $item->reserved_batches = json_encode($request->batches);
        $item->save();

        return back()->with('success', 'رزرو موجودی بروزرسانی شد.');
    }


    public function batchSelection(Order $order)
    {
        $order->load('items.product');

        foreach ($order->items as $item) {
            $item->batches = $item->product->getAvailableBatches($order->warehouse_id);
        }

        return view('orders.batch-selection', compact('order'));
    }


    public function partialReturn(Request $request, Order $order)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:order_items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();

        try {
            foreach ($request->items as $data) {
                $item = OrderItem::find($data['id']);
                $qty = (float)$data['quantity'];

                if ($qty > $item->quantity) {
                    throw new \Exception("تعداد مرجوعی بیشتر از مقدار سفارش است.");
                }

                // افزایش موجودی به FIFO (Backward Receiving)
                $this->inventoryService->receive([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $order->warehouse_id,
                    'quantity' => $qty,
                    'unit_cost' => $item->cost_price,
                    'notes' => "مرجوعی سفارش {$order->order_number}",
                ]);

                $item->quantity -= $qty;
                $item->total_price = $item->quantity * $item->unit_price;
                $item->save();
            }

            DB::commit();
            return back()->with('success', 'مرجوعی جزئی ثبت شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }


    public function returnOrder(Request $request, Order $order)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            foreach ($order->items as $item) {
                $this->inventoryService->receive([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $order->warehouse_id,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->cost_price,
                    'notes' => "مرجوعی کامل سفارش {$order->order_number}",
                ]);
            }

            $order->update([
                'status' => 'returned',
                'warehouse_status' => 'returned',
                'return_reason' => $request->reason,
                'returned_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'سفارش به‌طور کامل مرجوع شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }


    public function returnForm(Order $order)
    {
        $order->load('items.product');
        return view('orders.return-form', compact('order'));
    }



}
