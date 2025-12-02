<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Customer;
use App\Models\Order;
use App\Services\InstallmentService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    protected InstallmentService $installmentService;
    protected PaymentService $paymentService;

    public function __construct(
        InstallmentService $installmentService,
        PaymentService $paymentService
    ) {
        $this->installmentService = $installmentService;
        $this->paymentService = $paymentService;
    }

    /**
     * نمایش فرم ایجاد قسط جدید
     */
    public function create(): View
    {
        $customers = Customer::active()->get();
        $orders = Order::where('payment_status', '!=', 'paid')->get();

        // اگر customer_id در query string وجود دارد
        $selectedCustomer = null;
        if (request()->has('customer_id')) {
            $selectedCustomer = Customer::find(request('customer_id'));
        }

        return view('installments.create', compact('customers', 'orders', 'selectedCustomer'));
    }

    /**
     * ذخیره قسط جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:1',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,partial,paid,overdue',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            // ایجاد قسط
            $installment = Installment::create([
                'customer_id' => $validated['customer_id'],
                'order_id' => $validated['order_id'],
                'amount' => $validated['amount'],
                'paid_amount' => $validated['paid_amount'] ?? 0,
                'due_date' => $validated['due_date'],
                'status' => $validated['status'],
                'description' => $validated['description'],
            ]);

            // ثبت در دفتر حساب
            $this->installmentService->createInstallments(
                $validated['customer_id'],
                $validated['order_id'],
                [[
                    'amount' => $validated['amount'],
                    'due_date' => $validated['due_date'],
                    'description' => $validated['description'] ?? 'قسط جدید'
                ]]
            );

            return redirect()->route('installments.show', $installment->id)
                ->with('success', 'قسط با موفقیت ایجاد شد.');

        } catch (\Exception $e) {
            return back()->with('error', 'خطا در ایجاد قسط: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * نمایش فرم ویرایش قسط
     */
    public function edit(Installment $installment): View
    {
        $installment->load(['customer', 'order']);
        $customers = Customer::active()->get();
        $orders = Order::where('customer_id', $installment->customer_id)->get();

        return view('installments.edit', compact('installment', 'customers', 'orders'));
    }

    /**
     * بروزرسانی قسط
     */
    public function update(Request $request, Installment $installment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,partial,paid,overdue',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            // محاسبه تغییرات برای دفتر حساب
            $amountChanged = $installment->amount != $validated['amount'];
            $oldAmount = $installment->amount;

            $installment->update([
                'amount' => $validated['amount'],
                'paid_amount' => $validated['paid_amount'] ?? $installment->paid_amount,
                'due_date' => $validated['due_date'],
                'status' => $validated['status'],
                'description' => $validated['description'],
            ]);

            // اگر مبلغ تغییر کرده، دفتر حساب را به‌روزرسانی کن
            if ($amountChanged) {
                // حذف رکورد قبلی از دفتر حساب
                $installment->ledgerEntries()->delete();

                // ایجاد رکورد جدید
                $this->installmentService->createInstallments(
                    $installment->customer_id,
                    $installment->order_id,
                    [[
                        'amount' => $validated['amount'],
                        'due_date' => $validated['due_date'],
                        'description' => $validated['description'] ?? 'قسط ویرایش شده'
                    ]]
                );
            }

            return redirect()->route('installments.show', $installment->id)
                ->with('success', 'قسط با موفقیت بروزرسانی شد.');

        } catch (\Exception $e) {
            return back()->with('error', 'خطا در بروزرسانی قسط: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * حذف قسط
     */
    public function destroy(Installment $installment)
    {
        try {
            // حذف از دفتر حساب
            $installment->ledgerEntries()->delete();

            // حذف قسط
            $installment->delete();

            return redirect()->route('installments.index')
                ->with('success', 'قسط با موفقیت حذف شد.');

        } catch (\Exception $e) {
            return back()->with('error', 'خطا در حذف قسط: ' . $e->getMessage());
        }
    }

    /**
     * نمایش لیست اقساط
     */
    public function index(Request $request)
    {
        $query = Installment::with(['customer', 'order', 'payments.payment'])
            ->latest();

        // فیلترها
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('customer', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                })->orWhereHas('order', function($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('due_date_from')) {
            $query->where('due_date', '>=', $request->due_date_from);
        }

        if ($request->filled('due_date_to')) {
            $query->where('due_date', '<=', $request->due_date_to);
        }

        $installments = $query->paginate($request->per_page ?? 15);

        // آمارها
        $totalInstallments = Installment::count();
        $unpaidInstallments = Installment::where('status', 'unpaid')->count();
        $overdueInstallments = Installment::where('status', 'overdue')->count();
        $totalAmount = Installment::sum('amount');

        $customers = Customer::active()->get();

        return view('installments.index', compact(
            'installments',
            'totalInstallments',
            'unpaidInstallments',
            'overdueInstallments',
            'totalAmount',
            'customers'
        ));
    }

    /**
     * نمایش جزئیات یک قسط
     */
    public function show(Installment $installment)
    {
        $installment->load(['customer', 'order', 'payments.payment', 'ledgerEntries']);

        return view('installments.show', compact('installment'));
    }

    /**
     * پرداخت قسط
     */
//    public function pay(Installment $installment, Request $request)
//    {
//        Log::info('data', $request->all());
//        $data = $request->validate([
//            'amount'     => 'required|numeric|min:1',
//            'method'     => 'required|string',
//            'description'=> 'nullable|string'
//        ]);
//
//        try {
//            // پرداخت قسط از طریق PaymentService
//            $payment = $this->paymentService->recordPayment([
//                'customer_id'    => $installment->customer_id,
//                'order_id'       => $installment->order_id,
//                'installment_id' => $installment->id,
//                'amount'         => $data['amount'],
//                'method'         => $data['method'],
//                'description'    => $data['description'] ?? null,
//            ]);
//
//            return response()->json([
//                'message' => 'پرداخت قسط با موفقیت ثبت شد',
//                'data'    => $payment
//            ]);
//
//        } catch (\Exception $e) {
//            return response()->json([
//                'message' => 'خطا در ثبت پرداخت: ' . $e->getMessage()
//            ], 500);
//        }
//    }

    public function pay(Installment $installment, Request $request)
    {
        Log::info('data', $request->all());

        $data = $request->validate([
            'amount'     => 'required|numeric|min:1',
            'method'     => 'required|string',
            'description'=> 'nullable|string'
        ]);

        try {
            // ➤ ثبت پرداخت قسط از طریق InstallmentService
            app(InstallmentService::class)->payInstallment(
                $installment,
                $data['amount'],
                $data['method'],
                $data['description'] ?? ''
            );

            return response()->json([
                'message' => 'پرداخت قسط با موفقیت ثبت شد',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'خطا در ثبت پرداخت: ' . $e->getMessage()
            ], 500);
        }
    }

}
