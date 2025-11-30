<?php

namespace App\Services;

use App\Models\CustomerLedger;

class LedgerService
{
    /**
     * ایجاد یک رکورد جدید در دفتر حساب
     */
    public function create(array $data): CustomerLedger
    {
        return CustomerLedger::create([
            'customer_id'   => $data['customer_id'],
            'order_id'      => $data['order_id'] ?? null,
            'payment_id'    => $data['payment_id'] ?? null,
            'installment_id'=> $data['installment_id'] ?? null,
            'type'          => $data['type'],
            'amount'        => $data['amount'],
            'description'   => $data['description'] ?? null,
        ]);
    }

    /**
     * بدهکار کردن مشتری بابت سفارش
     */
    public function addOrderDebit($customerId, $orderId, float $amount): CustomerLedger
    {
        return $this->create([
            'customer_id' => $customerId,
            'order_id'    => $orderId,
            'type'        => 'debit',
            'amount'      => $amount,
            'description' => "بدهکاری بابت ثبت سفارش شماره {$orderId}",
        ]);
    }

    /**
     * ثبت پرداخت مشتری (بستانکار)
     */
    public function addPaymentCredit($customerId, $paymentId, float $amount, $orderId = null): CustomerLedger
    {
        return $this->create([
            'customer_id' => $customerId,
            'payment_id'  => $paymentId,
            'order_id'    => $orderId,
            'type'        => 'credit',
            'amount'      => $amount,
            'description' => "ثبت پرداخت مشتری (Payment ID: {$paymentId})",
        ]);
    }

    /**
     * ثبت بستانکاری بابت پرداخت قسط
     */
    public function installmentPayment($customerId, $paymentId, $installmentId, float $amount): CustomerLedger
    {
        return $this->create([
            'customer_id'    => $customerId,
            'payment_id'     => $paymentId,
            'installment_id' => $installmentId,
            'type'           => 'installment-payment',
            'amount'         => $amount,
            'description'    => "پرداخت قسط (Installment ID: {$installmentId})",
        ]);
    }

    /**
     * ثبت تولید اقساط
     */
    public function installmentGeneration($customerId, $orderId, float $amount): CustomerLedger
    {
        return $this->create([
            'customer_id' => $customerId,
            'order_id'    => $orderId,
            'type'        => 'installment-generation',
            'amount'      => $amount,
            'description' => "ایجاد بدهی بابت اقساط سفارش",
        ]);
    }
}
