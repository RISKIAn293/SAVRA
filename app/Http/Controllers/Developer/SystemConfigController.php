<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SystemConfigController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::orderBy('key')->get();
        return view('developer.config.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $dev = Auth::user();

        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string',
        ]);

        foreach ($validated['settings'] as $key => $val) {
            SystemSetting::set($key, $val ?? '');
        }

        AuditLogService::log($dev->id, 'UPDATE_SYSTEM_CONFIG', 'SYSTEM', "Developer memperbarui pengaturan sistem.");

        return back()->with('success', 'Konfigurasi sistem berhasil diperbarui!');
    }
}
