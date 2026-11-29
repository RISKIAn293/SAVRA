@extends('layouts.app')

@section('title', 'Financial Forecast — SAVRA')
@section('page_title', 'Financial Forecast')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Proyeksi Saldo Masa Depan</h5>
            <p class="text-muted small mb-0">Estimasi matematis arus kas dan saldo kas Anda untuk 1 hingga 6 bulan ke depan.</p>
        </div>
        <form action="{{ route('user.forecast.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <label class="small text-muted fw-semibold">Rentang Proyeksi:</label>
            <select name="months" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="2" {{ $months == 2 ? 'selected' : '' }}>2 Bulan ke Depan</option>
                <option value="3" {{ $months == 3 ? 'selected' : '' }}>3 Bulan ke Depan</option>
                <option value="6" {{ $months == 6 ? 'selected' : '' }}>6 Bulan ke Depan</option>
            </select>
        </form>
    </div>

    <!-- 4 Historical Baseline Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Saldo Saat Ini (Basis Awal)</span>
                <h4 class="fw-bold mb-0 text-white font-monospace mt-1">Rp {{ number_format($forecast['current_balance'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Rata-rata Pemasukan / Bulan</span>
                <h4 class="fw-bold mb-0 text-teal font-monospace mt-1">Rp {{ number_format($forecast['avg_monthly_income'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Rata-rata Pengeluaran / Bulan</span>
                <h4 class="fw-bold mb-0 font-monospace mt-1" style="color: var(--savra-soft-coral);">Rp {{ number_format($forecast['avg_monthly_expense'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Estimasi Net Bulanan</span>
                <h4 class="fw-bold mb-0 font-monospace mt-1 {{ $forecast['estimated_monthly_net'] >= 0 ? 'text-teal' : 'text-danger' }}">
                    {{ $forecast['estimated_monthly_net'] >= 0 ? '+' : '' }}Rp {{ number_format($forecast['estimated_monthly_net'], 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>

    <!-- Chart & Projections -->
    <div class="row g-4 mb-4">
        
        <!-- Trajectory Chart -->
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up text-teal me-2"></i>Trajektori Proyeksi Saldo</h6>
                <div style="height: 280px;">
                    <canvas id="forecastChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Table of Projected Months -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h6 class="fw-bold mb-3"><i class="bi bi-table text-teal me-2"></i>Tabel Estimasi Bulanan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm savra-table align-middle">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Arus Bersih</th>
                                    <th class="text-end">Proyeksi Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($forecast['projections'] as $proj)
                                    <tr>
                                        <td class="fw-semibold text-white">{{ $proj['period'] }}</td>
                                        <td class="font-monospace small {{ $proj['estimated_net'] >= 0 ? 'text-teal' : 'text-danger' }}">
                                            {{ $proj['estimated_net'] >= 0 ? '+' : '' }}Rp {{ number_format($proj['estimated_net'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end font-monospace fw-bold text-white">
                                            Rp {{ number_format($proj['projected_balance'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Disclaimer Box -->
                <div class="p-3 rounded-4 text-muted small mt-3" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.12); color: rgba(255,255,255,0.75);">
                    <i class="bi bi-exclamation-circle text-warning me-1"></i>
                    <strong class="text-white">Catatan:</strong> <span class="text-light-subtle">{{ $forecast['disclaimer'] }}</span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('forecastChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($forecast['chart']['labels']) !!},
            datasets: [{
                label: 'Proyeksi Saldo Kas',
                data: {!! json_encode($forecast['chart']['balances']) !!},
                borderColor: '#20B8A8',
                backgroundColor: 'rgba(32, 184, 168, 0.12)',
                fill: true,
                tension: 0.35,
                borderWidth: 3,
                pointBackgroundColor: '#20B8A8',
                pointBorderColor: '#050811',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'top',
                    labels: { color: '#94a3b8' }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return 'Proyeksi: Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw);
                        }
                    }
                }
            },
            scales: {
                y: {
                    ticks: {
                        color: '#94a3b8',
                        callback: function(v) {
                            return 'Rp ' + (v >= 1000000 ? (v / 1000000) + 'jt' : v);
                        }
                    },
                    grid: { color: 'rgba(255, 255, 255, 0.08)' }
                },
                x: { 
                    ticks: { color: '#94a3b8' },
                    grid: { display: false } 
                }
            }
        }
    });
</script>
@endpush
