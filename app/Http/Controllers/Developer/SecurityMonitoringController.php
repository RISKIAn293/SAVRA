<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class SecurityMonitoringController extends Controller
{
    public function index()
    {
        $failedLogins = AuditLog::where('action', 'LOGIN_FAILED')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        $recentLogins = AuditLog::with('user')
            ->where('action', 'LOGIN')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        $activeSessions = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->select('sessions.id', 'sessions.ip_address', 'sessions.user_agent', 'sessions.last_activity', 'users.name', 'users.email', 'users.role')
            ->orderByDesc('sessions.last_activity')
            ->limit(10)
            ->get();

        return view('developer.security.index', compact('failedLogins', 'recentLogins', 'activeSessions'));
    }
}
