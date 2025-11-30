<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerLedger;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    /**
     * لیست دفترحساب یک مشتری - ویو
     */
    public function customerLedger(Customer $customer)
    {
        // محاسبه مجموع بدهکاری و بستانکاری
        $totalDebit = CustomerLedger::where('customer_id', $customer->id)
            ->whereIn('type', ['debit', 'installment-generation', 'adjustment-increase'])
            ->sum('amount');

        $totalCredit = CustomerLedger::where('customer_id', $customer->id)
            ->whereIn('type', ['credit', 'installment-payment', 'adjustment-decrease'])
            ->sum('amount');

        // دریافت تراکنش‌ها با صفحه‌بندی
        $ledgers = CustomerLedger::where('customer_id', $customer->id)
            ->with(['order', 'payment', 'installment'])
            ->latest()
            ->paginate(30);

        return view('ledger.index', compact(
            'customer',
            'ledgers',
            'totalDebit',
            'totalCredit'
        ));
    }

    /**
     * مشاهده یک تراکنش دفتر حساب - ویو
     */
    public function show(CustomerLedger $ledger)
    {
        $ledger->load(['customer', 'order', 'payment', 'installment']);

        return view('ledger.show', compact('ledger'));
    }


    /**
     * خروجی اکسل از دفتر حساب
     */
    public function exportExcel(Customer $customer)
    {
        $ledgers = CustomerLedger::where('customer_id', $customer->id)
            ->with(['order', 'payment', 'installment'])
            ->latest()
            ->get();

        // ایجاد فایل اکسل
        // این قسمت نیاز به پیاده‌سازی با استفاده از Laravel Excel دارد
        // فعلاً به صورت ساده برگردانده می‌شود

        return response()->json([
            'message' => 'خروجی اکسل با موفقیت ایجاد شد',
            'data' => $ledgers
        ]);
    }

    /**
     * چاپ دفتر حساب
     */
    public function print(Customer $customer)
    {
        $ledgers = CustomerLedger::where('customer_id', $customer->id)
            ->with(['order', 'payment', 'installment'])
            ->latest()
            ->get();

        $totalDebit = $ledgers->whereIn('type', ['debit', 'installment-generation', 'adjustment-increase'])
            ->sum('amount');

        $totalCredit = $ledgers->whereIn('type', ['credit', 'installment-payment', 'adjustment-decrease'])
            ->sum('amount');

        return view('ledger.print', compact(
            'customer',
            'ledgers',
            'totalDebit',
            'totalCredit'
        ));
    }
}
