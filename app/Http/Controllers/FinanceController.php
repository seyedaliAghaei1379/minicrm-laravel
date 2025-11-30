<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerLedger;
use App\Services\CustomerFinanceService;
use Illuminate\View\View;

class FinanceController extends Controller
{
    protected CustomerFinanceService $finance;

    public function __construct(CustomerFinanceService $finance)
    {
        $this->finance = $finance;
    }

    /**
     * نمایش صفحه خلاصه مالی مشتری
     */
    public function summary(Customer $customer): View
    {
        // دریافت خلاصه مالی از سرویس
        $summary = $this->finance->getFinancialSummary($customer);

        // دریافت آخرین تراکنش‌ها
        $recentTransactions = CustomerLedger::where('customer_id', $customer->id)
            ->with(['order', 'payment', 'installment'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('finance.summary', [
            'customer' => $customer,
            'summary' => $summary,
            'recentTransactions' => $recentTransactions
        ]);
    }
}
