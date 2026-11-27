<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the administration overview dashboard with KPIs, system health, and recent logs.
     */
    public function index(): View
    {
        $kpis = [
            'total_users' => User::count(),
            'pending_users' => User::where('approval_status', 'pending')->count(),
            'approved_users' => User::where('approval_status', 'approved')->count(),
            'suspended_users' => User::where('approval_status', 'suspended')->count(),
            'published_events' => Event::where('status', 'published')->count(),
            'draft_events' => Event::where('status', 'draft')->count(),
            'suspended_events' => Event::where('status', 'suspended')->count(),
            'total_rsvps' => Rsvp::count(),
            'total_wishes' => GuestbookEntry::count(),
            'total_templates' => Template::count(),
        ];

        $systemHealth = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database_driver' => DB::connection()->getDriverName(),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'environment' => app()->environment(),
        ];

        $recentPending = User::where('approval_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentAuditLogs = AuditLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'kpis' => $kpis,
            'systemHealth' => $systemHealth,
            'recentPending' => $recentPending,
            'recentAuditLogs' => $recentAuditLogs,
        ]);
    }
}
