<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AiFinanceService;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiController extends Controller
{
    protected AiFinanceService $aiService;
    protected TransactionService $transactionService;

    public function __construct(AiFinanceService $aiService, TransactionService $transactionService)
    {
        $this->aiService = $aiService;
        $this->transactionService = $transactionService;
    }

    /**
     * AI Smart Recording View
     */
    public function smartRecordingPage()
    {
        $user = Auth::user();
        $categories = Category::availableFor($user->id)->orderBy('name')->get();

        return view('user.ai.smart_recording', compact('categories'));
    }

    /**
     * Parse natural language into draft transactions (DOES NOT SAVE TO DB YET)
     */
    public function parseRecording(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|min:5|max:1000',
        ]);

        $user = Auth::user();
        $drafts = $this->aiService->parseSmartRecording($request->prompt, $user);

        return response()->json([
            'success' => true,
            'drafts' => $drafts,
            'count' => count($drafts),
        ]);
    }

    /**
     * Confirm and commit drafts into database using TransactionService
     */
    public function confirmRecording(Request $request)
    {
        $request->validate([
            'transactions' => 'required|array|min:1',
            'transactions.*.category_id' => 'required|exists:categories,id',
            'transactions.*.type' => 'required|in:income,expense',
            'transactions.*.amount' => 'required|numeric|min:1',
            'transactions.*.description' => 'nullable|string|max:255',
            'transactions.*.transaction_date' => 'required|date',
        ]);

        $user = Auth::user();
        $savedCount = 0;

        foreach ($request->transactions as $item) {
            $item['source'] = 'ai';
            $this->transactionService->createTransaction($user, $item);
            $savedCount++;
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$savedCount} transaksi berhasil diverifikasi dan disimpan ke database!",
            ]);
        }

        return redirect()->route('user.transactions.index')->with('success', "{$savedCount} transaksi AI berhasil diverifikasi dan disimpan ke database!");
    }

    /**
     * AI Finance Assistant View
     */
    public function assistantPage()
    {
        $user = Auth::user();
        return view('user.ai.assistant', compact('user'));
    }

    /**
     * AI Chat handler
     */
    public function assistantChat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:2|max:1000',
        ]);

        $user = Auth::user();
        $response = $this->aiService->askFinanceAssistant($request->message, $user);

        return response()->json([
            'success' => true,
            'data' => $response,
        ]);
    }
}
