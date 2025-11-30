<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_id',
        'amount',
        'method',
        'status',
        'description',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'float',
        'method' => PaymentMethod::class,
    ];

    // روابط
    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function ledgerEntry() {
        return $this->hasOne(CustomerLedger::class, 'payment_id');
    }

    public function installmentPayments() {
        return $this->hasMany(InstallmentPayment::class);
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
