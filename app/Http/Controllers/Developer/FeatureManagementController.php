<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeatureManagementController extends Controller
{
    public function index()
    {
        $features = [
            'ai_enabled' => ['name' => 'AI Smart Assistant & Recording', 'desc' => 'Aktifkan pemrosesan bahasa alami dan AI chatbot keuangan.'],
            'allow_user_registration' => ['name' => 'Pendaftaran Akun Publik', 'desc' => 'Izinkan pengguna baru mendaftar mandiri dari halaman register.'],
            'export_enabled' => ['name' => 'Ekspor Laporan CSV', 'desc' => 'Izinkan pengguna mengekspor transaksi dan ringkasan ke format file CSV/Excel.'],
            'simulator_enabled' => ['name' => 'What-If Purchase Simulator', 'desc' => 'Fitur simulasi pembelian barang sebelum transaksi dilakukan.'],
            'forecast_enabled' => ['name' => 'Financial Forecast (Proyeksi Saldo)', 'desc' => 'Proyeksi matematis saldo kas pengguna untuk 1-3 bulan ke depan.'],
        ];

        $states = [];
        foreach ($features as $key => $info) {
            $states[$key] = SystemSetting::get($key, '1');
        }

        return view('developer.features.index', compact('features', 'states'));
    }

    public function toggle(Request $request, string $key)
    {
        $dev = Auth::user();

        $current = SystemSetting::get($key, '1');
        $new = $current === '1' ? '0' : '1';

        SystemSetting::set($key, $new);

        AuditLogService::log($dev->id, 'TOGGLE_FEATURE', 'FEATURE', "Developer mengubah status fitur '{$key}' menjadi '{$new}'.");

        return back()->with('success', "Status fitur berhasil diperbarui.");
    }
}
