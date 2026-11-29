<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use App\Services\BudgetService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    protected BudgetService $budgetService;

    public function __construct(BudgetService $budgetService)
    {
        $this->budgetService = $budgetService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $month = (int) $request->input('month', $now->format('m'));
        $year = (int) $request->input('year', $now->format('Y'));

        $budgetData = $this->budgetService->getMonthlyBudgets($user, $month, $year);

        // Expense categories available for setting budget
        $categories = Category::availableFor($user->id)
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        return view('user.budgets.index', compact('budgetData', 'categories', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1000',
            'period_month' => 'required|integer|between:1,12',
            'period_year' => 'required|integer|min:2020|max:2099',
        ]);

        try {
            $this->budgetService->saveBudget($user, $validated);
            return back()->with('success', 'Anggaran berhasil disimpan!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, Budget $budget)
    {
        $user = Auth::user();

        if ($budget->user_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki izin mengubah anggaran ini.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
        ]);

        $budget->update([
            'amount' => $validated['amount'],
        ]);

        \App\Services\AuditLogService::log(
            $user->id,
            'UPDATE_BUDGET',
            'BUDGET',
            "Memperbarui limit anggaran kategori '{$budget->category->name}' menjadi Rp " . number_format($validated['amount'], 0, ',', '.') . "."
        );

        return back()->with('success', 'Anggaran berhasil diperbarui!');
    }

    public function destroy(Budget $budget)
    {
        $user = Auth::user();

        try {
            $this->budgetService->deleteBudget($budget, $user);
            return back()->with('success', 'Anggaran berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
