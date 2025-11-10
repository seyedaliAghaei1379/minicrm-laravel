<?php

namespace App\Http\Controllers;

use App\Models\ProformaInvoice;
use App\Models\ProformaInvoiceItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProformaInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $customerFilter = $request->get('customer');

        $query = ProformaInvoice::with(['customer', 'items']);

        if ($search) {
            $query->where('invoice_number', 'like', "%{$search}%")
                ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($customerFilter) {
            $query->where('customer_id', $customerFilter);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(15);

        $statuses = [
            'draft' => 'پیش‌نویس',
            'sent' => 'ارسال شده',
            'accepted' => 'تایید شده',
            'rejected' => 'رد شده',
            'converted' => 'تبدیل به سفارش'
        ];

        $customers = Customer::active()->get();

        return view('proforma_invoices.index', compact('invoices', 'statuses', 'customers'));
    }

    public function create(): View
    {
        $customers = Customer::active()->get();
        $products = Product::active()->get();
        $paymentMethods = ['نقدی', 'کارت بانکی', 'آنلاین', 'چک', 'اعتباری'];

        return view('proforma_invoices.create', compact('customers', 'products', 'paymentMethods'));
    }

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
                'payment_method' => 'nullable|string',
                'valid_until' => 'nullable|date',
                'shipping_address' => 'nullable|string',
                'billing_address' => 'nullable|string',
                'notes' => 'nullable|string',
                'customer_notes' => 'nullable|string',
            ]);

            $totalPrice = collect($validated['items'])->sum(fn($i) => $i['quantity'] * $i['unit_price']);
            $finalPrice = $totalPrice
                - ($validated['discount'] ?? 0)
                + ($validated['tax'] ?? 0)
                + ($validated['shipping_cost'] ?? 0);

            $invoice = ProformaInvoice::create([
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
                'valid_until' => $validated['valid_until'],
                'status' => 'draft',
            ]);

            foreach ($validated['items'] as $item) {
                ProformaInvoiceItem::create([
                    'proforma_invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();
            return redirect()->route('proforma_invoices.show', $invoice->id)
                ->with('success', 'پیش‌فاکتور با موفقیت ایجاد شد.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'خطا: ' . $e->getMessage())->withInput();
        }
    }

    public function show(string $id): View
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);
        return view('proforma_invoices.show', compact('invoice'));
    }

    public function edit(string $id): View
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);

        // اگر پیش‌فاکتور تبدیل شده باشد، اجازه ویرایش نده
        if ($invoice->status === 'converted') {
            abort(403, 'امکان ویرایش پیش‌فاکتور تبدیل شده به سفارش وجود ندارد.');
        }

        $customers = Customer::active()->get();
        $products = Product::active()->get();
        $paymentMethods = ['نقدی', 'کارت بانکی', 'آنلاین', 'چک', 'اعتباری'];
        $statuses = [
            'draft' => 'پیش‌نویس',
            'sent' => 'ارسال شده',
            'accepted' => 'تایید شده',
            'rejected' => 'رد شده',
            'converted' => 'تبدیل به سفارش'
        ];

        return view('proforma_invoices.edit', compact('invoice', 'customers', 'products', 'paymentMethods', 'statuses'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);

        // اگر پیش‌فاکتور تبدیل شده باشد، اجازه ویرایش نده
        if ($invoice->status === 'converted') {
            return back()->with('error', 'امکان ویرایش پیش‌فاکتور تبدیل شده به سفارش وجود ندارد.');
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
                'payment_method' => 'nullable|string',
                'valid_until' => 'nullable|date',
                'shipping_address' => 'nullable|string',
                'billing_address' => 'nullable|string',
                'notes' => 'nullable|string',
                'customer_notes' => 'nullable|string',
                'status' => 'required|in:draft,sent,accepted,rejected,converted',
            ]);

            $totalPrice = collect($validated['items'])->sum(fn($i) => $i['quantity'] * $i['unit_price']);
            $finalPrice = $totalPrice
                - ($validated['discount'] ?? 0)
                + ($validated['tax'] ?? 0)
                + ($validated['shipping_cost'] ?? 0);

            // به‌روزرسانی پیش‌فاکتور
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
                'valid_until' => $validated['valid_until'],
                'status' => $validated['status'],
            ]);

            // حذف آیتم‌های قبلی و اضافه کردن جدید
            $invoice->items()->delete();

            foreach ($validated['items'] as $item) {
                ProformaInvoiceItem::create([
                    'proforma_invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();
            return redirect()->route('proforma_invoices.show', $invoice->id)
                ->with('success', 'پیش‌فاکتور با موفقیت بروزرسانی شد.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'خطا: ' . $e->getMessage())->withInput();
        }
    }

    public function print(string $id): View
    {
        $invoice = ProformaInvoice::with(['customer', 'items.product'])->findOrFail($id);
        return view('proforma_invoices.print', compact('invoice'));
    }

    public function convertToOrder(string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::with('items.product')->findOrFail($id);

        if ($invoice->status === 'converted') {
            return back()->with('error', 'این پیش‌فاکتور قبلاً تبدیل شده است.');
        }

        DB::beginTransaction();
        try {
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
            ]);

            foreach ($invoice->items as $item) {
                $costPrice = $item->product->cost_price ?? 0;
                $totalCost = $item->quantity * $costPrice;
                $totalPrice = $item->quantity * $item->unit_price;
                $profit = $totalPrice - $totalCost;

                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'cost_price' => $costPrice,
                    'total_price' => $totalPrice,
                    'total_cost' => $totalCost,
                    'profit' => $profit,
                ]);

                $item->product->decrement('stock_quantity', $item->quantity);
            }

            $invoice->update(['status' => 'converted', 'accepted_at' => now()]);
            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'پیش‌فاکتور با موفقیت به سفارش تبدیل شد.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'خطا در تبدیل: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:draft,sent,accepted,rejected,converted'
        ]);

        $updateData = ['status' => $validated['status']];

        // اگر وضعیت به accepted تغییر کرد، تاریخ تایید را ثبت کن
        if ($validated['status'] === 'accepted' && $invoice->status !== 'accepted') {
            $updateData['accepted_at'] = now();
        }

        // اگر وضعیت به sent تغییر کرد، تاریخ ارسال را ثبت کن
        if ($validated['status'] === 'sent' && $invoice->status !== 'sent') {
            $updateData['sent_at'] = now();
        }

        $invoice->update($updateData);

        return back()->with('success', 'وضعیت پیش‌فاکتور با موفقیت بروزرسانی شد.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $invoice = ProformaInvoice::findOrFail($id);
        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('proforma_invoices.index')
            ->with('success', 'پیش‌فاکتور حذف شد.');
    }
}
