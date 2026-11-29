<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\BalanceService;
use App\Services\BudgetService;
use App\Services\SafeToSpendService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimulatorController extends Controller
{
    protected BalanceService $balanceService;
    protected BudgetService $budgetService;
    protected SafeToSpendService $safeToSpendService;

    public function __construct(
        BalanceService $balanceService,
        BudgetService $budgetService,
        SafeToSpendService $safeToSpendService
    ) {
        $this->balanceService = $balanceService;
        $this->budgetService = $budgetService;
        $this->safeToSpendService = $safeToSpendService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $categories = Category::availableFor($user->id)->where('type', 'expense')->orderBy('name')->get();

        $simulationResult = null;

        if ($request->filled('item_name') && $request->filled('price')) {
            $validated = $request->validate([
                'item_name' => 'required|string|max:150',
                'price' => 'required|numeric|min:1',
                'category_id' => 'required|exists:categories,id',
                'purchase_date' => 'nullable|date',
            ]);

            $price = (float) $validated['price'];
            $category = Category::find($validated['category_id']);

            // Current metrics
            $currentBalance = $this->balanceService->getTotalBalance($user);
            $safeSpend = $this->safeToSpendService->calculateSafeDailySpend($user);
            $budgetReport = $this->budgetService->getMonthlyBudgets($user, $now->month, $now->year);

            // Find current category budget
            $catBudget = collect($budgetReport['items'])->firstWhere('category.id', $category->id);
            $catBudgetRemaining = $catBudget ? $catBudget['remaining'] : null;

            // Simulated metrics
            $simulatedBalance = $currentBalance - $price;
            $simulatedLiquidity = max(0, $safeSpend['usable_liquidity'] - $price);
            $simulatedDailySafe = round($simulatedLiquidity / max(1, $safeSpend['days_remaining']), 2);
            $simulatedCatRemaining = $catBudgetRemaining !== null ? $catBudgetRemaining - $price : null;

            // Verdict logic
            if ($price <= $safeSpend['daily_safe_limit'] && ($catBudgetRemaining === null || $catBudgetRemaining >= $price)) {
                $verdict = 'safe';
                $verdictTitle = 'Sangat Aman Dibeli (Green Light)';
                $verdictBadge = 'success';
                $verdictNote = 'Pembelian barang ini berada di bawah batas belanja harian Anda dan tidak melampaui anggaran bulanan.';
            } elseif ($price <= $safeSpend['usable_liquidity']) {
                $verdict = 'caution';
                $verdictTitle = 'Bisa Dibeli dengan Penyesuaian (Yellow Light)';
                $verdictBadge = 'warning';
                $verdictNote = 'Saldo kas mencukupi, namun pembelian ini akan memangkas batas belanja harian Anda menjadi Rp ' . number_format($simulatedDailySafe, 0, ',', '.') . '/hari.';
            } else {
                $verdict = 'danger';
                $verdictTitle = 'Beresiko / Tidak Disarankan (Red Light)';
                $verdictBadge = 'danger';
                $verdictNote = 'Nominal pembelian melebihi likuiditas bebas yang aman setelah memperhitungkan tabungan dan kebutuhan pokok.';
            }

            $simulationResult = [
                'item_name' => $validated['item_name'],
                'price' => $price,
                'category_name' => $category->name,
                'current_balance' => $currentBalance,
                'simulated_balance' => $simulatedBalance,
                'current_daily_safe' => $safeSpend['daily_safe_limit'],
                'simulated_daily_safe' => $simulatedDailySafe,
                'cat_budget_remaining' => $catBudgetRemaining,
                'simulated_cat_remaining' => $simulatedCatRemaining,
                'verdict' => $verdict,
                'verdict_title' => $verdictTitle,
                'verdict_badge' => $verdictBadge,
                'verdict_note' => $verdictNote,
            ];
        }

        return view('user.simulator.index', compact('categories', 'simulationResult'));
    }
}
