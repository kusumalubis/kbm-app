<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleSwitchController extends Controller
{
    /**
     * Beralih peran tampilan untuk user yang memiliki banyak role (atau admin)
     */
    public function switchRole(Request $request)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $targetRole = $request->input('role');

        // Validasi: pastikan user berhak beralih ke role ini
        if (!$user->hasRole('admin') && !$user->hasRole($targetRole)) {
            return back()->with('error', 'Anda tidak memiliki hak akses untuk peran tersebut.');
        }

        // Simpan peran aktif ke session
        session(['active_role' => $targetRole]);

        $labelRole = match ($targetRole) {
            'admin'    => 'Administrator',
            'pengurus' => 'Pengurus',
            'guru'     => 'Guru / Ustadz',
            'wali'     => 'Wali Generus',
            default    => ucfirst($targetRole),
        };

        // Redirect cerdas ke landing dashboard yang sesuai jika diperlukan
        $currentRoute = request()->route() ? request()->route()->getName() : '';

        // Tentukan landing route sesuai role tujuan
        $redirectUrl = match ($targetRole) {
            'wali'     => route('wali.dashboard'),
            'guru'     => route('guru.presensi.index'),
            'pengurus' => route('laporan.presensi.index'),
            'admin'    => route('dashboard'),
            default    => route('dashboard'),
        };

        return redirect($redirectUrl)->with('success', "Tampilan berhasil dialihkan ke peran {$labelRole}.");
    }
}

