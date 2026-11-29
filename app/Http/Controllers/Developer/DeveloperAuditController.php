<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class DeveloperAuditController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        $logs = $query->orderByDesc('created_at')->paginate(25)->withQueryString();
        $modules = AuditLog::select('module')->distinct()->pluck('module');

        return view('developer.audit.index', compact('logs', 'modules'));
    }
}
