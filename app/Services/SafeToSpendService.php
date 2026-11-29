<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class SafeToSpendService
{
    protected BalanceService $balanceService;
    protected BudgetService $budgetService;

    public function __construct(BalanceService $balanceService, BudgetService $budgetService)
    {
        $this->balanceService = $balanceService;
        $this->budgetService = $budgetService;
    }

    /**
     * Compute Daily Safe-to-Spend with crystal-clear math and explanations
     */
    public function calculateSafeDailySpend(User $user): array
    {
        $totalBalance = $this->balanceService->getTotalBalance($user);

        // 1. Savings goals allocation
        $allocatedSavings = (float) $user->savingsGoals()
            ->where('status', 'in_progress')
            ->sum('current_amount');

        // 2. Remaining budgets for this month
        $now = Carbon::now();
        $currentMonth = (int) $now->format('m');
        $currentYear = (int) $now->format('Y');

        $budgetReport = $this->budgetService->getMonthlyBudgets($user, $currentMonth, $currentYear);
        $remainingBudgets = max(0, $budgetReport['remaining_budget']);

        // 3. Days calculation
        // Days remaining in the current month (at least 1 day to prevent division by zero)
        $daysInMonth = $now->daysInMonth;
        $dayOfMonth = (int) $now->format('d');
        $daysRemainingInMonth = max(1, ($daysInMonth - $dayOfMonth) + 1);

        // Or custom safe spend days configured by user
        $effectiveDays = $user->safe_spend_days > 0 ? min($user->safe_spend_days, $daysRemainingInMonth) : $daysRemainingInMonth;

        // 4. Usable liquidity
        $netLiquid = $totalBalance - $allocatedSavings;
        $usableLiquidity = max(0, $netLiquid);

        // 5. Daily safe-to-spend limit
        $dailySafeLimit = $effectiveDays > 0 ? round($usableLiquidity / $effectiveDays, 2) : 0;

        // 6. Evaluation status
        if ($dailySafeLimit <= 0) {
            $healthStatus = 'critical';
            $healthMessage = 'Saldo Anda berada di batas minimum atau minus setelah memperhitungkan tabungan.';
            $badgeColor = 'danger';
        } elseif ($dailySafeLimit < 50000) {
            $healthStatus = 'warning';
            $healthMessage = 'Batas pengeluaran harian cukup ketat. Prioritaskan kebutuhan pokok.';
            $badgeColor = 'warning';
        } else {
            $healthStatus = 'healthy';
            $healthMessage = 'Kondisi keuangan aman. Anda memiliki fleksibilitas pengeluaran harian yang stabil.';
            $badgeColor = 'success';
        }

        return [
            'total_balance' => $totalBalance,
            'allocated_savings' => $allocatedSavings,
            'remaining_budgets' => $remainingBudgets,
            'usable_liquidity' => $usableLiquidity,
            'days_remaining' => $effectiveDays,
            'daily_safe_limit' => $dailySafeLimit,
            'health_status' => $healthStatus,
            'health_message' => $healthMessage,
            'badge_color' => $badgeColor,
            'as_of_date' => $now->translatedFormat('d F Y'),
        ];
    }
}
