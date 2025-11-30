<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InstallmentPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'installment_id',
        'payment_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function installment() {
        return $this->belongsTo(Installment::class);
    }

    public function payment() {
        return $this->belongsTo(Payment::class);
    }
}
