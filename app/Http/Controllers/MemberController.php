<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    /**
     * 🧾 Tampilkan semua member (role selain admin).
     */
    public function index()
    {
        $members = User::where('role', '!=', 'admin')->paginate(10);
        return view('members.index', compact('members'));
    }

    /**
     * ➕ Form tambah member baru.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * 💾 Simpan member baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:guru,siswa',
            'nisn'     => 'nullable|required_if:role,siswa|string|max:20|unique:users,nisn',
            'nip'      => 'nullable|required_if:role,guru|string|max:20|unique:users,nip',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
        ]);

        // Buat user baru
        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'nisn'     => $validated['nisn'] ?? null,
            'nip'      => $validated['nip'] ?? null,
            'phone'    => $validated['phone'] ?? null,
            'address'  => $validated['address'] ?? null,
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member baru berhasil ditambahkan 💖');
    }

    /**
     * 🔍 Tampilkan detail member.
     */
    public function show(User $member)
    {
        return view('members.show', compact('member'));
    }

    /**
     * ✏️ Form edit member.
     */
    public function edit(User $member)
    {
        return view('members.edit', compact('member'));
    }

    /**
     * 🔄 Update data member.
     */
    public function update(Request $request, User $member)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $member->id,
            'role'  => 'required|in:guru,siswa',
            'nisn'  => 'nullable|required_if:role,siswa|string|max:20|unique:users,nisn,' . $member->id,
            'nip'   => 'nullable|required_if:role,guru|string|max:20|unique:users,nip,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        // Kalau password baru diisi
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data member berhasil diperbarui 💫');
    }

    /**
     * 🗑️ Hapus member dari database.
     */
    public function destroy(User $member)
    {
        if ($member->role === 'admin') {
            return redirect()
                ->route('members.index')
                ->with('error', 'Tidak dapat menghapus akun admin 🚫');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil dihapus 🩷');
    }
}
