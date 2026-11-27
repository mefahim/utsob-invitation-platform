<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminMfa
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Access denied. Administrative authority required.');
        }

        // Allow MFA challenge and verification routes without looping
        if ($request->routeIs('admin.mfa', 'admin.mfa.verify', 'admin.mfa.setup')) {
            return $next($request);
        }

        // Check if admin has verified MFA for this session
        if (! session('admin_mfa_verified')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Admin multi-factor authentication (TOTP) verification required.',
                ], 403);
            }

            return redirect()->route('admin.mfa');
        }

        return $next($request);
    }
}
