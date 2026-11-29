<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BalanceService
{
    /**
     * Total Balance = Initial Balance + Total Incomes - Total Expenses
     */
    public function getTotalBalance(User $user): float
    {
        $initial = (float) $user->initial_balance;
        $totalIncome = (float) $user->transactions()->where('type', 'income')->sum('amount');
        $totalExpense = (float) $user->transactions()->where('type', 'expense')->sum('amount');

        return $initial + $totalIncome - $totalExpense;
    }

    /**
     * Get Income for a period
     */
    public function getTotalIncome(User $user, ?string $period = 'all', ?int $month = null, ?int $year = null): float
    {
        $query = $user->transactions()->where('type', 'income');

        $this->applyPeriodFilter($query, $period, $month, $year);

        return (float) $query->sum('amount');
    }

    /**
     * Get Expense for a period
     */
    public function getTotalExpense(User $user, ?string $period = 'all', ?int $month = null, ?int $year = null): float
    {
        $query = $user->transactions()->where('type', 'expense');

        $this->applyPeriodFilter($query, $period, $month, $year);

        return (float) $query->sum('amount');
    }

    /**
     * Net Cashflow = Income - Expense
     */
    public function getNetCashflow(User $user, ?int $month = null, ?int $year = null): float
    {
        $income = $this->getTotalIncome($user, 'month', $month, $year);
        $expense = $this->getTotalExpense($user, 'month', $month, $year);

        return $income - $expense;
    }

    /**
     * Monthly trend for charts (last N months)
     */
    public function getMonthlyTrend(User $user, int $months = 6): array
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];
        $savingsData = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = (int) $date->format('m');
            $year = (int) $date->format('Y');

            $labels[] = $date->translatedFormat('M Y');

            $inc = (float) $user->transactions()
                ->where('type', 'income')
                ->whereMonth('transaction_date', $month)
                ->whereYear('transaction_date', $year)
                ->sum('amount');

            $exp = (float) $user->transactions()
                ->where('type', 'expense')
                ->whereMonth('transaction_date', $month)
                ->whereYear('transaction_date', $year)
                ->sum('amount');

            $incomeData[] = $inc;
            $expenseData[] = $exp;
            $savingsData[] = max(0, $inc - $exp);
        }

        return [
            'labels' => $labels,
            'income' => $incomeData,
            'expense' => $expenseData,
            'savings' => $savingsData,
        ];
    }

    /**
     * Expenses grouped by category
     */
    public function getExpenseByCategory(User $user, ?int $month = null, ?int $year = null): array
    {
        $query = $user->transactions()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.type', 'expense')
            ->select(
                'categories.name as category_name',
                'categories.color as category_color',
                'categories.icon as category_icon',
                DB::raw('SUM(transactions.amount) as total_amount')
            )
            ->groupBy('categories.id', 'categories.name', 'categories.color', 'categories.icon')
            ->orderByDesc('total_amount');

        if ($month && $year) {
            $query->whereMonth('transactions.transaction_date', $month)
                  ->whereYear('transactions.transaction_date', $year);
        }

        $results = $query->get();

        $labels = [];
        $amounts = [];
        $colors = [];
        $icons = [];

        foreach ($results as $item) {
            $labels[] = $item->category_name;
            $amounts[] = (float) $item->total_amount;
            $colors[] = $item->category_color ?: '#20B8A8';
            $icons[] = $item->category_icon ?: 'bi-tag';
        }

        return [
            'labels' => $labels,
            'amounts' => $amounts,
            'colors' => $colors,
            'icons' => $icons,
            'raw' => $results,
        ];
    }

    private function applyPeriodFilter($query, ?string $period, ?int $month, ?int $year): void
    {
        $now = Carbon::now();

        if ($period === 'today') {
            $query->whereDate('transaction_date', $now->toDateString());
        } elseif ($period === 'week') {
            $query->whereBetween('transaction_date', [$now->startOfWeek()->toDateString(), $now->endOfWeek()->toDateString()]);
        } elseif ($period === 'month' || ($month && $year)) {
            $m = $month ?: (int)$now->format('m');
            $y = $year ?: (int)$now->format('Y');
            $query->whereMonth('transaction_date', $m)->whereYear('transaction_date', $y);
        } elseif ($period === 'year') {
            $y = $year ?: (int)$now->format('Y');
            $query->whereYear('transaction_date', $y);
        }
    }
}
