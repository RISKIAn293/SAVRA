<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\SpendingIntelligenceService;
use App\Services\BalanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpendingIntelligenceController extends Controller
{
    protected SpendingIntelligenceService $spendingService;
    protected BalanceService $balanceService;

    public function __construct(
        SpendingIntelligenceService $spendingService,
        BalanceService $balanceService
    ) {
        $this->spendingService = $spendingService;
        $this->balanceService = $balanceService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $month = (int) $request->input('month', $now->format('m'));
        $year = (int) $request->input('year', $now->format('Y'));

        // Top categories
        $topCategories = $this->spendingService->getTopExpenseCategories($user, $month, $year, 6);

        // MoM comparison
        $mom = $this->spendingService->getMonthOverMonthComparison($user);

        // Unusual alerts
        $unusualExpenses = $this->spendingService->getUnusualExpenseAlerts($user, $month, $year);

        // Category expenses chart
        $categoryExpenses = $this->balanceService->getExpenseByCategory($user, $month, $year);

        // 6 months trend
        $trendData = $this->balanceService->getMonthlyTrend($user, 6);

        return view('user.spending_intelligence.index', compact(
            'topCategories',
            'mom',
            'unusualExpenses',
            'categoryExpenses',
            'trendData',
            'month',
            'year'
        ));
    }
}
