<?php

namespace App\Services;

use App\Models\Installment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InstallmentService
{
    protected $ledgerService;

    public function __construct(CustomerLedgerService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }

    /**
     * ایجاد اقساط برای سفارش
     */
    public function createInstallments(
        int $customerId,
        int $orderId,
        array $installmentsData,
        float $totalAmount
    ): array {
        DB::beginTransaction();

        try {
            // ✅ 1. بررسی مجموع مبالغ
            $sumInstallments = array_sum(array_column($installmentsData, 'amount'));

            if (abs($sumInstallments - $totalAmount) > 0.01) {
                throw new \Exception(
                    "مجموع اقساط ($sumInstallments) با مبلغ کل ($totalAmount) برابر نیست"
                );
            }

            $installments = [];
            $installmentNumber = 1;

            foreach ($installmentsData as $data) {
                // ✅ 2. ایجاد قسط
                $installment = Installment::create([
                    'customer_id' => $customerId,
                    'order_id' => $orderId,
                    'installment_number' => $installmentNumber++,
                    'amount' => $data['amount'],
                    'paid_amount' => 0,
                    'due_date' => $data['due_date'],
                    'status' => 'unpaid',
                    'description' => $data['description'] ?? "قسط شماره {$installmentNumber}",
                ]);

                // ✅ 3. ثبت در دفتر (فقط برای اطلاع)
                $this->ledgerService->recordInstallmentGeneration(
                    $customerId,
                    $orderId,
                    $installment->id,
                    $installment->amount,
                    "ایجاد قسط #{$installment->installment_number}"
                );

                $installments[] = $installment;
            }

            DB::commit();

            Log::info("Installments created", [
                'customer_id' => $customerId,
                'order_id' => $orderId,
                'count' => count($installments),
                'total_amount' => $totalAmount,
            ]);

            return $installments;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to create installments", [
                'error' => $e->getMessage(),
                'customer_id' => $customerId,
                'order_id' => $orderId,
            ]);
            throw $e;
        }
    }

    /**
     * پرداخت قسط
     */
    public function payInstallment(
        Installment $installment,
        float $amount,
        string $paymentMethod,
        string $description = ''
    ): bool {
        DB::beginTransaction();

        try {
            if ($installment->status === 'paid') {
                throw new \Exception('این قسط قبلاً پرداخت شده است');
            }

            if ($amount > ($installment->amount - $installment->paid_amount)) {
                throw new \Exception('مبلغ پرداخت بیش از مانده قسط است');
            }

            // ✅ 1. ثبت پرداخت اصلی
            $payment = app(PaymentService::class)->recordPayment([
                'customer_id' => $installment->customer_id,
                'order_id' => $installment->order_id,
                'amount' => $amount,
                'method' => $paymentMethod,
                'description' => $description ?: "پرداخت قسط #{$installment->installment_number}",
                'payment_date' => now(),
            ]);

            // ✅ 2. ثبت پرداخت قسط
            $installment->payments()->create([
                'payment_id' => $payment->id,
                'amount' => $amount,
                'payment_date' => now(),
            ]);

            // ✅ 3. بروزرسانی وضعیت قسط
            $installment->paid_amount += $amount;

            if ($installment->paid_amount >= $installment->amount) {
                $installment->status = 'paid';
            } elseif ($installment->paid_amount > 0) {
                $installment->status = 'partial';
            }

            $installment->save();

            DB::commit();

            Log::info("Installment payment recorded", [
                'installment_id' => $installment->id,
                'amount' => $amount,
                'status' => $installment->status,
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to pay installment", [
                'error' => $e->getMessage(),
                'installment_id' => $installment->id,
            ]);
            throw $e;
        }
    }
}
