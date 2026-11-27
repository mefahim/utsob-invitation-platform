<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the registration form with honeypot & render timestamp.
     */
    public function create(): View
    {
        $renderedToken = Crypt::encryptString((string) microtime(true));

        return view('auth.register', [
            'formRenderedAt' => $renderedToken,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Honeypot Verification (hp_account_val must be empty)
        if (! empty($request->input('hp_account_val'))) {
            throw ValidationException::withMessages([
                'hp_account_val' => 'Bot activity detected.',
            ]);
        }

        // 2. Submission Timing Verification (minimum 3.0 seconds)
        $renderedToken = $request->input('form_rendered_at');
        if (! $renderedToken) {
            throw ValidationException::withMessages([
                'submission_time' => 'Form submission missing render token. Please try again.',
            ]);
        }

        try {
            $renderedTime = (float) Crypt::decryptString($renderedToken);
            if ((microtime(true) - $renderedTime) < 3.0) {
                throw ValidationException::withMessages([
                    'submission_time' => 'Form submitted too rapidly (minimum 3 seconds required).',
                ]);
            }
        } catch (DecryptException $e) {
            throw ValidationException::withMessages([
                'submission_time' => 'Invalid or expired render token. Please reload the registration page.',
            ]);
        }

        // 3. Form Input Validation
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email is already registered. Please log in.',
        ]);

        // 4. Create User with role='creator' and approval_status='pending'
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
        ]);

        // 5. Append-only Audit Log
        AuditLog::record(
            action: 'user.registered',
            userId: $user->id,
            target: $user,
            oldValues: null,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'approval_status' => $user->approval_status,
            ]
        );

        // 6. Dispatch Signed Email Verification Notification
        event(new Registered($user));

        // 7. Log in user and redirect to /approval-pending
        Auth::login($user);

        return redirect()->route('approval.pending');
    }
}
