<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\HasAuditLog;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes, HasStatus, HasAuditLog, Searchable;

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
        'type', // individual, company
        'credit_limit',
        'balance',
        'points',
        'birth_date',
        'notes',
        'status', // active, inactive, blocked
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'balance' => 'decimal:2',
        'points' => 'integer',
        'birth_date' => 'date',
    ];

    protected $searchable = ['name', 'email', 'phone', 'mobile', 'company_name', 'national_code'];

    /**
     * برچسب‌های وضعیت
     */
    protected function getStatusLabels(): array
    {
        return [
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'blocked' => 'مسدود شده',
        ];
    }

    /**
     * وضعیت‌های مجاز برای تغییر
     */
    protected function getAllowedStatusTransitions(): array
    {
        return [
            'active' => ['inactive', 'blocked'],
            'inactive' => ['active', 'blocked'],
            'blocked' => ['active'],
        ];
    }

    // ==========================================
    // Relations
    // ==========================================

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function proformaInvoices()
    {
        return $this->hasMany(ProformaInvoice::class);
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeWithDebt($query)
    {
        return $query->where('balance', '>', 0);
    }

    public function scopeOverCreditLimit($query)
    {
        return $query->whereRaw('balance > credit_limit');
    }

    // ==========================================
    // Accessors & Mutators
    // ==========================================

    public function getTotalOrdersAttribute(): int
    {
        return $this->orders()->count();
    }

    public function getTotalSpentAttribute(): float
    {
        return (float) $this->orders()
            ->where('payment_status', 'paid')
            ->sum('final_price');
    }

    public function getAverageOrderValueAttribute(): float
    {
        $totalOrders = $this->total_orders;
        return $totalOrders > 0 ? $this->total_spent / $totalOrders : 0;
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'green',
            'inactive' => 'gray',
            'blocked' => 'red',
            default => 'gray'
        };
    }

    public function getCreditStatusAttribute(): string
    {
        if ($this->balance > $this->credit_limit) {
            return 'over_limit';
        } elseif ($this->balance > 0) {
            return 'in_debt';
        }
        return 'healthy';
    }

    public function getCreditStatusColorAttribute(): string
    {
        return match($this->credit_status) {
            'over_limit' => 'red',
            'in_debt' => 'orange',
            'healthy' => 'green',
            default => 'gray'
        };
    }

    public function getCreditStatusTextAttribute(): string
    {
        return match($this->credit_status) {
            'over_limit' => 'بیش از سقف اعتبار',
            'in_debt' => 'بدهکار',
            'healthy' => 'سالم',
            default => 'نامشخص'
        };
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * افزایش بدهی
     */
    public function increaseBalance(float $amount, ?string $description = null): bool
    {
        $this->balance += $amount;
        $saved = $this->save();

        if ($saved) {
            $this->logAction('balance_increased', $description ?? 'افزایش بدهی', [
                'amount' => $amount,
                'new_balance' => $this->balance,
            ]);
        }

        return $saved;
    }

    /**
     * کاهش بدهی
     */
    public function decreaseBalance(float $amount, ?string $description = null): bool
    {
        $this->balance = max(0, $this->balance - $amount);
        $saved = $this->save();

        if ($saved) {
            $this->logAction('balance_decreased', $description ?? 'کاهش بدهی', [
                'amount' => $amount,
                'new_balance' => $this->balance,
            ]);
        }

        return $saved;
    }

    /**
     * افزایش امتیاز
     */
    public function addPoints(int $points): bool
    {
        $this->points += $points;
        return $this->save();
    }
}
