<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\Auth\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminMfaController extends Controller
{
    /**
     * Display the TOTP MFA challenge or initial setup view.
     */
    public function show(Request $request, TotpService $totpService): View|RedirectResponse
    {
        $user = $request->user();

        if (session('admin_mfa_verified') === true) {
            return redirect()->route('admin.dashboard');
        }

        $isSetup = ! $user->hasTotpEnabled();
        $secret = null;
        $qrCodeData = null;

        if ($isSetup) {
            $secret = session('totp_setup_secret');
            if (! $secret) {
                $secret = $totpService->generateSecret();
                session(['totp_setup_secret' => $secret]);
            }

            $provisioningUri = $totpService->getProvisioningUri($user->email, $secret, 'UTSOB');
            $qrCodeData = $totpService->getQrCodeSvg($provisioningUri);
        }

        return view('admin.mfa', [
            'isSetup' => $isSetup,
            'secret' => $secret,
            'qrCodeData' => $qrCodeData,
            'user' => $user,
        ]);
    }

    /**
     * Verify the submitted 6-digit TOTP code.
     */
    public function verify(Request $request, TotpService $totpService): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'code.regex' => 'The authentication code must be exactly 6 numeric digits.',
        ]);

        $user = $request->user();
        $isSetup = ! $user->hasTotpEnabled();

        $secret = $isSetup ? session('totp_setup_secret') : $user->totp_secret;

        if (empty($secret)) {
            return back()->withErrors(['code' => 'TOTP secret not found. Please reload and try setup again.']);
        }

        if ($totpService->verify($secret, $request->code)) {
            if ($isSetup) {
                $user->forceFill([
                    'totp_secret' => $secret,
                    'totp_enabled_at' => now(),
                ])->save();

                session()->forget('totp_setup_secret');

                AuditLog::record(
                    action: 'admin.mfa.enabled',
                    userId: $user->id,
                    target: $user,
                    ip: $request->ip(),
                    userAgent: $request->userAgent()
                );
            }

            session([
                'admin_mfa_verified' => true,
                'admin_mfa_verified_at' => now()->timestamp,
            ]);

            AuditLog::record(
                action: 'admin.mfa.verified',
                userId: $user->id,
                target: $user,
                ip: $request->ip(),
                userAgent: $request->userAgent()
            );

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Two-factor authentication verified successfully.');
        }

        AuditLog::record(
            action: 'admin.mfa.failed',
            userId: $user->id,
            target: $user,
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return back()->withErrors([
            'code' => 'Invalid 6-digit authentication code. Please check your authenticator app and try again.',
        ]);
    }

    /**
     * Lock the admin session, requiring re-authentication via MFA.
     */
    public function lock(Request $request): RedirectResponse
    {
        session()->forget(['admin_mfa_verified', 'admin_mfa_verified_at']);

        return redirect()->route('admin.mfa')->with('success', 'Admin session locked. Enter TOTP code to resume.');
    }
}
