<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiConfigController extends Controller
{
    public function index()
    {
        $aiEnabled = SystemSetting::get('ai_enabled', '1');
        $apiKey = SystemSetting::get('gemini_api_key', '');
        $aiModel = SystemSetting::get('ai_model', 'gemini-1.5-flash');

        $hasEnvKey = !empty(env('GEMINI_API_KEY'));

        return view('developer.ai.config', compact('aiEnabled', 'apiKey', 'aiModel', 'hasEnvKey'));
    }

    public function update(Request $request)
    {
        $dev = Auth::user();

        $validated = $request->validate([
            'ai_enabled' => 'required|in:0,1',
            'gemini_api_key' => 'nullable|string',
            'ai_model' => 'required|string|max:50',
        ]);

        SystemSetting::set('ai_enabled', $validated['ai_enabled'], 'Status AI System');
        SystemSetting::set('gemini_api_key', $validated['gemini_api_key'] ?? '', 'Gemini API Key');
        SystemSetting::set('ai_model', $validated['ai_model'], 'Model AI');

        AuditLogService::log($dev->id, 'UPDATE_AI_CONFIG', 'AI', 'Memperbarui konfigurasi sistem AI dan model.');

        return back()->with('success', 'Konfigurasi AI berhasil disimpan!');
    }
}
