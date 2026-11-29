<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tickets = $user->supportTickets()->orderByDesc('created_at')->paginate(10);

        return view('user.support.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10',
            'priority' => 'required|in:low,medium,high',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        AuditLogService::log($user->id, 'CREATE_TICKET', 'SUPPORT', "Membuat tiket bantuan #{$ticket->id}: '{$ticket->subject}'.");

        return back()->with('success', 'Tiket bantuan berhasil dikirim! Tim Admin SAVRA akan segera menindaklanjuti.');
    }
}
