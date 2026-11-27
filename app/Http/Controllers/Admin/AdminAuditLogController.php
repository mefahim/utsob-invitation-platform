<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditLogController extends Controller
{
    /**
     * Display a listing of immutable audit logs with filtering and search.
     */
    public function index(Request $request): View
    {
        $action = trim((string) $request->query('action'));
        $userId = $request->query('user_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $logs = AuditLog::with('user')
            ->when(! empty($action), fn ($query) => $query->where('action', $action))
            ->when(! empty($userId), fn ($query) => $query->where('user_id', $userId))
            ->when(! empty($dateFrom), fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when(! empty($dateTo), fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $distinctActions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $adminUsers = User::whereIn('role', ['superadmin', 'admin'])->orderBy('name')->get();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'distinctActions' => $distinctActions,
            'adminUsers' => $adminUsers,
            'selectedAction' => $action,
            'selectedUserId' => $userId,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}
