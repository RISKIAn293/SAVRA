<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\AiUsageLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AiPerformanceController extends Controller
{
    public function index(Request $request)
    {
        $totalCalls = AiUsageLog::count();
        $successfulCalls = AiUsageLog::where('status', 'success')->count();
        $successRate = $totalCalls > 0 ? round(($successfulCalls / $totalCalls) * 100, 1) : 100;
        $totalTokens = (int) AiUsageLog::sum('token_usage');

        // Feature distribution
        $featureStats = AiUsageLog::select('feature', DB::raw('COUNT(*) as total'), DB::raw('SUM(token_usage) as tokens'))
            ->groupBy('feature')
            ->get();

        $query = AiUsageLog::with('user');
        if ($request->filled('feature')) {
            $query->where('feature', $request->feature);
        }

        $logs = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('developer.ai.performance', compact(
            'totalCalls',
            'successfulCalls',
            'successRate',
            'totalTokens',
            'featureStats',
            'logs'
        ));
    }
}
