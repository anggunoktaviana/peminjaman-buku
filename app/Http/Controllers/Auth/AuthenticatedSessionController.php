<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;



class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();

    // Cek Role
    if (Auth::user()->isAdmin()) {
        // Jika admin, ke dashboard
        return redirect()->intended(route('dashboard', absolute: false));
    }

    // Cek Status Approval untuk Siswa
    if (!Auth::user()->is_approved) {
        $message = Auth::user()->approval_status === 'rejected'
            ? 'Permohonan akun Anda tidak disetujui oleh admin.'
            : 'Akun Anda belum disetujui oleh admin.';

        Auth::logout();
        return redirect()->route('login')->with('error', $message);
    }

    // Jika sudah disetujui, ke portal siswa
    return redirect()->intended(route('siswa.portal', absolute: false));
}

    public function resubmitApproval(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])
            ->where('role', 'siswa')
            ->first();

        if (
            !$user
            || $user->approval_status !== 'rejected'
            || !Hash::check($validated['password'], $user->password)
        ) {
            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->with('error', 'Email/password tidak cocok atau akun tidak dapat diajukan ulang.');
        }

        $user->update([
            'approval_status' => 'pending',
            'is_approved' => false,
        ]);

        return redirect()->route('login')
            ->with('success', 'Permohonan akun berhasil dikirim ulang dan sedang menunggu persetujuan admin.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
