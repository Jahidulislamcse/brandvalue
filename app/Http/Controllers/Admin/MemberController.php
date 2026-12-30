<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $rootAdmin = User::where('is_admin', true)
            ->withCount('referrals')
            ->withSum('referralCommissions as total_commission', 'amount')
            ->orderBy('id')
            ->first();

        $members = User::where('is_admin', false)
            ->with('referrer')
            ->withCount(['packageRequests', 'referrals'])
            ->withSum('referralCommissions as total_commission', 'amount')
            ->latest()
            ->paginate(20);

        return view('admin.members', compact('members', 'rootAdmin'));
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->is_admin) {
            return back();
        }

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'Member status updated.');
    }
}
