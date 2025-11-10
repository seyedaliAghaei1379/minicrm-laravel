<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'mobile',
        'national_code',
        'address',
        'city',
        'postal_code',
        'country',
        'company_name',
        'economic_code',
        'registration_number',
        'type',
        'credit_limit',
        'balance',
        'points',
        'birth_date',
        'notes',
        'is_active'
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'balance' => 'decimal:2',
        'points' => 'integer',
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];

    // اسکوپ برای مشتریان فعال
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // اسکوپ برای جستجو
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%")
            ->orWhere('mobile', 'like', "%{$search}%")
            ->orWhere('company_name', 'like', "%{$search}%");
    }

    // اسکوپ برای نوع مشتری
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // دسترسی‌های محاسباتی
    public function getTotalOrdersAttribute()
    {
        return $this->orders()->count();
    }

    public function getTotalSpentAttribute()
    {
        return $this->orders()->sum('total_price');
    }

    public function getAverageOrderValueAttribute()
    {
        $totalOrders = $this->total_orders;
        return $totalOrders > 0 ? $this->total_spent / $totalOrders : 0;
    }

    public function getStatusColorAttribute()
    {
        return $this->is_active ? 'green' : 'gray';
    }

    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getCreditStatusColorAttribute()
    {
        if ($this->balance > $this->credit_limit) {
            return 'red'; // بیش از سقف اعتبار
        } elseif ($this->balance > 0) {
            return 'orange'; // بدهکار
        } else {
            return 'green'; // بدون بدهی
        }
    }

    public function getCreditStatusTextAttribute()
    {
        if ($this->balance > $this->credit_limit) {
            return 'بیش از سقف';
        } elseif ($this->balance > 0) {
            return 'بدهکار';
        } else {
            return 'سالم';
        }
    }
}
