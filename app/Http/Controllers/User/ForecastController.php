<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\FinancialForecastService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForecastController extends Controller
{
    protected FinancialForecastService $forecastService;

    public function __construct(FinancialForecastService $forecastService)
    {
        $this->forecastService = $forecastService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $months = (int) $request->input('months', 3);
        $months = max(1, min(6, $months));

        $forecast = $this->forecastService->generateForecast($user, $months);

        return view('user.forecast.index', compact('forecast', 'months'));
    }
}
