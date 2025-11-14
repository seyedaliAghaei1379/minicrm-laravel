<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

trait HasApproval
{
    /**
     * رابطه با کاربر تاییدکننده
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope برای موارد تایید شده
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->whereNotNull('approved_by')
            ->whereNotNull('approved_at');
    }

    /**
     * Scope برای موارد در انتظار تایید
     */
    public function scopePendingApproval(Builder $query): Builder
    {
        return $query->whereNull('approved_by')
            ->whereNull('approved_at');
    }

    /**
     * تایید
     */
    public function approve(int $userId = null, ?string $notes = null): bool
    {
        if ($this->isApproved()) {
            return false;
        }

        $this->approved_by = $userId ?? auth()->id();
        $this->approved_at = now();

        if (property_exists($this, 'approval_notes')) {
            $this->approval_notes = $notes;
        }

        $saved = $this->save();

        if ($saved) {
            $this->onApproved();
        }

        return $saved;
    }

    /**
     * رد تایید
     */
    public function reject(?string $reason = null): bool
    {
        if ($this->isApproved()) {
            return false;
        }

        if (property_exists($this, 'rejection_reason')) {
            $this->rejection_reason = $reason;
        }

        if (property_exists($this, 'rejected_at')) {
            $this->rejected_at = now();
        }

        if (property_exists($this, 'rejected_by')) {
            $this->rejected_by = auth()->id();
        }

        $saved = $this->save();

        if ($saved) {
            $this->onRejected($reason);
        }

        return $saved;
    }

    /**
     * لغو تایید
     */
    public function revokeApproval(?string $reason = null): bool
    {
        if (!$this->isApproved()) {
            return false;
        }

        $this->approved_by = null;
        $this->approved_at = null;

        if (property_exists($this, 'revocation_reason')) {
            $this->revocation_reason = $reason;
        }

        $saved = $this->save();

        if ($saved) {
            $this->onApprovalRevoked($reason);
        }

        return $saved;
    }

    /**
     * چک تایید شده بودن
     */
    public function isApproved(): bool
    {
        return !is_null($this->approved_by) && !is_null($this->approved_at);
    }

    /**
     * چک انتظار تایید
     */
    public function isPendingApproval(): bool
    {
        return !$this->isApproved();
    }

    /**
     * Event بعد از تایید
     */
    protected function onApproved(): void
    {
        if (method_exists($this, 'logAction')) {
            $this->logAction('approved', 'تایید شد');
        }
    }

    /**
     * Event بعد از رد
     */
    protected function onRejected(?string $reason): void
    {
        if (method_exists($this, 'logAction')) {
            $this->logAction('rejected', 'رد شد', ['reason' => $reason]);
        }
    }

    /**
     * Event بعد از لغو تایید
     */
    protected function onApprovalRevoked(?string $reason): void
    {
        if (method_exists($this, 'logAction')) {
            $this->logAction('approval_revoked', 'تایید لغو شد', ['reason' => $reason]);
        }
    }
}
