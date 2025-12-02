<?php
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/customers/{customer}/orders', function (App\Models\Customer $customer) {
        return $customer->orders()
            ->select('id', 'order_number', 'final_price', 'payment_status')
            ->whereNotIn('payment_status', ['paid'])
            ->latest()
            ->limit(20)
            ->get();
    });
})

?>
