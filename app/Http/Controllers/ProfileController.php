<?php

namespace App\Http\Controllers;

use App\Models\Generus;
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
     * Perbarui data profil pengguna (nama, panggilan, jenis kelamin, password).
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama'                  => 'required|string|max:255',
            'nama_panggilan'        => 'nullable|string|max:100',
            'jenis_kelamin'         => 'required|in:L,P',
            'password'              => 'nullable|string|min:5|confirmed',
        ], [
            'nama.required'         => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required'=> 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'      => 'Pilihan jenis kelamin tidak valid.',
            'password.min'          => 'Password baru minimal terdiri dari 5 karakter.',
            'password.confirmed'    => 'Konfirmasi password baru tidak cocok dengan password baru yang dimasukkan.',
        ]);

        $user->nama           = trim($validated['nama']);
        $user->nama_panggilan = !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null;
        $user->jenis_kelamin  = $validated['jenis_kelamin'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Data profil dan informasi akun Anda berhasil diperbarui!');
    }

    /**
     * Perbarui data generus oleh Wali melalui menu Profil.
     */
    public function updateAnak(Request $request, Generus $generus)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($generus->wali_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengubah data putra-putri Anda sendiri.');
        }

        $validated = $request->validateWithBag('editAnak', [
            'nama_lengkap'   => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'nullable|date|before_or_equal:today',
        ], [
            'nama_lengkap.required'         => 'Nama lengkap generus wajib diisi.',
            'nama_lengkap.max'              => 'Nama lengkap maksimal 255 karakter.',
            'nama_panggilan.max'            => 'Nama panggilan maksimal 100 karakter.',
            'jenis_kelamin.required'        => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'              => 'Pilihan jenis kelamin tidak valid.',
            'tanggal_lahir.date'            => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        $generus->update([
            'nama_lengkap'   => trim($validated['nama_lengkap']),
            'nama_panggilan' => !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null,
            'jenis_kelamin'  => $validated['jenis_kelamin'],
            'tanggal_lahir'  => $validated['tanggal_lahir'] ?? null,
        ]);

        return redirect()->route('profile.edit')->with('success', "Data generus {$generus->nama_lengkap} berhasil diperbarui!");
    }
}

