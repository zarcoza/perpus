<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string|null  ...$guards
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();

                // Redirect sesuai role
                if ($user->isAdmin()) {
                    return redirect('/admin/dashboard');
                }

                if ($user->isGuru()) {
                    return redirect('/guru/dashboard');
                }

                if ($user->isSiswa()) {
                    return redirect('/siswa/dashboard');
                }

                // fallback kalau role tidak dikenali
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}