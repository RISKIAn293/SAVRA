<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('user.profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        AuditLogService::log($user->id, 'UPDATE_PROFILE', 'USER', "Memperbarui data profil.");

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function updateFinancialSettings(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'initial_balance' => 'required|numeric|min:0',
            'monthly_income_target' => 'nullable|numeric|min:0',
            'safe_spend_days' => 'required|integer|min:1|max:90',
        ]);

        $user->update($validated);

        AuditLogService::log($user->id, 'UPDATE_FINANCIAL_SETTINGS', 'USER', "Memperbarui konfigurasi finansial (saldo awal, target bulanan, hari aman).");

        return back()->with('success', 'Pengaturan finansial berhasil diperbarui! Saldo dan Safe-to-Spend otomatis dihitung ulang.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditLogService::log($user->id, 'UPDATE_PASSWORD', 'AUTH', "Memperbarui kata sandi akun.");

        return back()->with('success', 'Kata sandi berhasil diperbarui!');
    }
}
