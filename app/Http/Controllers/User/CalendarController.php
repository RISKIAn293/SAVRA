<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $month = (int) $request->input('month', $now->format('m'));
        $year = (int) $request->input('year', $now->format('Y'));

        $date = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $date->daysInMonth;
        $startDayOfWeek = $date->dayOfWeekIso; // 1 (Mon) - 7 (Sun)

        $transactions = $user->transactions()
            ->with('category')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date')
            ->get();

        $eventsByDay = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $eventsByDay[$d] = [
                'income' => 0,
                'expense' => 0,
                'items' => [],
            ];
        }

        foreach ($transactions as $t) {
            $day = (int) $t->transaction_date->format('j');
            if (isset($eventsByDay[$day])) {
                if ($t->type === 'income') {
                    $eventsByDay[$day]['income'] += (float) $t->amount;
                } else {
                    $eventsByDay[$day]['expense'] += (float) $t->amount;
                }
                $eventsByDay[$day]['items'][] = $t;
            }
        }

        // Active savings goals with target dates in this month/year
        $savingsGoals = $user->savingsGoals()
            ->whereMonth('target_date', $month)
            ->whereYear('target_date', $year)
            ->get();

        return view('user.calendar.index', compact(
            'date',
            'month',
            'year',
            'daysInMonth',
            'startDayOfWeek',
            'eventsByDay',
            'savingsGoals'
        ));
    }
}
