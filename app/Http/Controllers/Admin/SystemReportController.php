<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SystemReportController extends Controller
{
    public function index()
    {
        $monthlyVolume = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $d = Carbon::now()->subMonths($i);
            $labels[] = $d->translatedFormat('M Y');

            $inc = (float) Transaction::where('type', 'income')
                ->whereMonth('transaction_date', $d->month)
                ->whereYear('transaction_date', $d->year)
                ->sum('amount');

            $exp = (float) Transaction::where('type', 'expense')
                ->whereMonth('transaction_date', $d->month)
                ->whereYear('transaction_date', $d->year)
                ->sum('amount');

            $monthlyVolume[] = [
                'period' => $d->translatedFormat('F Y'),
                'income' => $inc,
                'expense' => $exp,
                'transactions' => Transaction::whereMonth('transaction_date', $d->month)->whereYear('transaction_date', $d->year)->count(),
            ];
        }

        // Top categories overall platform
        $topCategories = Transaction::join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name', 'categories.type', DB::raw('COUNT(transactions.id) as total_tx'), DB::raw('SUM(transactions.amount) as total_amount'))
            ->groupBy('categories.id', 'categories.name', 'categories.type')
            ->orderByDesc('total_amount')
            ->limit(8)
            ->get();

        return view('admin.reports.index', compact('monthlyVolume', 'labels', 'topCategories'));
    }
}
