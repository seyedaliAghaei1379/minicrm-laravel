<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasStatus
{
    /**
     * Scope برای فیلتر بر اساس وضعیت
     */
    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope برای وضعیت‌های متعدد
     */
    public function scopeWithStatuses(Builder $query, array $statuses): Builder
    {
        return $query->whereIn('status', $statuses);
    }

    /**
     * چک کردن وضعیت خاص
     */
    public function hasStatus(string $status): bool
    {
        return $this->status === $status;
    }

    /**
     * چک کردن یکی از وضعیت‌ها
     */
    public function hasAnyStatus(array $statuses): bool
    {
        return in_array($this->status, $statuses);
    }

    /**
     * تغییر وضعیت
     */
    public function changeStatus(string $newStatus, ?string $reason = null): bool
    {
        $oldStatus = $this->status;

        if (!$this->canChangeStatusTo($newStatus)) {
            return false;
        }

        $this->status = $newStatus;
        $saved = $this->save();

        if ($saved) {
            $this->onStatusChanged($oldStatus, $newStatus, $reason);
        }

        return $saved;
    }

    /**
     * آیا می‌تونه به وضعیت جدید تغییر کنه؟
     */
    protected function canChangeStatusTo(string $newStatus): bool
    {
        if (!method_exists($this, 'getAllowedStatusTransitions')) {
            return true;
        }

        $allowed = $this->getAllowedStatusTransitions();

        return isset($allowed[$this->status]) &&
            in_array($newStatus, $allowed[$this->status]);
    }

    /**
     * Event بعد از تغییر وضعیت
     */
    protected function onStatusChanged(string $oldStatus, string $newStatus, ?string $reason): void
    {
        if (method_exists($this, 'logAction')) {
            $this->logAction('status_changed', "تغییر وضعیت از {$oldStatus} به {$newStatus}", [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $reason,
            ]);
        }
    }

    /**
     * دریافت برچسب وضعیت
     */
    public function getStatusLabelAttribute(): string
    {
        $labels = $this->getStatusLabels();
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * برچسب‌های وضعیت (override در Model)
     */
    protected function getStatusLabels(): array
    {
        return [];
    }
}
