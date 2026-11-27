<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class UserApprovalService
{
    /**
     * Approve a pending or rejected user account.
     */
    public function approve(User $user, ?User $admin = null): User
    {
        $oldStatus = $user->approval_status;

        $user->forceFill([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $admin?->id,
            'rejection_reason' => null,
            'suspended_at' => null,
            'suspended_by' => null,
        ])->save();

        AuditLog::record(
            action: 'user.approved',
            userId: $admin?->id ?? auth()->id() ?? $user->id,
            target: $user,
            oldValues: ['approval_status' => $oldStatus],
            newValues: [
                'approval_status' => 'approved',
                'approved_at' => (string) $user->approved_at,
                'approved_by' => $admin?->id,
            ]
        );

        try {
            $user->notify(new \App\Notifications\AccountApprovedNotification());
        } catch (\Throwable $e) {
            report($e);
        }

        return $user;
    }

    /**
     * Reject a user registration request with a reason.
     */
    public function reject(User $user, string $reason, ?User $admin = null): User
    {
        if (empty(trim($reason))) {
            throw new InvalidArgumentException('Rejection reason is required.');
        }

        $oldStatus = $user->approval_status;

        $user->forceFill([
            'approval_status' => 'rejected',
            'rejection_reason' => $reason,
        ])->save();

        AuditLog::record(
            action: 'user.rejected',
            userId: $admin?->id ?? auth()->id() ?? $user->id,
            target: $user,
            oldValues: ['approval_status' => $oldStatus],
            newValues: [
                'approval_status' => 'rejected',
                'rejection_reason' => $reason,
            ]
        );

        try {
            $user->notify(new \App\Notifications\AccountRejectedNotification($reason));
        } catch (\Throwable $e) {
            report($e);
        }

        return $user;
    }

    /**
     * Suspend an active or pending user account, invalidating all their sessions.
     */
    public function suspend(User $user, string $reason, ?User $admin = null): User
    {
        if (empty(trim($reason))) {
            throw new InvalidArgumentException('Suspension reason is required.');
        }

        $oldStatus = $user->approval_status;

        $user->forceFill([
            'approval_status' => 'suspended',
            'suspended_at' => now(),
            'suspended_by' => $admin?->id,
            'rejection_reason' => $reason,
        ])->save();

        // Cascade to all celebrations: mark them as suspended
        $user->events()->where('status', '!=', 'suspended')->update(['status' => 'suspended']);

        // Immediate session invalidation across all devices via database session store
        DB::table('sessions')->where('user_id', $user->id)->delete();

        AuditLog::record(
            action: 'user.suspended',
            userId: $admin?->id ?? auth()->id() ?? $user->id,
            target: $user,
            oldValues: ['approval_status' => $oldStatus],
            newValues: [
                'approval_status' => 'suspended',
                'rejection_reason' => $reason,
                'suspended_at' => (string) $user->suspended_at,
                'suspended_by' => $admin?->id,
            ]
        );

        return $user;
    }

    /**
     * Restore a suspended user account back to approved status.
     */
    public function restore(User $user, ?User $admin = null): User
    {
        $oldStatus = $user->approval_status;

        $user->forceFill([
            'approval_status' => 'approved',
            'suspended_at' => null,
            'suspended_by' => null,
            'rejection_reason' => null,
        ])->save();

        AuditLog::record(
            action: 'user.restored',
            userId: $admin?->id ?? auth()->id() ?? $user->id,
            target: $user,
            oldValues: ['approval_status' => $oldStatus],
            newValues: [
                'approval_status' => 'approved',
                'restored_by' => $admin?->id,
            ]
        );

        return $user;
    }

    /**
     * Re-evaluate a rejected user account, moving them back to pending queue.
     */
    public function reevaluate(User $user, ?User $admin = null): User
    {
        $oldStatus = $user->approval_status;

        $user->forceFill([
            'approval_status' => 'pending',
            'rejection_reason' => null,
            'approved_at' => null,
            'approved_by' => null,
        ])->save();

        AuditLog::record(
            action: 'user.reevaluated',
            userId: $admin?->id ?? auth()->id() ?? $user->id,
            target: $user,
            oldValues: ['approval_status' => $oldStatus],
            newValues: [
                'approval_status' => 'pending',
                'reevaluated_by' => $admin?->id,
            ]
        );

        return $user;
    }
}
