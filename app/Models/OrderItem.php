<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class OrderItem extends Model
    {
        use HasFactory;

        protected $fillable = [
            'order_id',
            'product_id',
            'quantity',
            'unit_price',
            'cost_price',
            'total_price',
            'total_cost',
            'profit',
            'notes'
        ];

        protected $casts = [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'profit' => 'decimal:2',
        ];

        public function order()
        {
            return $this->belongsTo(Order::class);
        }

        public function product()
        {
            return $this->belongsTo(Product::class);
        }

        // دسترسی برای نام محصول
        public function getProductNameAttribute()
        {
            return $this->product->name;
        }

        public function getProductSkuAttribute()
        {
            return $this->product->sku;
        }

        // محاسبه خودکار سود
        public function getProfitMarginAttribute()
        {
            if ($this->cost_price && $this->cost_price > 0) {
                return (($this->unit_price - $this->cost_price) / $this->cost_price) * 100;
            }
            return 0;
        }
    }
