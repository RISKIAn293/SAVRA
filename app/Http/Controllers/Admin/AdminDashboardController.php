<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use App\Models\SupportTicket;
use App\Models\AuditLog;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $activeUsers = User::where('role', 'user')->where('status', 'active')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalDevelopers = User::where('role', 'developer')->count();

        $totalTransactionsCount = Transaction::count();
        $totalIncomeVolume = (float) Transaction::where('type', 'income')->sum('amount');
        $totalExpenseVolume = (float) Transaction::where('type', 'expense')->sum('amount');

        $openTicketsCount = SupportTicket::whereIn('status', ['open', 'in_progress'])->count();

        // Recent user registrations
        $recentUsers = User::where('role', 'user')->orderByDesc('created_at')->limit(6)->get();

        // Recent audit activities
        $recentAudits = AuditLog::with('user')->orderByDesc('created_at')->limit(8)->get();

        // User growth per month (last 6 months)
        $growthLabels = [];
        $growthData = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = Carbon::now()->subMonths($i);
            $growthLabels[] = $d->translatedFormat('M Y');
            $growthData[] = User::where('role', 'user')
                ->whereMonth('created_at', $d->month)
                ->whereYear('created_at', $d->year)
                ->count();
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'totalAdmins',
            'totalDevelopers',
            'totalTransactionsCount',
            'totalIncomeVolume',
            'totalExpenseVolume',
            'openTicketsCount',
            'recentUsers',
            'recentAudits',
            'growthLabels',
            'growthData'
        ));
    }
}
