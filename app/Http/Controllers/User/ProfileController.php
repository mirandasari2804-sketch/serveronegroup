<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('user.profile.show', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|min:10|max:15|regex:/^08[0-9]{8,13}$/|unique:users,phone,' . $user->id,
        ], [
            'phone.regex' => 'Format nomor HP tidak valid (harus diawali 08, 10-15 digit).',
            'phone.unique' => 'Nomor HP ini telah digunakan oleh akun lain.',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        ActivityLog::record($user->id, 'PROFILE_UPDATED', 'Pengguna memperbarui informasi profil akun.');

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::record($user->id, 'PASSWORD_CHANGED', 'Pengguna mengganti password akun.');

        return back()->with('success', 'Password Anda berhasil diubah!');
    }
}
