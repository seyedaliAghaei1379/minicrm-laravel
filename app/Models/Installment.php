<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Installment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_id',
        'amount',
        'installment_number',
        'paid_amount',
        'due_date',
        'status',
        'description',
    ];

    protected $casts = [
        'amount' => 'float',
        'paid_amount' => 'float',
        'due_date' => 'date',
    ];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function payments() {
        return $this->hasMany(InstallmentPayment::class);
    }

    public function ledgerEntries() {
        return $this->hasMany(CustomerLedger::class, 'installment_id');
    }

    // مانده قسط
    public function getRemainingAttribute() {
        return max(0, $this->amount - $this->paid_amount);
    }

    // وضعیت داینامیک
    public function refreshStatus() {
        if ($this->paid_amount == 0) {
            $this->status = 'unpaid';
        } elseif ($this->paid_amount > 0 && $this->paid_amount < $this->amount) {
            $this->status = 'partial';
        } elseif ($this->paid_amount >= $this->amount) {
            $this->status = 'paid';
        }

        // وضعیت دیرکرد
        if ($this->status !== 'paid' && $this->due_date->isPast()) {
            $this->status = 'overdue';
        }

        $this->save();
    }
}
