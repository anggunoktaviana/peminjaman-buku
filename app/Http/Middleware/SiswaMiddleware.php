<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->isSiswa()) {
            abort(403, 'Akses ditolak. Anda bukan siswa.');
        }

        return $next($request);
    }
}