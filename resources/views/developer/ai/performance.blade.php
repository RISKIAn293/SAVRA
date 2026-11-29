@extends('layouts.app')

@section('title', 'AI Performance — Developer SAVRA')
@section('page_title', 'AI Performance & Usage Monitoring')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Metrik Kinerja & Log Konsumsi AI</h5>
        <p class="text-muted small mb-0">Statistik latensi, tingkat keberhasilan ekstraksi, dan riwayat pemanggilan fitur AI.</p>
    </div>

    <!-- 4 Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Total Panggilan AI</span>
                <h3 class="fw-bold mb-0 text-dark font-monospace mt-1">{{ $totalCalls }}</h3>
                <small class="text-muted" style="font-size: 0.72rem;">Sepanjang sistem aktif</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Tingkat Keberhasilan (Success Rate)</span>
                <h3 class="fw-bold mb-0 text-teal font-monospace mt-1">{{ $successRate }}%</h3>
                <small class="text-muted" style="font-size: 0.72rem;">{{ $successfulCalls }} panggilan sukses</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Total Estimasi Token / Karakter</span>
                <h3 class="fw-bold mb-0 text-dark font-monospace mt-1">{{ number_format($totalTokens, 0, ',', '.') }}</h3>
                <small class="text-muted" style="font-size: 0.72rem;">Efisiensi prompt teroptimasi</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Fitur Terbanyak Digunakan</span>
                <h5 class="fw-bold mb-0 text-dark mt-1 text-capitalize">{{ $featureStats[0]->feature ?? 'Belum ada' }}</h5>
                <small class="text-muted" style="font-size: 0.72rem;">Smart Recording & Assistant</small>
            </div>
        </div>
    </div>

    <!-- AI Usage Logs Table -->
    <div class="savra-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-teal me-2"></i>Riwayat Eksekusi AI (ai_usage_logs)</h6>
            <span class="badge rounded-pill badge-glass">Terkini</span>
        </div>

        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Fitur AI</th>
                        <th>Prompt Input Pengguna</th>
                        <th>Status</th>
                        <th>Token Usage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $l)
                        <tr>
                            <td class="text-muted small">{{ $l->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="fw-semibold">{{ $l->user->name ?? 'User' }}</td>
                            <td><span class="badge rounded-pill badge-glass">{{ $l->feature }}</span></td>
                            <td class="small text-muted">{{ Str::limit($l->prompt, 70) }}</td>
                            <td>
                                <span class="badge {{ $l->status === 'success' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} rounded-pill">
                                    {{ $l->status }}
                                </span>
                            </td>
                            <td class="font-monospace small">{{ $l->token_usage }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada log aktivitas AI.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection
