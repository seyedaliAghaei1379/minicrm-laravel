<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasAuditLog
{
    /**
     * Boot trait
     */
    protected static function bootHasAuditLog(): void
    {
        static::created(function ($model) {
            $model->logAction('created', 'ایجاد');
        });

        static::updated(function ($model) {
            $model->logAction('updated', 'ویرایش', $model->getDirty());
        });

        static::deleted(function ($model) {
            $model->logAction('deleted', 'حذف');
        });
    }

    /**
     * رابطه با لاگ‌ها
     */
    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }

    /**
     * ثبت اکشن
     */
    public function logAction(string $action, string $description, ?array $changes = null): AuditLog
    {
        return $this->auditLogs()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $changes ? array_intersect_key($this->getOriginal(), $changes) : null,
            'new_values' => $changes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * دریافت آخرین تغییرات
     */
    public function getRecentAuditLogs(int $limit = 10)
    {
        return $this->auditLogs()
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * دریافت لاگ‌های یک کاربر خاص
     */
    public function getAuditLogsByUser(int $userId)
    {
        return $this->auditLogs()
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }
}
