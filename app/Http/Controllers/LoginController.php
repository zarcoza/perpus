<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Arah redirect setelah login sukses.
     */
    protected function redirectTo()
    {
        $user = Auth::user();

        // Arahkan sesuai role
        return match ($user->role) {
            'admin' => '/admin/dashboard',
            'guru'  => '/guru/dashboard',
            'siswa' => '/siswa/dashboard',
            default => '/home',
        };
    }

    /**
     * Hanya untuk user yang belum login.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Tambahan validasi login (opsional)
     */
    protected function credentials(Request $request)
    {
        return $request->only('email', 'password');
    }
}