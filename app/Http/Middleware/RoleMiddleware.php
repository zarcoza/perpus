<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Penggunaan di route:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,guru')
     *   ->middleware('role:admin,guru,siswa')
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        // ✅ Cek user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // ✅ Ambil role user yang sedang login
        $userRole = strtolower(Auth::user()->role ?? '');

        // ✅ Pecah daftar role yang diperbolehkan
        $allowedRoles = collect(explode(',', $roles))
            ->map(fn($role) => strtolower(trim($role)))
            ->filter()
            ->toArray();

        // ✅ Jika role user tidak termasuk dalam daftar yang diizinkan, tolak akses
        if (!in_array($userRole, $allowedRoles, true)) {
            return redirect()
                ->route('dashboard')
                ->with('error', '🚫 Akses ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        // ✅ Lanjutkan ke request berikutnya
        return $next($request);
    }
}