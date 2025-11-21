<?php

namespace App\Http\Controllers;

use App\Models\ProformaInvoice;
use App\Models\ProformaInvoiceItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProformaInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $customer = $request->get('customer');

        $invoices = ProformaInvoice::with(['customer', 'items'])
            ->when($search, function ($query, $search) {
                return $query->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%");
                    });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($customer, function ($query, $customer) {
                return $query->where('customer_id', $customer);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // آمار کلی
        $totalInvoices = ProformaInvoice::count();
        $draftInvoices = ProformaInvoice::where('status', 'draft')->count();
        $sentInvoices = ProformaInvoice::where('status', 'sent')->count();
        $acceptedInvoices = ProformaInvoice::where('status', 'accepted')->count();

        // فیلترها
        $customers = Customer::active()->get();
        $statuses = [
            'draft' => 'پیش‌نویس',
            'sent' => 'ارسال شده',
            'accepted' => 'تایید شده',
            'rejected' => 'رد شده',
            'converted' => 'تبدیل شده'
        ];

        return view('proforma_invoices.index', compact(
            'invoices',
            'search',
            'status',
            'customer',
            'totalInvoices',
            'draftInvoices',
            'sentInvoices',
            'acceptedInvoices',
            'customers',
            'statuses'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $customers = Customer::active()
            ->select('id', 'name', 'company_name', 'mobile', 'phone', 'email')
            ->orderBy('name')
            ->get();

        $products = Product::active()
            ->orderBy('id')
            ->get();

        $paymentMethods = ['نقدی', 'کارت بانکی', 'آنلاین', 'چک', 'اعتباری', 'نسیه'];

        return view('proforma_invoices.create', compact('customers', 'products', 'paymentMethods'));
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
                'valid_until' => 'nullable|date|after:today',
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

            // ایجاد پیش‌فاکتور
            $proformaInvoice = ProformaInvoice::create([
                'invoice_number' => ProformaInvoice::generateInvoiceNumber(),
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
                'valid_until' => $validated['valid_until'] ?? now()->addDays(30),
                'status' => 'draft',
            ]);

            // ایجاد آیتم‌های پیش‌فاکتور
            foreach ($validated['items'] as $item) {
                // دریافت قیمت تمام شده از محصول
                $product = Product::find($item['product_id']);
                $costPrice = $product->cost_price ?? 0;

                ProformaInvoiceItem::create([
                    'proforma_invoice_id' => $proformaInvoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $costPrice,
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();

            return redirect()->route('proforma-invoices.show', $proformaInvoice->id)
                ->with('success', 'پیش‌فاکتور با موفقیت ایجاد شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'خطا در ایجاد پیش‌فاکتور: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);
        return view('proforma_invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);

        // فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل ویرایش هستند
        if ($invoice->status !== 'draft') {
            abort(403, 'فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل ویرایش هستند.');
        }

        $customers = Customer::active()->get();
        $products = Product::active()->get();
        $paymentMethods = ['نقدی', 'کارت بانکی', 'آنلاین', 'چک', 'اعتباری', 'نسیه'];

        // تعریف وضعیت‌های مجاز
        $statuses = [
            'draft' => 'پیش‌نویس',
            'sent' => 'ارسال شده',
            'accepted' => 'تایید شده',
            'rejected' => 'رد شده',
            'converted' => 'تبدیل شده'
        ];

        return view('proforma_invoices.edit', compact('invoice', 'customers', 'products', 'paymentMethods', 'statuses'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);

        // فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل ویرایش هستند
        if ($invoice->status !== 'draft') {
            return redirect()->back()
                ->with('error', 'فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل ویرایش هستند.');
        }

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
                'valid_until' => 'nullable|date|after:today',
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

            // به روزرسانی پیش‌فاکتور
            $invoice->update([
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
                'valid_until' => $validated['valid_until'] ?? $invoice->valid_until,
            ]);

            // حذف آیتم‌های قبلی و ایجاد جدید
            $invoice->items()->delete();

            foreach ($validated['items'] as $item) {
                // دریافت قیمت تمام شده از محصول
                $product = Product::find($item['product_id']);
                $costPrice = $product->cost_price ?? 0;

                ProformaInvoiceItem::create([
                    'proforma_invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $costPrice,
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();

            return redirect()->route('proforma-invoices.show', $invoice->id)
                ->with('success', 'پیش‌فاکتور با موفقیت بروزرسانی شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'خطا در بروزرسانی پیش‌فاکتور: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);

        // فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل حذف هستند
        if ($invoice->status !== 'draft') {
            return redirect()->back()
                ->with('error', 'فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل حذف هستند.');
        }

        $invoice->delete();

        return redirect()->route('proforma-invoices.index')
            ->with('success', 'پیش‌فاکتور با موفقیت حذف شد.');
    }

    /**
     * ارسال پیش‌فاکتور به مشتری
     */
    public function send(string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);

        if ($invoice->status !== 'draft') {
            return redirect()->back()
                ->with('error', 'فقط پیش‌فاکتورهای در حالت پیش‌نویس قابل ارسال هستند.');
        }

        $invoice->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'پیش‌فاکتور با موفقیت ارسال شد.');
    }

    /**
     * تبدیل پیش‌فاکتور به سفارش
     */
    public function convertToOrder(string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);

        if (!$invoice->can_be_converted) {
            return redirect()->back()
                ->with('error', 'این پیش‌فاکتور قابل تبدیل به سفارش نیست.');
        }

        DB::beginTransaction();

        try {
            // ایجاد سفارش
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $invoice->customer_id,
                'total_price' => $invoice->total_price,
                'discount' => $invoice->discount,
                'tax' => $invoice->tax,
                'shipping_cost' => $invoice->shipping_cost,
                'final_price' => $invoice->final_price,
                'payment_method' => $invoice->payment_method,
                'shipping_address' => $invoice->shipping_address,
                'billing_address' => $invoice->billing_address,
                'notes' => $invoice->notes,
                'customer_notes' => $invoice->customer_notes,
                'ordered_at' => now(),
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            // ایجاد آیتم‌های سفارش
            foreach ($invoice->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'cost_price' => $item->cost_price,
                    'total_price' => $item->total_price,
                    'total_cost' => $item->quantity * $item->cost_price,
                    'profit' => $item->total_price - ($item->quantity * $item->cost_price),
                ]);

                // کاهش موجودی محصول
                $product = $item->product;
                $product->decrement('stock_quantity', $item->quantity);
            }

            // به روزرسانی وضعیت پیش‌فاکتور
            $invoice->update([
                'status' => 'converted',
                'converted_to_order_id' => $order->id,
            ]);

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'پیش‌فاکتور با موفقیت به سفارش تبدیل شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'خطا در تبدیل پیش‌فاکتور به سفارش: ' . $e->getMessage());
        }
    }

    /**
     * تغییر وضعیت پیش‌فاکتور
     */
    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);

        $request->validate([
            'status' => 'required|in:sent,accepted,rejected',
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'accepted') {
            $updateData['accepted_at'] = now();
        }

        $invoice->update($updateData);

        return redirect()->back()
            ->with('success', 'وضعیت پیش‌فاکتور با موفقیت بروزرسانی شد.');
    }

    /**
     * چاپ پیش‌فاکتور
     */
    public function print(string $id): View
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);
        return view('proforma_invoices.print', compact('invoice'));
    }
}
