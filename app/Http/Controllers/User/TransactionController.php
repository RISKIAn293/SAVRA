<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\Services\BalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;
    protected BalanceService $balanceService;

    public function __construct(TransactionService $transactionService, BalanceService $balanceService)
    {
        $this->transactionService = $transactionService;
        $this->balanceService = $balanceService;
    }

    /**
     * Combined Transaction History
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = $user->transactions()->with('category');

        // Search description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        // Type filter
        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Date filters
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Month filter
        if ($request->filled('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('transaction_date', $request->year);
        }

        $transactions = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(15)->withQueryString();

        $categories = Category::availableFor($user->id)->orderBy('name')->get();

        $totalBalance = $this->balanceService->getTotalBalance($user);
        $totalIncome = $this->balanceService->getTotalIncome($user, 'all');
        $totalExpense = $this->balanceService->getTotalExpense($user, 'all');

        return view('user.transactions.index', compact(
            'transactions',
            'categories',
            'totalBalance',
            'totalIncome',
            'totalExpense'
        ));
    }

    /**
     * Dedicated Income Management
     */
    public function income(Request $request)
    {
        $user = Auth::user();
        $query = $user->transactions()->with('category')->where('type', 'income');

        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }

        $transactions = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(12)->withQueryString();
        $categories = Category::availableFor($user->id)->where('type', 'income')->orderBy('name')->get();

        $totalIncomeMonth = $this->balanceService->getTotalIncome($user, 'month');
        $totalIncomeAll = $this->balanceService->getTotalIncome($user, 'all');

        return view('user.transactions.income', compact(
            'transactions',
            'categories',
            'totalIncomeMonth',
            'totalIncomeAll'
        ));
    }

    /**
     * Dedicated Expense Management
     */
    public function expense(Request $request)
    {
        $user = Auth::user();
        $query = $user->transactions()->with('category')->where('type', 'expense');

        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }

        $transactions = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(12)->withQueryString();
        $categories = Category::availableFor($user->id)->where('type', 'expense')->orderBy('name')->get();

        $totalExpenseMonth = $this->balanceService->getTotalExpense($user, 'month');
        $totalExpenseAll = $this->balanceService->getTotalExpense($user, 'all');

        return view('user.transactions.expense', compact(
            'transactions',
            'categories',
            'totalExpenseMonth',
            'totalExpenseAll'
        ));
    }

    /**
     * Store new transaction
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        try {
            $this->transactionService->createTransaction($user, $validated);

            $msg = $validated['type'] === 'income' ? 'Pemasukan berhasil dicatat!' : 'Pengeluaran berhasil dicatat!';
            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Update transaction
     */
    public function update(Request $request, Transaction $transaction)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        try {
            $this->transactionService->updateTransaction($transaction, $validated, $user);
            return back()->with('success', 'Transaksi berhasil diperbarui!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Delete transaction
     */
    public function destroy(Transaction $transaction)
    {
        $user = Auth::user();

        try {
            $this->transactionService->deleteTransaction($transaction, $user);
            return back()->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
