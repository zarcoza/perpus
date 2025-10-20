<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Ke mana user diarahkan setelah registrasi.
     */
    protected $redirectTo = '/home';

    /**
     * Middleware hanya untuk guest.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Validasi data registrasi.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'in:admin,guru,siswa'],

            // field opsional
            'nip'      => ['nullable', 'string', 'max:20', 'unique:users,nip'],
            'nisn'     => ['nullable', 'string', 'max:20', 'unique:users,nisn'],
            'phone'    => ['nullable', 'string', 'max:15'],
            'address'  => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * Buat user baru setelah validasi berhasil.
     */
    protected function create(array $data)
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'nip'      => $data['nip'] ?? null,
            'nisn'     => $data['nisn'] ?? null,
            'phone'    => $data['phone'] ?? null,
            'address'  => $data['address'] ?? null,
        ]);
    }

    /**
     * Redirect user berdasarkan role setelah register/login.
     */
    protected function redirectTo()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => '/admin/dashboard',
            'guru'  => '/guru/dashboard',
            'siswa' => '/siswa/dashboard',
            default => '/home',
        };
    }
}
