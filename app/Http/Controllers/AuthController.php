<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->isActive()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                AuditLogService::log($user->id, 'LOGIN_FAILED', 'AUTH', "Upaya login akun nonaktif: {$user->email}.");

                throw ValidationException::withMessages([
                    'email' => 'Akun Anda dinonaktifkan. Silakan hubungi Administrator.',
                ]);
            }

            $request->session()->regenerate();

            AuditLogService::log($user->id, 'LOGIN', 'AUTH', "Pengguna {$user->name} ({$user->role}) berhasil login.");

            return $this->redirectBasedOnRole($user);
        }

        AuditLogService::log(null, 'LOGIN_FAILED', 'AUTH', "Gagal login untuk email: {$request->email}.");

        throw ValidationException::withMessages([
            'email' => 'Kredensial yang dimasukkan tidak cocok dengan data kami.',
        ]);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'initial_balance' => 'nullable|numeric|min:0',
        ]);

        // Security rule: Public registration ONLY creates role 'user'
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'status' => 'active',
            'initial_balance' => $validated['initial_balance'] ?? 0.00,
            'safe_spend_days' => 30,
        ]);

        AuditLogService::log($user->id, 'REGISTER', 'AUTH', "Registrasi pengguna baru: {$user->name} ({$user->email}).");

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')->with('success', 'Selamat datang di SAVRA! Akun Anda berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLogService::log($user->id, 'LOGOUT', 'AUTH', "Pengguna {$user->name} berhasil logout.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isDeveloper()) {
            return redirect()->route('developer.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
}
