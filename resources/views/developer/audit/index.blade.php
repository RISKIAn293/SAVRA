@extends('layouts.app')

@section('title', 'Full System Audit Log — Developer SAVRA')
@section('page_title', 'Full System Audit Trail')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Full System Audit Trail</h4>
            <p class="text-muted small mb-0">Jejak lengkap semua aktivitas lintas peran — pengguna, admin, dan developer — termasuk perubahan konfigurasi sistem.</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-dark rounded-pill px-3 py-2 font-monospace" style="font-size: 0.72rem;">
                <i class="bi bi-shield-lock-fill me-1"></i> Read-Only Log
            </span>
        </div>
    </div>

    <div class="savra-card p-4">

        <!-- Filter Bar -->
        <form action="{{ route('developer.audit.index') }}" method="GET" class="row g-2 mb-4 p-3 rounded-4" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.4);">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text border-end-0 bg-transparent text-white-50 border-white border-opacity-10">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="action" class="form-control border-start-0 ps-0" 
                           placeholder="Cari nama aksi (mis: CREATE_TRANSACTION, TOGGLE_FEATURE)..." 
                           value="{{ request('action') }}">
                </div>
            </div>
            <div class="col-6 col-md-4">
                <select name="module" class="form-select form-select-sm">
                    <option value="">🗂 Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-savra-navy btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if(request()->anyFilled(['action', 'module']))
                    <a href="{{ route('developer.audit.index') }}" class="btn btn-outline-secondary btn-sm text-white" title="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Results Info -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <small class="text-white-50">
                Menampilkan <strong class="text-white">{{ $logs->firstItem() }}–{{ $logs->lastItem() }}</strong> dari 
                <strong class="text-white">{{ $logs->total() }}</strong> entri log
                @if(request()->anyFilled(['action', 'module']))
                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 ms-2 rounded-pill">Filter aktif</span>
                @endif
            </small>
            <small class="text-white-50">25 per halaman</small>
        </div>

        <!-- Log Table -->
        <div class="table-responsive rounded-4 overflow-hidden">
            <table class="table savra-table align-middle" style="font-size: 0.85rem;">
                <thead>
                    <tr>
                        <th style="width: 140px;">Waktu (WIB)</th>
                        <th>Pelaku</th>
                        <th style="width: 120px;">Modul</th>
                        <th style="width: 200px;">Aksi</th>
                        <th>Deskripsi</th>
                        <th style="width: 120px;">IP Address</th>
                        <th style="width: 80px;">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-white-50 font-monospace" style="font-size: 0.75rem;">
                                {{ $log->created_at->format('d/m/Y') }}<br>
                                <span class="text-white fw-semibold">{{ $log->created_at->format('H:i:s') }}</span>
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="fw-semibold text-white">{{ $log->user->name }}</div>
                                    <small class="text-white-50">{{ $log->user->email }}</small>
                                @else
                                    <span class="text-white-50 fst-italic small">Sistem / Anonim</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $moduleColors = [
                                        'TRANSACTION' => 'bg-primary bg-opacity-10 text-primary',
                                        'BUDGET' => 'bg-warning bg-opacity-10 text-warning',
                                        'AUTH' => 'bg-danger bg-opacity-10 text-danger',
                                        'FEATURE' => 'bg-info bg-opacity-10 text-info',
                                        'USER' => 'bg-success bg-opacity-10 text-success',
                                        'SYSTEM' => 'bg-dark bg-opacity-10 text-dark',
                                        'SAVINGS' => 'bg-success bg-opacity-10 text-success',
                                        'CATEGORY' => 'bg-secondary bg-opacity-10 text-secondary',
                                        'SUPPORT' => 'bg-warning bg-opacity-10 text-warning',
                                        'AUDIT' => 'bg-dark bg-opacity-10 text-dark',
                                    ];
                                    $mc = $moduleColors[$log->module] ?? 'bg-secondary bg-opacity-10 text-secondary';
                                @endphp
                                <span class="badge {{ $mc }} border border-opacity-25 rounded-pill px-2" style="font-size: 0.72rem;">
                                    {{ $log->module }}
                                </span>
                            </td>
                            <td class="font-monospace fw-bold text-white" style="font-size: 0.75rem; word-break: break-word;">
                                {{ $log->action }}
                            </td>
                            <td class="small text-white" style="max-width: 300px; word-break: break-word;">
                                {{ $log->description }}
                            </td>
                            <td class="font-monospace text-muted" style="font-size: 0.75rem;">
                                {{ $log->ip_address ?: '—' }}
                            </td>
                            <td>
                                @if($log->user)
                                    @php
                                        $roleStyle = match($log->user->role) {
                                            'developer' => 'bg-dark text-white',
                                            'admin'     => 'bg-warning text-dark',
                                            default     => 'bg-teal text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $roleStyle }} px-2" style="font-size: 0.65rem;">
                                        {{ strtoupper($log->user->role) }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-2" style="font-size: 0.65rem;">SYSTEM</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="mb-2" style="font-size: 2.5rem;">🔍</div>
                                <div class="fw-semibold">Tidak ada entri log ditemukan</div>
                                <small>Coba ubah filter pencarian di atas</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}
            </small>
            {{ $logs->links() }}
        </div>

    </div>

    <!-- Info Card -->
    <div class="savra-card p-4 mt-3" style="border-left: 4px solid var(--savra-navy);">
        <h6 class="fw-bold mb-2 text-dark"><i class="bi bi-info-circle-fill me-2 text-teal"></i>Panduan Audit Log</h6>
        <div class="row g-3 small text-muted">
            <div class="col-12 col-md-4">
                <strong class="text-dark">Retensi Data:</strong><br>
                Log audit disimpan secara permanen dan tidak dapat dihapus melalui UI untuk menjaga integritas rekam jejak.
            </div>
            <div class="col-12 col-md-4">
                <strong class="text-dark">Pemfilteran:</strong><br>
                Filter kombinasi modul + aksi untuk mengisolasi kejadian spesifik, misalnya semua aksi <code>AUTH</code> + <code>LOGIN_FAILED</code>.
            </div>
            <div class="col-12 col-md-4">
                <strong class="text-dark">IP Tracking:</strong><br>
                Alamat IP dicatat dari header HTTP request. Nilai <code>—</code> berarti aksi dijalankan secara server-side atau via CLI artisan.
            </div>
        </div>
    </div>

</div>
@endsection
