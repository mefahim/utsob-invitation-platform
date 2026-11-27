<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display a listing of all platform users with filtering and search.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q'));

        $users = User::query()
            ->when($status !== 'all', fn ($query) => $query->where('approval_status', $status))
            ->when(! empty($search), function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->withCount('events')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => User::count(),
            'pending' => User::where('approval_status', 'pending')->count(),
            'approved' => User::where('approval_status', 'approved')->count(),
            'rejected' => User::where('approval_status', 'rejected')->count(),
            'suspended' => User::where('approval_status', 'suspended')->count(),
        ];

        return view('admin.users.index', [
            'users' => $users,
            'currentStatus' => $status,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    /**
     * Suspend a user account with a mandatory reason.
     */
    public function suspend(Request $request, User $user, UserApprovalService $service): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot suspend your own administrative account.');
        }

        if ($user->isSuperAdmin() && ! $request->user()->isSuperAdmin()) {
            return back()->with('error', 'Only superadmins can manage superadmin accounts.');
        }

        $validated = $request->validate([
            'suspension_reason' => ['required', 'string', 'max:500'],
        ]);

        $service->suspend($user, $validated['suspension_reason'], $request->user());

        return back()->with('success', "Account for {$user->name} ({$user->email}) has been suspended and sessions invalidated.");
    }

    /**
     * Restore a suspended user account back to active status.
     */
    public function restore(Request $request, User $user, UserApprovalService $service): RedirectResponse
    {
        $service->restore($user, $request->user());

        return back()->with('success', "Account for {$user->name} has been restored to active approved status.");
    }

    /**
     * Re-evaluate a rejected user account, moving them back to pending queue.
     */
    public function reevaluate(Request $request, User $user, UserApprovalService $service): RedirectResponse
    {
        $service->reevaluate($user, $request->user());

        return back()->with('success', "Account for {$user->name} moved back to pending review queue.");
    }
}
