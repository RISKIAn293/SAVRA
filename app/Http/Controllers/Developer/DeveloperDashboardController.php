<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DeveloperDashboardController extends Controller
{
    public function index()
    {
        $phpVersion = PHP_VERSION;
        $laravelVersion = app()->version();
        $dbConnection = config('database.default');

        // Real Database Size
        $dbSizeResult = DB::select("SELECT table_schema AS 'db_name', ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size_mb' FROM information_schema.TABLES WHERE table_schema = DATABASE() GROUP BY table_schema");
        $databaseSizeMb = $dbSizeResult[0]->size_mb ?? 0;

        // Table counts
        $totalUsers = User::count();
        $totalTransactions = Transaction::count();
        $totalAudits = AuditLog::count();

        // Memory Usage
        $memoryUsage = round(memory_get_usage(true) / 1024 / 1024, 2);
        $memoryPeak = round(memory_get_peak_usage(true) / 1024 / 1024, 2);

        // System Settings
        $aiEnabled = SystemSetting::get('ai_enabled', '1');
        $maintenance = SystemSetting::get('maintenance_mode', '0');

        $recentAudits = AuditLog::with('user')->orderByDesc('created_at')->limit(8)->get();

        return view('developer.dashboard', compact(
            'phpVersion',
            'laravelVersion',
            'dbConnection',
            'databaseSizeMb',
            'totalUsers',
            'totalTransactions',
            'totalAudits',
            'memoryUsage',
            'memoryPeak',
            'aiEnabled',
            'maintenance',
            'recentAudits'
        ));
    }
}
