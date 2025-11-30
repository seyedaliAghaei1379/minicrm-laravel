<?php

namespace App\Services;

use App\Models\Customer;

class CustomerFinanceService
{
    /**
     * مانده حساب (از Ledger)
     */
    public function getBalance(Customer $customer): float
    {
        return $customer->balance;
    }

    /**
     * جمع بدهی کل مشتری
     */
    public function getTotalDebit(Customer $customer): float
    {
        return $customer->ledgers()
            ->whereIn('type', ['debit', 'adjustment-increase', 'installment-generation'])
            ->sum('amount');
    }

    /**
     * جمع بستانکاری کل مشتری
     */
    public function getTotalCredit(Customer $customer): float
    {
        return $customer->ledgers()
            ->whereIn('type', ['credit', 'refund', 'adjustment-decrease', 'installment-payment'])
            ->sum('amount');
    }

    /**
     * خلاصه پروفایل مالی مشتری
     */
    public function getFinancialSummary(Customer $customer): array
    {
        return [
            'balance'         => $this->getBalance($customer),
            'total_debit'     => $this->getTotalDebit($customer),
            'total_credit'    => $this->getTotalCredit($customer),
            'pending_orders'  => $customer->orders()->where('payment_status', 'pending')->count(),
            'unpaid_installments' => $customer->installments()->where('status', '!=', 'paid')->count(),
        ];
    }
}
