<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationReviewController extends Controller
{
    /**
     * Display a listing of user registrations for administrative review.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $users = User::query()
            ->when($status !== 'all', fn ($query) => $query->where('approval_status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending' => User::where('approval_status', 'pending')->count(),
            'approved' => User::where('approval_status', 'approved')->count(),
            'rejected' => User::where('approval_status', 'rejected')->count(),
            'suspended' => User::where('approval_status', 'suspended')->count(),
        ];

        return view('admin.registrations.index', [
            'users' => $users,
            'currentStatus' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * Approve a pending user account.
     */
    public function approve(Request $request, User $user, UserApprovalService $service): RedirectResponse
    {
        $service->approve($user, $request->user());

        return back()->with('success', "Account for {$user->name} ({$user->email}) has been approved.");
    }

    /**
     * Reject a user registration request.
     */
    public function reject(Request $request, User $user, UserApprovalService $service): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $service->reject($user, $validated['rejection_reason'], $request->user());

        return back()->with('success', "Registration for {$user->name} has been rejected.");
    }

    /**
     * Suspend a user account and terminate their active sessions.
     */
    public function suspend(Request $request, User $user, UserApprovalService $service): RedirectResponse
    {
        $validated = $request->validate([
            'suspension_reason' => ['required', 'string', 'max:500'],
        ]);

        $service->suspend($user, $validated['suspension_reason'], $request->user());

        return back()->with('success', "Account for {$user->name} has been suspended and sessions invalidated.");
    }
}
