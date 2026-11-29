<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\BalanceService;
use App\Services\BudgetService;
use App\Services\SafeToSpendService;
use App\Services\SpendingIntelligenceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected BalanceService $balanceService;
    protected BudgetService $budgetService;
    protected SafeToSpendService $safeToSpendService;
    protected SpendingIntelligenceService $spendingService;

    public function __construct(
        BalanceService $balanceService,
        BudgetService $budgetService,
        SafeToSpendService $safeToSpendService,
        SpendingIntelligenceService $spendingService
    ) {
        $this->balanceService = $balanceService;
        $this->budgetService = $budgetService;
        $this->safeToSpendService = $safeToSpendService;
        $this->spendingService = $spendingService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();
        $month = (int) $now->format('m');
        $year = (int) $now->format('Y');

        // Balances & Cashflows
        $totalBalance = $this->balanceService->getTotalBalance($user);
        $totalIncomeMonth = $this->balanceService->getTotalIncome($user, 'month', $month, $year);
        $totalExpenseMonth = $this->balanceService->getTotalExpense($user, 'month', $month, $year);
        $netCashflowMonth = $totalIncomeMonth - $totalExpenseMonth;

        // Budgets
        $budgetData = $this->budgetService->getMonthlyBudgets($user, $month, $year);

        // Safe To Spend
        $safeSpend = $this->safeToSpendService->calculateSafeDailySpend($user);

        // Chart Data (6 months trend)
        $trendData = $this->balanceService->getMonthlyTrend($user, 6);

        // Expense by category (Doughnut chart)
        $categoryExpenses = $this->balanceService->getExpenseByCategory($user, $month, $year);

        // Recent Transactions (limit 7)
        $recentTransactions = $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(7)
            ->get();

        // Active Savings Goals
        $savingsGoals = $user->savingsGoals()
            ->where('status', 'in_progress')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        // Published Announcements
        $announcements = Announcement::where('status', 'published')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        // Unusual expense alerts
        $unusualAlerts = $this->spendingService->getUnusualExpenseAlerts($user, $month, $year);

        return view('user.dashboard', compact(
            'user',
            'totalBalance',
            'totalIncomeMonth',
            'totalExpenseMonth',
            'netCashflowMonth',
            'budgetData',
            'safeSpend',
            'trendData',
            'categoryExpenses',
            'recentTransactions',
            'savingsGoals',
            'announcements',
            'unusualAlerts',
            'now'
        ));
    }
}
