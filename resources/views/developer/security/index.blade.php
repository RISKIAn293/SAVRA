@extends('layouts.app')

@section('title', 'Security Monitoring — Developer SAVRA')
@section('page_title', 'Keamanan & Sesi Sistem')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Pemantauan Keamanan & Sesi Autentikasi</h5>
        <p class="text-muted small mb-0">Deteksi percobaan login gagal, audit otentikasi akun, dan sesi database aktif.</p>
    </div>

    <!-- Active Sessions Table -->
    <div class="savra-card p-4 mb-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-person-check text-teal me-2"></i>Sesi Pengguna Aktif (Database Session Driver)</h6>
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                        <th>Aktivitas Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeSessions as $s)
                        <tr>
                            <td class="fw-semibold">{{ $s->name }} ({{ $s->email }})</td>
                            <td><span class="badge rounded-pill badge-glass text-capitalize">{{ $s->role }}</span></td>
                            <td class="font-monospace text-muted small">{{ $s->ip_address ?: '-' }}</td>
                            <td class="text-muted small text-truncate" style="max-width: 250px;">{{ $s->user_agent }}</td>
                            <td class="text-muted small">{{ \Carbon\Carbon::createFromTimestamp($s->last_activity)->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Tidak ada sesi aktif lain.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- Failed Logins -->
        <div class="col-12 col-lg-6">
            <div class="savra-card p-4 h-100 border-start border-4 border-danger">
                <h6 class="fw-bold mb-3 text-danger"><i class="bi bi-shield-x me-2"></i>Upaya Login Gagal (Failed Logins)</h6>
                <div class="list-group list-group-flush">
                    @forelse($failedLogins as $f)
                        <div class="list-group-item px-0 py-2 border-light small">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">{{ $f->description }}</strong>
                                <span class="badge bg-danger-subtle text-danger">{{ $f->created_at->diffForHumans() }}</span>
                            </div>
                            <small class="text-muted font-monospace">IP: {{ $f->ip_address ?: 'Unknown' }} | Agent: {{ Str::limit($f->user_agent, 40) }}</small>
                        </div>
                    @empty
                        <p class="text-muted small mb-0 py-3">Tidak ada upaya login gagal yang mencurigakan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Successful Logins -->
        <div class="col-12 col-lg-6">
            <div class="savra-card p-4 h-100 border-start border-4 border-success">
                <h6 class="fw-bold mb-3 text-success"><i class="bi bi-shield-check me-2"></i>Login Berhasil Terbaru</h6>
                <div class="list-group list-group-flush">
                    @foreach($recentLogins as $rl)
                        <div class="list-group-item px-0 py-2 border-light small">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">{{ $rl->user->name ?? 'User' }} ({{ $rl->user->role ?? '-' }})</strong>
                                <span class="badge bg-success-subtle text-success">{{ $rl->created_at->diffForHumans() }}</span>
                            </div>
                            <small class="text-muted font-monospace">IP: {{ $rl->ip_address ?: '-' }} | {{ $rl->description }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
