<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomerLedger extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_id',
        'payment_id',
        'installment_id',
        'type',
        'amount',
        'description',
        'balance'
    ];

    protected $casts = [
        'amount' => 'float',
        'balance' => 'float',
    ];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function payment() {
        return $this->belongsTo(Payment::class);
    }

    public function installment() {
        return $this->belongsTo(Installment::class);
    }
}
