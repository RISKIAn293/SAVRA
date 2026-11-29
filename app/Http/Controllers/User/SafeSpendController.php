<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\SafeToSpendService;
use App\Services\BalanceService;
use App\Services\BudgetService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SafeSpendController extends Controller
{
    protected SafeToSpendService $safeToSpendService;
    protected BalanceService $balanceService;
    protected BudgetService $budgetService;

    public function __construct(
        SafeToSpendService $safeToSpendService,
        BalanceService $balanceService,
        BudgetService $budgetService
    ) {
        $this->safeToSpendService = $safeToSpendService;
        $this->balanceService = $balanceService;
        $this->budgetService = $budgetService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // If user adjusts parameters for temporary simulation
        $customDays = $request->filled('days') ? (int) $request->days : null;

        $safeSpend = $this->safeToSpendService->calculateSafeDailySpend($user);

        if ($customDays && $customDays > 0) {
            $safeSpend['days_remaining'] = $customDays;
            $safeSpend['daily_safe_limit'] = round($safeSpend['usable_liquidity'] / $customDays, 2);
        }

        $now = Carbon::now();
        $budgetReport = $this->budgetService->getMonthlyBudgets($user, (int)$now->format('m'), (int)$now->format('Y'));

        // Savings goals
        $savingsGoals = $user->savingsGoals()->where('status', 'in_progress')->get();

        return view('user.safe_spend.index', compact('safeSpend', 'budgetReport', 'savingsGoals', 'user'));
    }
}
