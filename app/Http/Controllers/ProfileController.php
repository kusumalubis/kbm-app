<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profil dan pengaturan akun pengguna yang sedang login.
     */
    public function edit()
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load(['anak', 'paketKelasDiampu']);

        return view('profile.edit', compact('user'));
    }

    /**
     * Perbarui data profil pengguna (nama, panggilan, jenis kelamin, password, email).
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama'                  => 'required|string|max:255',
            'nama_panggilan'        => 'nullable|string|max:100',
            'jenis_kelamin'         => 'required|in:L,P',
            'email'                 => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'              => 'nullable|string|min:5|confirmed',
        ], [
            'nama.required'         => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required'=> 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'      => 'Pilihan jenis kelamin tidak valid.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Alamat email ini sudah terdaftar oleh pengguna lain.',
            'password.min'          => 'Password baru minimal terdiri dari 5 karakter.',
            'password.confirmed'    => 'Konfirmasi password baru tidak cocok dengan password baru yang dimasukkan.',
        ]);

        $user->nama           = trim($validated['nama']);
        $user->nama_panggilan = !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null;
        $user->jenis_kelamin  = $validated['jenis_kelamin'];
        $user->email          = strtolower(trim($validated['email']));

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Data profil dan informasi akun Anda berhasil diperbarui!');
    }
}

