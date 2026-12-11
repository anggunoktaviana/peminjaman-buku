<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserApprovalController extends Controller
{
    public function index(): View
    {
        $pendingUsers = User::query()
            ->where('role', 'siswa')
            ->where('approval_status', 'pending')
            ->latest()
            ->get();

        return view('admin.registrations.index', compact('pendingUsers'));
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->isSiswa() && $user->approval_status === 'pending', 404);

        $user->update([
            'approval_status' => 'approved',
            'is_approved' => true,
        ]);

        return redirect()->route('admin.registrations.index')
            ->with('success', "Akun {$user->name} berhasil disetujui.");
    }

    public function reject(User $user): RedirectResponse
    {
        abort_unless($user->isSiswa() && $user->approval_status === 'pending', 404);

        $user->update([
            'approval_status' => 'rejected',
            'is_approved' => false,
        ]);

        return redirect()->route('admin.registrations.index')
            ->with('success', "Akun {$user->name} tidak disetujui.");
    }
}
