<?php

namespace App\Services;

use App\Models\CustomerLedger;
use Illuminate\Support\Facades\Log;

class CustomerLedgerService
{
    /**
     * محاسبه مانده فعلی حساب مشتری
     */
    private function calculateBalance(int $customerId): float
    {
        $lastEntry = CustomerLedger::where('customer_id', $customerId)
            ->orderBy('id', 'desc')
            ->first();

        return $lastEntry ? $lastEntry->balance : 0;
    }

    /**
     * ثبت فروش (بدهکاری)
     */
    public function recordSale(
        int $customerId,
        int $orderId,
        float $amount,
        string $description = ''
    ): CustomerLedger {
        $currentBalance = $this->calculateBalance($customerId);
        $newBalance = $currentBalance + $amount; // بدهکار → افزایش بدهی

        return CustomerLedger::create([
            'customer_id' => $customerId,
            'order_id' => $orderId,
            'type' => 'debit',
            'amount' => $amount,
            'balance' => $newBalance,
            'description' => $description ?: "ثبت سفارش",
        ]);
    }

    /**
     * ثبت پرداخت (بستانکاری)
     */
    public function recordPayment(
        int $customerId,
        int $paymentId,
        float $amount,
        ?string $description = null,
        ?int $orderId = null
    ): CustomerLedger {
        $currentBalance = $this->calculateBalance($customerId);
        $newBalance = $currentBalance - $amount; // بستانکار → کاهش بدهی

        return CustomerLedger::create([
            'customer_id' => $customerId,
            'order_id' => $orderId,
            'payment_id' => $paymentId,
            'type' => 'credit',
            'amount' => $amount,
            'balance' => $newBalance,
            'description' => $description ?: "دریافت وجه",
        ]);
    }

    /**
     * ثبت ایجاد قسط
     */
    public function recordInstallmentGeneration(
        int $customerId,
        int $orderId,
        int $installmentId,
        float $amount,
        string $description = ''
    ): CustomerLedger {
        $currentBalance = $this->calculateBalance($customerId);

        return CustomerLedger::create([
            'customer_id' => $customerId,
            'order_id' => $orderId,
            'installment_id' => $installmentId,
            'type' => 'installment-generation',
            'amount' => $amount,
            'balance' => $currentBalance,
            'description' => $description ?: "ایجاد قسط",
        ]);
    }

    /**
     * ثبت پرداخت قسط
     */
    public function recordInstallmentPayment(
        int $customerId,
        int $installmentId,
        int $paymentId,
        float $amount,
        string $description = ''
    ): CustomerLedger {
        $currentBalance = $this->calculateBalance($customerId);
        $newBalance = $currentBalance - $amount;

        return CustomerLedger::create([
            'customer_id' => $customerId,
            'installment_id' => $installmentId,
            'payment_id' => $paymentId,
            'type' => 'installment-payment',
            'amount' => $amount,
            'balance' => $newBalance,
            'description' => $description ?: "پرداخت قسط",
        ]);
    }

    /**
     * دریافت گزارش حساب مشتری
     */
    public function getCustomerStatement(int $customerId, ?string $fromDate = null, ?string $toDate = null)
    {
        $query = CustomerLedger::where('customer_id', $customerId)
            ->with(['order', 'payment', 'installment'])
            ->orderBy('created_at');

        if ($fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        return $query->get();
    }

    /**
     * دریافت مانده فعلی
     */
    public function getCurrentBalance(int $customerId): float
    {
        return $this->calculateBalance($customerId);
    }
}
