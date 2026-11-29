<?php

namespace App\Services;

use App\Models\User;
use App\Models\Budget;
use App\Models\Category;

class BudgetService
{
    /**
     * Get all budgets with live spent amount, remaining, and status indicators
     */
    public function getMonthlyBudgets(User $user, int $month, int $year): array
    {
        $budgets = Budget::with('category')
            ->where('user_id', $user->id)
            ->where('period_month', $month)
            ->where('period_year', $year)
            ->get();

        $result = [];
        $totalBudget = 0;
        $totalSpent = 0;

        foreach ($budgets as $budget) {
            $spent = (float) $user->transactions()
                ->where('category_id', $budget->category_id)
                ->where('type', 'expense')
                ->whereMonth('transaction_date', $month)
                ->whereYear('transaction_date', $year)
                ->sum('amount');

            $amount = (float) $budget->amount;
            $remaining = $amount - $spent;
            $percentage = $amount > 0 ? round(($spent / $amount) * 100, 1) : 0;

            if ($percentage >= 100) {
                $status = 'exceeded'; // Merah
                $badgeClass = 'bg-danger';
                $statusLabel = 'Terlampaui';
            } elseif ($percentage >= 80) {
                $status = 'warning'; // Kuning
                $badgeClass = 'bg-warning text-dark';
                $statusLabel = 'Mendekati Batas';
            } else {
                $status = 'safe'; // Hijau / Teal
                $badgeClass = 'bg-success';
                $statusLabel = 'Terkendali';
            }

            $totalBudget += $amount;
            $totalSpent += $spent;

            $result[] = [
                'model' => $budget,
                'category' => $budget->category,
                'budgeted' => $amount,
                'spent' => $spent,
                'remaining' => $remaining,
                'percentage' => $percentage,
                'status' => $status,
                'badge_class' => $badgeClass,
                'status_label' => $statusLabel,
            ];
        }

        return [
            'items' => $result,
            'total_budget' => $totalBudget,
            'total_spent' => $totalSpent,
            'remaining_budget' => $totalBudget - $totalSpent,
            'overall_percentage' => $totalBudget > 0 ? round(($totalSpent / $totalBudget) * 100, 1) : 0,
        ];
    }

    /**
     * Save (create or update) budget
     */
    public function saveBudget(User $user, array $data): Budget
    {
        // Category must exist and be an expense category
        $category = Category::where('id', $data['category_id'])
            ->availableFor($user->id)
            ->where('type', 'expense')
            ->firstOrFail();

        $budget = Budget::updateOrCreate(
            [
                'user_id' => $user->id,
                'category_id' => $category->id,
                'period_month' => (int) $data['period_month'],
                'period_year' => (int) $data['period_year'],
            ],
            [
                'amount' => $data['amount'],
            ]
        );

        AuditLogService::log(
            $user->id,
            'SAVE_BUDGET',
            'BUDGET',
            "Mengatur anggaran untuk kategori '{$category->name}' periode {$data['period_month']}/{$data['period_year']} sebesar Rp " . number_format($data['amount'], 0, ',', '.') . "."
        );

        return $budget;
    }

    /**
     * Delete budget
     */
    public function deleteBudget(Budget $budget, User $user): bool
    {
        if ($budget->user_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException("Tidak memiliki izin.");
        }

        $catName = $budget->category->name ?? 'Kategori';
        $budget->delete();

        AuditLogService::log(
            $user->id,
            'DELETE_BUDGET',
            'BUDGET',
            "Menghapus anggaran kategori '{$catName}' periode {$budget->period_month}/{$budget->period_year}."
        );

        return true;
    }
}
