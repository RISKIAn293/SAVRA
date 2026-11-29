<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\BalanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected BalanceService $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $month = (int) $request->input('month', $now->format('m'));
        $year = (int) $request->input('year', $now->format('Y'));

        $totalIncome = $this->balanceService->getTotalIncome($user, 'month', $month, $year);
        $totalExpense = $this->balanceService->getTotalExpense($user, 'month', $month, $year);
        $netCashflow = $totalIncome - $totalExpense;

        $categoryExpenses = $this->balanceService->getExpenseByCategory($user, $month, $year);

        $transactions = $user->transactions()
            ->with('category')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date')
            ->get();

        return view('user.reports.index', compact(
            'month',
            'year',
            'totalIncome',
            'totalExpense',
            'netCashflow',
            'categoryExpenses',
            'transactions',
            'user'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $month = (int) $request->input('month', $now->format('m'));
        $year = (int) $request->input('year', $now->format('Y'));

        $transactions = $user->transactions()
            ->with('category')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date')
            ->get();

        $filename = "Laporan_Keuangan_SAVRA_{$year}_{$month}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['ID', 'Tanggal', 'Jenis', 'Kategori', 'Deskripsi', 'Nominal (Rp)', 'Sumber']);

            foreach ($transactions as $t) {
                fputcsv($file, [
                    $t->id,
                    $t->transaction_date->format('Y-m-d'),
                    strtoupper($t->type),
                    $t->category->name ?? 'Kategori',
                    $t->description ?? '-',
                    $t->amount,
                    $t->source,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
