<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    /**
     * Display the platform settings panel.
     */
    public function index(): View
    {
        $settings = [
            'platform_name' => Cache::get('setting:platform_name', config('app.name', 'UTSOB')),
            'registration_open' => Cache::get('setting:registration_open', true),
            'admin_notification_email' => Cache::get('setting:admin_notification_email', 'admin@utsob.com'),
            'default_event_expiry_days' => Cache::get('setting:default_event_expiry_days', 90),
        ];

        return view('admin.settings.index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update the platform configuration settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:50'],
            'registration_open' => ['nullable', 'boolean'],
            'admin_notification_email' => ['required', 'email', 'max:100'],
            'default_event_expiry_days' => ['required', 'integer', 'min:7', 'max:365'],
        ]);

        $registrationOpen = $request->boolean('registration_open', false);

        Cache::forever('setting:platform_name', $validated['platform_name']);
        Cache::forever('setting:registration_open', $registrationOpen);
        Cache::forever('setting:admin_notification_email', $validated['admin_notification_email']);
        Cache::forever('setting:default_event_expiry_days', $validated['default_event_expiry_days']);

        AuditLog::record(
            action: 'platform.settings_updated',
            userId: $request->user()->id,
            target: null,
            newValues: [
                'platform_name' => $validated['platform_name'],
                'registration_open' => $registrationOpen,
                'admin_notification_email' => $validated['admin_notification_email'],
                'default_event_expiry_days' => $validated['default_event_expiry_days'],
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return back()->with('success', 'Platform settings saved successfully.');
    }

    /**
     * Clear application caches across system stores.
     */
    public function clearCache(Request $request): RedirectResponse
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');

        AuditLog::record(
            action: 'cache.cleared',
            userId: $request->user()->id,
            target: null,
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return back()->with('success', 'Application and view caches cleared successfully.');
    }
}
