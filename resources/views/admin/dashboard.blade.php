@extends('layouts.app')

@section('title', 'Admin Dashboard — SAVRA')
@section('page_title', 'Admin Operations Dashboard')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pusat Kendali Operasional SAVRA</h4>
            <p class="text-muted small mb-0">Pantau pertumbuhan pengguna, statistik transaksi agregat, dan operasional layanan.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 font-monospace">
            Admin Access Level
        </span>
    </div>

    <!-- 4 Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(32,184,168,0.15);">
                        <i class="bi bi-people-fill text-teal fs-5"></i>
                    </div>
                    <span class="text-muted small">Total Pengguna Terdaftar</span>
                </div>
                <div class="d-flex align-items-baseline gap-2 mt-1">
                    <h3 class="fw-bold mb-0 text-dark font-monospace">{{ $totalUsers }}</h3>
                    <span class="badge bg-success-subtle text-success small">{{ $activeUsers }} Aktif</span>
                </div>
                <small class="text-muted" style="font-size: 0.75rem;">+{{ $totalAdmins }} Admin & {{ $totalDevelopers }} Developer</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(32,184,168,0.15);">
                        <i class="bi bi-arrow-left-right text-teal fs-5"></i>
                    </div>
                    <span class="text-muted small">Total Transaksi Agregat</span>
                </div>
                <h3 class="fw-bold mb-0 text-teal font-monospace mt-1">{{ number_format($totalTransactionsCount, 0, ',', '.') }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;">Tercatat di seluruh database</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(34,211,238,0.14);">
                        <i class="bi bi-currency-exchange text-info fs-5"></i>
                    </div>
                    <span class="text-muted small">Volume Perputaran Dana</span>
                </div>
                <h4 class="fw-bold mb-0 text-dark font-monospace mt-1 text-nowrap">Rp {{ number_format($totalIncomeVolume + $totalExpenseVolume, 0, ',', '.') }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Total pemasukan + pengeluaran</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between" style="border-left: 4px solid #f59e0b !important;">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(245,158,11,0.15);">
                        <i class="bi bi-headset text-warning fs-5"></i>
                    </div>
                    <span class="text-muted small">Tiket Bantuan Terbuka</span>
                </div>
                <h3 class="fw-bold mb-0 text-warning font-monospace mt-1">{{ $openTicketsCount }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;">Memerlukan respon administrator</small>
            </div>
        </div>
    </div>

    <!-- Chart & Recent Registrations -->
    <div class="row g-4 mb-4">
        
        <!-- User Growth Chart -->
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-teal me-2"></i>Pertumbuhan Pengguna Baru (6 Bulan Terakhir)</h6>
                <div style="height: 260px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-person-plus text-teal me-2"></i>Pengguna Baru</h6>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-savra-outline btn-sm">Semua</a>
                    </div>

                    <div class="list-group list-group-flush">
                        @foreach($recentUsers as $u)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-light">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-pill" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size: 0.85rem;">{{ $u->name }}</div>
                                        <small class="text-muted">{{ $u->email }}</small>
                                    </div>
                                </div>
                                <span class="badge {{ $u->status === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill" style="font-size: 0.7rem;">
                                    {{ ucfirst($u->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-top border-light mt-2">
                    <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Privasi terjamin: Data transaksi rinci pengguna tetap terlindungi.</small>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Audit Activities -->
    <div class="savra-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-journal-text text-teal me-2"></i>Aktivitas Operasional Terkini (Audit Log)</h6>
            <a href="{{ route('admin.audit.index') }}" class="btn btn-savra-outline btn-sm">Lihat Seluruh Log</a>
        </div>

        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna / Akun</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Keterangan Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAudits as $log)
                        <tr>
                            <td class="text-muted small">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td class="fw-semibold">{{ $log->user->name ?? 'Sistem Otomatis' }}</td>
                            <td><span class="badge rounded-pill badge-glass">{{ $log->module }}</span></td>
                            <td class="fw-bold font-monospace" style="font-size: 0.8rem;">{{ $log->action }}</td>
                            <td class="text-muted small">{{ $log->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('growthChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($growthLabels) !!},
            datasets: [{
                label: 'Pendaftaran Pengguna Baru',
                data: {!! json_encode($growthData) !!},
                backgroundColor: 'rgba(32, 184, 168, 0.75)',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
