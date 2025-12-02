<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Customer;
use App\Models\Order;
use App\Services\CustomerLedgerService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use App\Enums\PaymentMethod;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * لیست پرداخت‌ها
     */
    public function index(Request $request)
    {
        $query = Payment::with(['customer', 'order', 'creator']);

        // فیلتر بر اساس مشتری
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // فیلتر بر اساس سفارش
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        // فیلتر بر اساس متد پرداخت
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر بر اساس تاریخ (از - تا)
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhereHas('customer', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $payments = $query->paginate(20);
        $customers = Customer::select('id', 'name')->get();
        $methods = PaymentMethod::cases();

        return view('payments.index', compact('payments', 'customers', 'methods'));
    }

    /**
     * فرم ایجاد پرداخت جدید
     */
    public function create(Request $request)
    {
        $customers = Customer::select('id', 'name')->get();
        $orders = [];

        // اگر از صفحه سفارش آمده
        if ($request->filled('order_id')) {
            $order = Order::with('customer')->findOrFail($request->order_id);
            $orders = [$order];
        }

        $methods = PaymentMethod::cases();

        return view('payments.create', compact('customers', 'orders', 'methods'));
    }

    /**
     * ثبت پرداخت جدید
     */
    public function store(Request $request)
    {
        // حذف کاما و فرمت از مبلغ
        $cleanAmount = (float) str_replace(',', '', $request->amount);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => [
                'required',
                'numeric',
                'min:1',
                function ($attribute, $value, $fail) use ($cleanAmount) {
                    if ($cleanAmount <= 0) {
                        $fail('مبلغ باید بیشتر از صفر باشد.');
                    }
                },
            ],
            'method' => 'required|string|in:' . implode(',', array_column(\App\Enums\PaymentMethod::cases(), 'value')),
            'description' => 'nullable|string|max:500',
        ], [
            'customer_id.required' => 'انتخاب مشتری الزامی است.',
            'amount.required' => 'وارد کردن مبلغ الزامی است.',
            'amount.min' => 'مبلغ باید بیشتر از صفر باشد.',
            'method.required' => 'انتخاب روش پرداخت الزامی است.',
        ]);

        try {
            \DB::beginTransaction();

            // ✅ 1. ایجاد پرداخت
            $payment = Payment::create([
                'customer_id' => $validated['customer_id'],
                'order_id' => $validated['order_id'] ?? null,
                'amount' => $cleanAmount,
                'method' => $validated['method'],
                'status' => 'confirmed',
                'description' => $validated['description'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // ✅ 2. ثبت در دفتر حساب
            app(CustomerLedgerService::class)->recordPayment(
                $payment->customer_id,
                $payment->id,
                $payment->amount,
                $payment->description ?? 'دریافت وجه',
                $payment->order_id
            );

            \DB::commit();

            return redirect()
                ->route('payments.show', $payment)
                ->with('success', '✅ پرداخت با موفقیت ثبت شد');

        } catch (\Exception $e) {
            \DB::rollBack();

            Log::error('Payment creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $validated
            ]);

            return back()
                ->withInput()
                ->with('error', '❌ خطا در ثبت پرداخت: ' . $e->getMessage());
        }
    }




    /**
     * نمایش جزئیات یک پرداخت
     */
    public function show(Payment $payment)
    {
        $payment->load([
            'customer',
            'order',
            'ledgerEntry',
            'installmentPayments.installment',
            'creator'
        ]);

        return view('payments.show', compact('payment'));
    }

    /**
     * فرم ویرایش پرداخت
     */
    public function edit(Payment $payment)
    {
        $customers = Customer::select('id', 'name')->get();
        $methods = PaymentMethod::cases();

        return view('payments.edit', compact('payment', 'customers', 'methods'));
    }

    /**
     * ویرایش پرداخت (فقط توضیحات)
     */
    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'description' => 'nullable|string|max:500',
        ]);

        $payment->update($data);

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'پرداخت با موفقیت به‌روزرسانی شد');
    }

    /**
     * لغو پرداخت
     */
    public function cancel(Payment $payment)
    {
        if ($payment->installmentPayments()->exists()) {
            return back()->with('error', 'این پرداخت به اقساط متصل است و نمی‌توان آن را لغو کرد');
        }

        $payment->update(['status' => 'cancelled']);

        return redirect()
            ->route('payments.index')
            ->with('success', 'پرداخت با موفقیت لغو شد');
    }

    /**
     * حذف پرداخت
     */
    public function destroy(Payment $payment)
    {
        if ($payment->installmentPayments()->exists()) {
            return back()->with('error', 'این پرداخت به اقساط متصل است و نمی‌توان آن را حذف کرد');
        }

        if ($payment->ledgerEntry) {
            return back()->with('error', 'این پرداخت دارای سند حسابداری است. ابتدا سند را حذف کنید');
        }

        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'پرداخت با موفقیت حذف شد');
    }

    /**
     * گزارش آماری پرداخت‌ها
     */
    public function statistics(Request $request)
    {
        $query = Payment::query();

        // فیلتر تاریخ
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // فیلتر مشتری
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $stats = [
            'total_payments' => $query->clone()->count(),
            'total_amount' => $query->clone()->sum('amount'),
            'confirmed_amount' => $query->clone()->where('status', 'confirmed')->sum('amount'),
            'cancelled_amount' => $query->clone()->where('status', 'cancelled')->sum('amount'),
            'by_method' => $query->clone()
                ->select('method', \DB::raw('COUNT(*) as count, SUM(amount) as total'))
                ->groupBy('method')
                ->get(),
            'average_payment' => $query->clone()->avg('amount'),
            'max_payment' => $query->clone()->max('amount'),
            'min_payment' => $query->clone()->min('amount'),
        ];

        $customers = Customer::select('id', 'name')->get();

        return view('payments.statistics', compact('stats', 'customers'));
    }

    /**
     * پرداخت‌های یک مشتری
     */
    public function customerPayments(Customer $customer, Request $request)
    {
        $query = Payment::where('customer_id', $customer->id)
            ->with(['order', 'creator']);

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $payments = $query->latest()->paginate(20);

        return view('payments.customer', compact('customer', 'payments'));
    }
}
