<?php

namespace App\Services;

use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SpendingIntelligenceService
{
    /**
     * Top Expense Categories
     */
    public function getTopExpenseCategories(User $user, int $month, int $year, int $limit = 5): array
    {
        $totalMonthlyExpense = (float) $user->transactions()
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $categories = $user->transactions()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.type', 'expense')
            ->whereMonth('transactions.transaction_date', $month)
            ->whereYear('transactions.transaction_date', $year)
            ->select(
                'categories.id',
                'categories.name',
                'categories.color',
                'categories.icon',
                DB::raw('COUNT(transactions.id) as transaction_count'),
                DB::raw('SUM(transactions.amount) as total_amount')
            )
            ->groupBy('categories.id', 'categories.name', 'categories.color', 'categories.icon')
            ->orderByDesc('total_amount')
            ->limit($limit)
            ->get();

        $result = [];
        foreach ($categories as $cat) {
            $amount = (float) $cat->total_amount;
            $percentage = $totalMonthlyExpense > 0 ? round(($amount / $totalMonthlyExpense) * 100, 1) : 0;

            $result[] = [
                'name' => $cat->name,
                'color' => $cat->color ?: '#20B8A8',
                'icon' => $cat->icon ?: 'bi-tag',
                'count' => $cat->transaction_count,
                'amount' => $amount,
                'percentage' => $percentage,
            ];
        }

        return [
            'total_expense' => $totalMonthlyExpense,
            'categories' => $result,
        ];
    }

    /**
     * Compare this month vs previous month
     */
    public function getMonthOverMonthComparison(User $user): array
    {
        $now = Carbon::now();
        $thisMonth = (int) $now->format('m');
        $thisYear = (int) $now->format('Y');

        $lastMonthDate = Carbon::now()->subMonth();
        $lastMonth = (int) $lastMonthDate->format('m');
        $lastYear = (int) $lastMonthDate->format('Y');

        $thisMonthExpense = (float) $user->transactions()
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $thisMonth)
            ->whereYear('transaction_date', $thisYear)
            ->sum('amount');

        $lastMonthExpense = (float) $user->transactions()
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $lastMonth)
            ->whereYear('transaction_date', $lastYear)
            ->sum('amount');

        $difference = $thisMonthExpense - $lastMonthExpense;
        $percentageChange = $lastMonthExpense > 0 ? round(($difference / $lastMonthExpense) * 100, 1) : 0;

        return [
            'this_month_expense' => $thisMonthExpense,
            'last_month_expense' => $lastMonthExpense,
            'difference' => $difference,
            'percentage_change' => $percentageChange,
            'is_increase' => $difference > 0,
        ];
    }

    /**
     * Detect unusual single transactions (outliers > 2x average transaction)
     */
    public function getUnusualExpenseAlerts(User $user, int $month, int $year): array
    {
        $avgAmount = (float) $user->transactions()
            ->where('type', 'expense')
            ->avg('amount');

        if ($avgAmount <= 0) {
            return [];
        }

        $threshold = $avgAmount * 2;

        return $user->transactions()
            ->with('category')
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->where('amount', '>=', $threshold)
            ->orderByDesc('amount')
            ->limit(5)
            ->get()
            ->map(function ($t) use ($avgAmount) {
                return [
                    'id' => $t->id,
                    'description' => $t->description ?: 'Pengeluaran',
                    'category' => $t->category->name ?? 'Umum',
                    'amount' => (float) $t->amount,
                    'date' => $t->transaction_date->format('d M Y'),
                    'ratio' => round($t->amount / $avgAmount, 1),
                ];
            })
            ->toArray();
    }
}
