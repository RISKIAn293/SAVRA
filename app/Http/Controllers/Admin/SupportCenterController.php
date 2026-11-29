<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('admin.support.index', compact('tickets'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'admin_reply' => 'required|string|min:5',
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $ticket->update([
            'admin_reply' => $validated['admin_reply'],
            'status' => $validated['status'],
            'replied_at' => now(),
        ]);

        AuditLogService::log($admin->id, 'REPLY_TICKET', 'SUPPORT', "Membalas tiket #{$ticket->id}: status menjadi {$validated['status']}.");

        return back()->with('success', 'Balasan tiket berhasil dikirim kepada pengguna!');
    }
}
