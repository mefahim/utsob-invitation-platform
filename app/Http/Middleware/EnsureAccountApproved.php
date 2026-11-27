<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isSuspended()) {
            $reason = $user->rejection_reason;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('account.suspended')
                ->with('reason', $reason ?? 'Your account has been suspended for policy violations.');
        }

        if ($user->isRejected()) {
            return redirect()->route('account.rejected');
        }

        if ($user->isPending()) {
            return redirect()->route('approval.pending');
        }

        return $next($request);
    }
}
