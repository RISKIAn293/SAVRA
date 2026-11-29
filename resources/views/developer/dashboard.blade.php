@extends('layouts.app')

@section('title', 'System Overview — Developer SAVRA')
@section('page_title', 'Developer System Control Center')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">SAVRA Technical Control Center</h4>
            <p class="text-muted small mb-0">Pemantauan kesehatan server, runtime PHP/Laravel, status database MySQL, dan konfigurasi AI.</p>
        </div>
        <span class="badge bg-dark rounded-pill px-3 py-1 font-monospace">
            Developer Superuser
        </span>
    </div>

    <!-- 4 Technical Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Framework & Runtime</span>
                <div class="my-1">
                    <h5 class="fw-bold mb-0 text-dark font-monospace">Laravel {{ $laravelVersion }}</h5>
                    <small class="text-teal fw-semibold">PHP {{ $phpVersion }}</small>
                </div>
                <small class="text-muted" style="font-size: 0.72rem;">Environment: {{ app()->environment() }}</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Koneksi Database</span>
                <div class="my-1">
                    <h5 class="fw-bold mb-0 text-teal font-monospace text-uppercase">{{ $dbConnection }}</h5>
                    <small class="text-dark fw-bold">{{ $databaseSizeMb }} MB</small>
                </div>
                <small class="text-muted" style="font-size: 0.72rem;">Database: {{ config('database.connections.mysql.database') }}</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Konsumsi Memori Real-Time</span>
                <div class="my-1">
                    <h5 class="fw-bold mb-0 text-dark font-monospace">{{ $memoryUsage }} MB</h5>
                    <small class="text-muted">Peak: {{ $memoryPeak }} MB</small>
                </div>
                <small class="text-muted" style="font-size: 0.72rem;">Memory Limit: {{ ini_get('memory_limit') }}</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3 border-start border-4 border-teal" style="border-left-color: var(--savra-teal) !important;">
                <span class="text-muted small">Status Sistem AI & Fitur</span>
                <div class="my-1">
                    <span class="badge {{ $aiEnabled === '1' ? 'bg-success' : 'bg-danger' }} rounded-pill px-2 py-1">
                        {{ $aiEnabled === '1' ? 'AI Engine Active' : 'AI Disabled' }}
                    </span>
                    <span class="badge {{ $maintenance === '1' ? 'bg-warning text-dark' : 'badge-glass' }} rounded-pill ms-1">
                        {{ $maintenance === '1' ? 'Maintenance ON' : 'Live' }}
                    </span>
                </div>
                <small class="text-muted" style="font-size: 0.72rem;">Model: {{ \App\Models\SystemSetting::get('ai_model', 'gemini-1.5-flash') }}</small>
            </div>
        </div>
    </div>

    <!-- Quick Navigation to Control Modules -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('developer.server.index') }}" class="savra-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
                <i class="bi bi-hdd-network text-teal fs-3"></i>
                <div>
                    <strong class="d-block">Server Monitoring</strong>
                    <small class="text-muted">Spesifikasi & Disk</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('developer.database.index') }}" class="savra-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
                <i class="bi bi-database text-teal fs-3"></i>
                <div>
                    <strong class="d-block">Database Monitor</strong>
                    <small class="text-muted">19 Tabel Aktif</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('developer.logs.index') }}" class="savra-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
                <i class="bi bi-file-earmark-code text-teal fs-3"></i>
                <div>
                    <strong class="d-block">Application Logs</strong>
                    <small class="text-muted">Log Viewer & Error</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('developer.backup.index') }}" class="savra-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
                <i class="bi bi-cloud-arrow-down text-teal fs-3"></i>
                <div>
                    <strong class="d-block">Backup & SQL</strong>
                    <small class="text-muted">Dump Database</small>
                </div>
            </a>
        </div>
    </div>

    <!-- System Audit Trail -->
    <div class="savra-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-shield-check text-teal me-2"></i>Jejak Audit Seluruh Sistem</h6>
            <a href="{{ route('developer.audit.index') }}" class="btn btn-savra-outline btn-sm">Semua Audit Log</a>
        </div>

        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAudits as $a)
                        <tr>
                            <td class="text-muted small">{{ $a->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if($a->user)
                                    <span class="fw-semibold">{{ $a->user->name }}</span>
                                    <span class="badge rounded-pill badge-glass ms-1" style="font-size: 0.65rem;">{{ $a->user->role }}</span>
                                @else
                                    <span class="text-muted fst-italic">System</span>
                                @endif
                            </td>
                            <td><span class="badge rounded-pill badge-glass">{{ $a->module }}</span></td>
                            <td class="font-monospace fw-bold" style="font-size: 0.8rem;">{{ $a->action }}</td>
                            <td class="small">{{ $a->description }}</td>
                            <td class="font-monospace text-muted small">{{ $a->ip_address ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
