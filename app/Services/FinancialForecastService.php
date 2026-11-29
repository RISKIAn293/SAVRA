<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class FinancialForecastService
{
    protected BalanceService $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }

    /**
     * Compute projection for next N months
     */
    public function generateForecast(User $user, int $forecastMonths = 3): array
    {
        $currentBalance = $this->balanceService->getTotalBalance($user);

        // Calculate average monthly income & expense over the past 3 months
        $totalPastIncome = 0;
        $totalPastExpense = 0;
        $activeMonthsCount = 0;

        for ($i = 1; $i <= 3; $i++) {
            $pastDate = Carbon::now()->subMonths($i);
            $m = (int) $pastDate->format('m');
            $y = (int) $pastDate->format('Y');

            $inc = (float) $user->transactions()
                ->where('type', 'income')
                ->whereMonth('transaction_date', $m)
                ->whereYear('transaction_date', $y)
                ->sum('amount');

            $exp = (float) $user->transactions()
                ->where('type', 'expense')
                ->whereMonth('transaction_date', $m)
                ->whereYear('transaction_date', $y)
                ->sum('amount');

            if ($inc > 0 || $exp > 0) {
                $totalPastIncome += $inc;
                $totalPastExpense += $exp;
                $activeMonthsCount++;
            }
        }

        // If no past transactions, use current month or target income
        if ($activeMonthsCount === 0) {
            $now = Carbon::now();
            $curInc = (float) $user->transactions()->where('type', 'income')->whereMonth('transaction_date', $now->month)->sum('amount');
            $curExp = (float) $user->transactions()->where('type', 'expense')->whereMonth('transaction_date', $now->month)->sum('amount');

            $avgMonthlyIncome = $curInc > 0 ? $curInc : (float) ($user->monthly_income_target ?? 5000000);
            $avgMonthlyExpense = $curExp > 0 ? $curExp : 3000000;
        } else {
            $avgMonthlyIncome = $totalPastIncome / $activeMonthsCount;
            $avgMonthlyExpense = $totalPastExpense / $activeMonthsCount;
        }

        $estimatedMonthlyNet = $avgMonthlyIncome - $avgMonthlyExpense;

        $projections = [];
        $runningBalance = $currentBalance;
        $labels = [Carbon::now()->translatedFormat('M Y') . ' (Saat ini)'];
        $chartBalances = [$currentBalance];

        for ($j = 1; $j <= $forecastMonths; $j++) {
            $futureDate = Carbon::now()->addMonths($j);
            $runningBalance += $estimatedMonthlyNet;

            $labels[] = $futureDate->translatedFormat('M Y');
            $chartBalances[] = $runningBalance;

            $projections[] = [
                'period' => $futureDate->translatedFormat('F Y'),
                'estimated_income' => $avgMonthlyIncome,
                'estimated_expense' => $avgMonthlyExpense,
                'estimated_net' => $estimatedMonthlyNet,
                'projected_balance' => $runningBalance,
            ];
        }

        return [
            'current_balance' => $currentBalance,
            'avg_monthly_income' => $avgMonthlyIncome,
            'avg_monthly_expense' => $avgMonthlyExpense,
            'estimated_monthly_net' => $estimatedMonthlyNet,
            'projections' => $projections,
            'chart' => [
                'labels' => $labels,
                'balances' => $chartBalances,
            ],
            'disclaimer' => 'Proyeksi ini merupakan estimasi matematis berbasis pola historis dan asumsi rata-rata arus kas. Bukan jaminan kepastian kondisi finansial di masa depan.',
        ];
    }
}
