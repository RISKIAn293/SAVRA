<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        if (!$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.');
        }

        if (!in_array($user->role, $roles)) {
            // Redirect to their own dashboard based on actual role
            if ($user->role === 'developer') {
                return redirect()->route('developer.dashboard')->with('error', 'Akses ditolak. Anda dialihkan ke Developer Center.');
            } elseif ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak. Anda dialihkan ke Admin Dashboard.');
            } else {
                return redirect()->route('user.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman tersebut.');
            }
        }

        return $next($request);
    }
}
