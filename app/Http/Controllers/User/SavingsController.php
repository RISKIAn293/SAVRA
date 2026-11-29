<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SavingsGoal;
use App\Services\SavingsGoalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingsController extends Controller
{
    protected SavingsGoalService $savingsService;

    public function __construct(SavingsGoalService $savingsService)
    {
        $this->savingsService = $savingsService;
    }

    public function index()
    {
        $user = Auth::user();

        $goals = $user->savingsGoals()
            ->with(['contributions' => fn($q) => $q->orderByDesc('contribution_date')])
            ->orderByRaw("FIELD(status, 'in_progress', 'achieved', 'cancelled')")
            ->orderByDesc('id')
            ->get();

        $totalTarget = (float) $goals->sum('target_amount');
        $totalSaved = (float) $goals->sum('current_amount');
        $overallPercentage = $totalTarget > 0 ? round(($totalSaved / $totalTarget) * 100, 1) : 0;

        return view('user.savings.index', compact('goals', 'totalTarget', 'totalSaved', 'overallPercentage'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'target_amount' => 'required|numeric|min:10000',
            'current_amount' => 'nullable|numeric|min:0',
            'target_date' => 'nullable|date',
            'color' => 'nullable|string|max:20',
        ]);

        try {
            $this->savingsService->createGoal($user, $validated);
            return back()->with('success', 'Target tabungan berhasil dibuat!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, SavingsGoal $savingsGoal)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'target_amount' => 'required|numeric|min:10000',
            'target_date' => 'nullable|date',
            'status' => 'required|in:in_progress,achieved,cancelled',
            'color' => 'nullable|string|max:20',
        ]);

        try {
            $this->savingsService->updateGoal($savingsGoal, $validated, $user);
            return back()->with('success', 'Target tabungan berhasil diperbarui!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function contribute(Request $request, SavingsGoal $savingsGoal)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'contribution_date' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        try {
            $this->savingsService->addContribution($savingsGoal, $validated, $user);
            return back()->with('success', 'Setoran tabungan berhasil dicatat!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(SavingsGoal $savingsGoal)
    {
        $user = Auth::user();

        try {
            $this->savingsService->deleteGoal($savingsGoal, $user);
            return back()->with('success', 'Target tabungan berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
