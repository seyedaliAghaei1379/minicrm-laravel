<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog, Searchable;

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
        'status',      // 🔹 اضافه شد
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'balance' => 'decimal:2',
        'points' => 'integer',
        'birth_date' => 'date',
        'status' => 'string', // 🔹 enum (active, inactive, suspended)
    ];

    protected $searchable = ['name', 'email', 'phone', 'mobile', 'company_name', 'national_code'];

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

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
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
        return match ($this->status) {
            'active' => 'green',
            'inactive' => 'gray',
            'suspended' => 'orange',
            default => 'gray',
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match ($this->status) {
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'suspended' => 'معلق',
            default => 'نامشخص',
        };
    }

    public function getCreditStatusAttribute(): string
    {
        if ($this->balance > $this->credit_limit && $this->credit_limit > 0) {
            return 'over_limit';
        } elseif ($this->balance > 0) {
            return 'in_debt';
        }
        return 'healthy';
    }

    public function getCreditStatusColorAttribute(): string
    {
        return match ($this->credit_status) {
            'over_limit' => 'red',
            'in_debt' => 'orange',
            'healthy' => 'green',
            default => 'gray',
        };
    }

    // مهم: تبدیل خودکار شمسی → میلادی هنگام ذخیره
    public function setBirthDateAttribute($value)
    {
        if (empty($value) || $value === '0000/00/00' || $value === '//') {
            $this->attributes['birth_date'] = null;
            return;
        }

        // اگر قبلاً میلادی بود (مثل 2023-04-05) مستقیم ذخیره کن
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $this->attributes['birth_date'] = $value;
            return;
        }

        // تبدیل شمسی به میلادی (فرمت 1402/01/01 یا 1402-01-01)
        try {
            $jalali = preg_replace('#[/ -]#', '/', $value); // یکسان‌سازی جداکننده
            $date = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', $jalali)->toCarbon();
            $this->attributes['birth_date'] = $date->format('Y-m-d');
        } catch (\Exception $e) {
            $this->attributes['birth_date'] = null;
        }
    }

    // اختیاری: نمایش به صورت شمسی در جاهای دیگه
    public function getBirthDateFaAttribute()
    {
        if (!$this->birth_date) return null;
        return \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($this->birth_date));
    }

    public function getCreditStatusTextAttribute(): string
    {
        return match ($this->credit_status) {
            'over_limit' => 'بیش از سقف اعتبار',
            'in_debt' => 'بدهکار',
            'healthy' => 'سالم',
            default => 'نامشخص',
        };
    }

    // ==========================================
    // Methods
    // ==========================================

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

    public function addPoints(int $points): bool
    {
        $this->points += $points;
        return $this->save();
    }

    // ==========================================
    // Status management
    // ==========================================

    public function activate(): bool
    {
        $this->status = 'active';
        $saved = $this->save();
        if ($saved) {
            $this->logAction('activated', 'فعال شدن مشتری');
        }
        return $saved;
    }

    public function suspend(?string $reason = null): bool
    {
        $this->status = 'suspended';
        $saved = $this->save();
        if ($saved) {
            $this->logAction('suspended', $reason ?? 'تعلیق مشتری');
        }
        return $saved;
    }

    public function deactivate(): bool
    {
        $this->status = 'inactive';
        $saved = $this->save();
        if ($saved) {
            $this->logAction('deactivated', 'غیرفعال شدن مشتری');
        }
        return $saved;
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function ledgers() {
        return $this->hasMany(CustomerLedger::class);
    }

    public function installments() {
        return $this->hasMany(Installment::class);
    }

// مانده حساب داینامیک
    public function getBalanceAttribute() {
        $debits = $this->ledgers()->whereIn('type', [
            'debit',
            'adjustment-increase',
            'installment-generation'
        ])->sum('amount');

        $credits = $this->ledgers()->whereIn('type', [
            'credit',
            'refund',
            'adjustment-decrease',
            'installment-payment'
        ])->sum('amount');

        return $debits - $credits;
    }

}
