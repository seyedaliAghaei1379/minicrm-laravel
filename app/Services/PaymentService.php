<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $ledgerService;

    public function __construct(CustomerLedgerService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }

    /**
     * ثبت پرداخت جدید
     */
    public function recordPayment(array $data): Payment
    {
        DB::beginTransaction();

        try {
            // ✅ 1. ایجاد پرداخت
            $payment = Payment::create([
                'customer_id' => $data['customer_id'],
                'order_id' => $data['order_id'] ?? null,
                'amount' => $data['amount'],
                'method' => $data['method'],
                'status' => $data['status'] ?? 'confirmed',
                'payment_date' => $data['payment_date'] ?? now(),
                'description' => $data['description'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // ✅ 2. ثبت در دفتر حساب (بستانکاری)
            $this->ledgerService->recordPayment(
                $payment->customer_id,
                $payment->id,
                $payment->amount,
                $payment->description,
                $payment->order_id
            );

            DB::commit();

            Log::info("Payment recorded", [
                'payment_id' => $payment->id,
                'customer_id' => $payment->customer_id,
                'amount' => $payment->amount,
            ]);

            return $payment;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to record payment", [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * لغو پرداخت
     */
    public function cancelPayment(Payment $payment, string $reason = ''): bool
    {
        if ($payment->status === 'cancelled') {
            throw new \Exception('این پرداخت قبلاً لغو شده است');
        }

        DB::beginTransaction();

        try {
            // ✅ 1. لغو پرداخت
            $payment->update([
                'status' => 'cancelled',
                'description' => $payment->description . " | لغو شد: $reason",
            ]);

            // ✅ 2. برگشت در دفتر (بدهکاری معکوس)
            $this->ledgerService->recordSale(
                $payment->customer_id,
                $payment->order_id,
                $payment->amount,
                "لغو پرداخت #{$payment->id}: $reason"
            );

            DB::commit();

            Log::info("Payment cancelled", [
                'payment_id' => $payment->id,
                'reason' => $reason,
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to cancel payment", [
                'error' => $e->getMessage(),
                'payment_id' => $payment->id,
            ]);
            throw $e;
        }
    }
}
