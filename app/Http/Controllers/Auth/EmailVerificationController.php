<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    /**
     * Show email verification notice or pending approval view.
     */
    public function notice(Request $request): View|RedirectResponse
    {
        return redirect()->route('approval.pending');
    }

    /**
     * Mark the authenticated/target user's email address as verified.
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function verify(Request $request, int|string $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException('Invalid email verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('approval.pending')->with('status', 'already-verified');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));

            AuditLog::record(
                action: 'user.email_verified',
                userId: $user->id,
                target: $user,
                oldValues: ['email_verified_at' => null],
                newValues: ['email_verified_at' => (string) $user->email_verified_at]
            );
        }

        return redirect()->route('approval.pending')->with('status', 'verified');
    }

    /**
     * Send a new email verification notification.
     */
    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('approval.pending')->with('status', 'already-verified');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
