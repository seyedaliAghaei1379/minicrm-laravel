<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'tax_number',
        'contact_person',
        'website',
        'notes',
        'is_active',
        'balance',
        'payment_terms'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'balance' => 'decimal:2',
    ];

    // اسکوپ برای تامین‌کنندگان فعال
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // اسکوپ برای جستجو
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('company_name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%");
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // دسترسی‌های محاسباتی
    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    public function getTotalProductsValueAttribute()
    {
        return $this->products()->sum('stock_quantity');
    }

    public function getStatusColorAttribute()
    {
        return $this->is_active ? 'green' : 'gray';
    }

    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }
}
