@extends('layouts.app')

@section('title', 'Daily Safe-to-Spend — SAVRA')
@section('page_title', 'Daily Safe-to-Spend')

@section('content')
<div class="container-fluid px-0">
    
    <!-- Hero / Big Metric Card -->
    <div class="savra-card savra-card-gradient p-4 mb-4 text-white shadow">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill px-3 py-1 font-monospace" style="background: rgba(255,255,255,0.12); color: #8CE6C0; border: 1px solid rgba(255,255,255,0.2); font-size: 0.75rem;">
                        <i class="bi bi-shield-check text-teal me-1"></i> Algoritma Keamanan Finansial
                    </span>
                    <span class="badge bg-{{ $safeSpend['badge_color'] }}-subtle text-{{ $safeSpend['badge_color'] }} rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                        {{ ucfirst($safeSpend['health_status']) }}
                    </span>
                </div>
                <h1 class="display-5 fw-bold mb-1 font-monospace">Rp {{ number_format($safeSpend['daily_safe_limit'], 0, ',', '.') }}<span class="fs-4 fw-normal opacity-75">/hari</span></h1>
                <p class="lead mb-0 opacity-90 fs-6">
                    Batas aman pengeluaran Anda hari ini agar tujuan tabungan dan anggaran bulanan tetap terlindungi.
                </p>
            </div>
            <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                <div class="p-3 rounded-4 text-start" style="background: rgba(255,255,255,0.18); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3) !important;">
                    <div class="small opacity-75">Status Finansial:</div>
                    <div class="fw-bold fs-6">{{ $safeSpend['health_message'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transparent Formula Breakdown Cards -->
    <div class="row g-3 mb-4">
        
        <div class="col-12 col-md-6 col-xl-3">
            <div class="savra-card p-3 h-100">
                <span class="text-muted small">1. Total Saldo Tersedia</span>
                <h4 class="fw-bold mb-0 text-white font-monospace mt-1">Rp {{ number_format($safeSpend['total_balance'], 0, ',', '.') }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Akumulasi kas & saldo awal</small>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="savra-card p-3 h-100">
                <span class="text-muted small">2. Dana Tabungan Disisihkan</span>
                <h4 class="fw-bold mb-0 font-monospace mt-1" style="color: var(--savra-soft-coral);">-Rp {{ number_format($safeSpend['allocated_savings'], 0, ',', '.') }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Terkunci di target tabungan aktif</small>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="savra-card p-3 h-100">
                <span class="text-muted small">3. Likuiditas Bebas Aman</span>
                <h4 class="fw-bold mb-0 text-teal font-monospace mt-1">Rp {{ number_format($safeSpend['usable_liquidity'], 0, ',', '.') }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Kas siap pakai tanpa mengganggu tabungan</small>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="savra-card p-3 h-100">
                <span class="text-muted small">4. Sisa Hari Perhitungan</span>
                <h4 class="fw-bold mb-0 text-white font-monospace mt-1">{{ $safeSpend['days_remaining'] }} Hari</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Hingga akhir periode bulan berjalan</small>
            </div>
        </div>

    </div>

    <!-- Math Explanation & Interactive Simulator -->
    <div class="row g-4">
        
        <!-- Explanation Table -->
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle text-teal me-2"></i>Transparansi Perhitungan Matematis</h6>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0" style="font-size: 0.9rem;">
                        <tr class="border-bottom border-white border-opacity-10">
                            <td class="text-white-50">Total Saldo Kas Aktual</td>
                            <td class="text-end font-monospace fw-bold text-white">Rp {{ number_format($safeSpend['total_balance'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-bottom border-white border-opacity-10">
                            <td class="text-white-50">Dikurangi Alokasi Target Tabungan Aktif</td>
                            <td class="text-end font-monospace fw-bold text-danger">- Rp {{ number_format($safeSpend['allocated_savings'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-bottom border-white border-opacity-10" style="background: rgba(32,184,168,0.12);">
                            <td class="fw-semibold text-white">Likuiditas Kas Siap Pakai</td>
                            <td class="text-end font-monospace fw-bold text-teal">= Rp {{ number_format($safeSpend['usable_liquidity'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-bottom border-white border-opacity-10">
                            <td class="text-white-50">Dibagi Sisa Hari dalam Periode</td>
                            <td class="text-end font-monospace fw-bold text-white">÷ {{ $safeSpend['days_remaining'] }} Hari</td>
                        </tr>
                        <tr style="background: rgba(32,184,168,0.18);">
                            <td class="fw-bold text-teal">Daily Safe-to-Spend Terhitung</td>
                            <td class="text-end font-monospace fw-bold fs-5 text-teal">= Rp {{ number_format($safeSpend['daily_safe_limit'], 0, ',', '.') }} / hari</td>
                        </tr>
                    </table>
                </div>
                <div class="mt-3 p-3 rounded-4 border border-white border-opacity-10 text-muted small" style="background: rgba(255,255,255,0.04);">
                    <i class="bi bi-shield-lock me-1 text-teal"></i> <strong class="text-white">Prinsip Keamanan:</strong> Algoritma SAVRA tidak pernah menganggap estimasi pendapatan masa depan sebagai uang tunai yang sudah ada. Semua angka berbasis uang riil di kas Anda.
                </div>
            </div>
        </div>

        <!-- Custom Days Adjustment -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h6 class="fw-bold mb-2"><i class="bi bi-sliders text-teal me-2"></i>Uji Skenario Hari Aman</h6>
                    <p class="text-muted small mb-3">Sesuaikan jumlah hari jika Anda memiliki siklus gajian berbeda (misal: 15 hari atau 45 hari).</p>

                    <form action="{{ route('user.safe_spend.index') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jumlah Hari Skenario</label>
                            <div class="input-group">
                                <input type="number" name="days" class="form-control" value="{{ $safeSpend['days_remaining'] }}" min="1" max="90" required>
                                <button type="submit" class="btn btn-savra-navy">Hitung Ulang</button>
                            </div>
                        </div>
                    </form>

                    <div class="mt-4 pt-3 border-top border-white border-opacity-10">
                        <span class="small fw-bold d-block mb-2 text-white">Target Tabungan yang Terlindungi:</span>
                        @forelse($savingsGoals as $g)
                            <div class="d-flex justify-content-between small text-muted py-1 border-bottom border-white border-opacity-10">
                                <span><i class="bi bi-lock-fill text-warning me-1"></i> {{ $g->name }}</span>
                                <span class="font-monospace fw-semibold text-white">Rp {{ number_format($g->current_amount, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <small class="text-muted">Tidak ada target tabungan aktif.</small>
                        @endforelse
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('user.profile.index') }}" class="btn btn-savra-outline btn-sm w-100">
                        <i class="bi bi-gear me-1"></i> Ubah Default Hari Aman di Profil
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
