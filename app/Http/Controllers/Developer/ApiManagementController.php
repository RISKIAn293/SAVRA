<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

class ApiManagementController extends Controller
{
    public function index()
    {
        $routes = collect(Route::getRoutes())->map(function ($route) {
            return [
                'method' => implode('|', $route->methods()),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => $route->getActionName(),
                'middleware' => implode(', ', $route->gatherMiddleware()),
            ];
        })->filter(function ($item) {
            return !str_starts_with($item['uri'], '_ignition') && !str_starts_with($item['uri'], 'up');
        })->values();

        return view('developer.api.index', compact('routes'));
    }
}
