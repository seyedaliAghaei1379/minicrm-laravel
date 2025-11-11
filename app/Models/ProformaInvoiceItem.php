<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProformaInvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'proforma_invoice_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'notes',
        'cost_price' // اضافه کردن فیلد قیمت تمام شده
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
    ];

    public function proformaInvoice()
    {
        return $this->belongsTo(ProformaInvoice::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // محاسبه خودکار قیمت کل
    public function getTotalPriceAttribute($value)
    {
        if ($value) {
            return $value;
        }
        return $this->quantity * $this->unit_price;
    }

    // محاسبه سود
    public function getProfitAttribute()
    {
        if ($this->cost_price) {
            return ($this->unit_price - $this->cost_price) * $this->quantity;
        }
        return null;
    }

    public function getProfitMarginAttribute()
    {
        if ($this->cost_price && $this->cost_price > 0) {
            return (($this->unit_price - $this->cost_price) / $this->cost_price) * 100;
        }
        return null;
    }
}
