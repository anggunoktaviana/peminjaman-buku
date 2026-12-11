<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->is_approved) {
            $message = Auth::user()->approval_status === 'rejected'
                ? 'Permohonan akun Anda tidak disetujui oleh admin.'
                : 'Akun Anda sedang menunggu persetujuan admin.';

            Auth::logout();
            return redirect()->route('login')
                ->with('error', $message);
        }

        return $next($request);
    }
}