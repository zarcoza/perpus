<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuruMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cek role user
        if (strtolower(Auth::user()->role) !== 'guru') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses ditolak! Halaman ini hanya untuk guru.');
        }

        return $next($request);
    }
}
