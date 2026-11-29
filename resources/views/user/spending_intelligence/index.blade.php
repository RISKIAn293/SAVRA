@extends('layouts.app')

@section('title', 'Spending Intelligence — SAVRA')
@section('page_title', 'Spending Intelligence')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Analisis Pengeluaran Cerdas</h5>
            <p class="text-muted small mb-0">Wawasan otomatis mengenai kebiasaan berbelanja, anomali pengeluaran, dan perbandingan tren.</p>
        </div>
        <form action="{{ route('user.spending_intelligence.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                @for($y = date('Y') - 1; $y <= date('Y') + 2; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <!-- MoM Comparison Card -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="savra-card p-4 h-100">
                <span class="text-muted small">Perbandingan Pengeluaran Bulan Ini vs Bulan Lalu</span>
                <div class="d-flex align-items-baseline gap-2 mt-2">
                    <h3 class="fw-bold mb-0 font-monospace text-white">Rp {{ number_format($mom['this_month_expense'], 0, ',', '.') }}</h3>
                    <span class="trend-pill {{ $mom['is_increase'] ? 'trend-down' : 'trend-up' }}">
                        <i class="bi {{ $mom['is_increase'] ? 'bi-arrow-up-right' : 'bi-arrow-down-left' }}"></i>
                        {{ abs($mom['percentage_change']) }}%
                    </span>
                </div>
                <small class="text-muted mt-2 d-block">
                    @if($mom['is_increase'])
                        Pengeluaran Anda naik sebesar Rp {{ number_format(abs($mom['difference']), 0, ',', '.') }} dibandingkan bulan lalu (Rp {{ number_format($mom['last_month_expense'], 0, ',', '.') }}).
                    @else
                        Pengeluaran Anda turun sebesar Rp {{ number_format(abs($mom['difference']), 0, ',', '.') }} dari bulan lalu. Pertahankan efisiensi ini!
                    @endif
                </small>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="savra-card p-4 h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small">Deteksi Anomali Pengeluaran (Spikes)</span>
                    <span class="badge bg-warning text-dark rounded-pill">{{ count($unusualExpenses) }} Terdeteksi</span>
                </div>
                @if(count($unusualExpenses) > 0)
                    <div class="overflow-auto mt-2" style="max-height: 120px;">
                        @foreach($unusualExpenses as $alert)
                            <div class="d-flex justify-content-between small text-muted py-1 border-bottom border-white border-opacity-10">
                                <span><i class="bi bi-exclamation-triangle text-warning me-1"></i> {{ $alert['description'] }} ({{ $alert['category'] }})</span>
                                <span class="font-monospace fw-bold text-danger">Rp {{ number_format($alert['amount'], 0, ',', '.') }} <small class="text-muted">({{ $alert['ratio'] }}x rata-rata)</small></span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mt-2 mb-0">Tidak ada pengeluaran yang melebihi 2x batas rata-rata. Pola belanja Anda stabil dan teratur!</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Category Breakdown & Visuals -->
    <div class="row g-4">
        
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-teal me-2"></i>Kategori Pengeluaran Terbesar</h6>

                @if(count($topCategories['categories']) > 0)
                    @foreach($topCategories['categories'] as $c)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <span><i class="bi {{ $c['icon'] }} me-1" style="color: {{ $c['color'] }};"></i> {{ $c['name'] }} ({{ $c['count'] }}x transaksi)</span>
                                <span class="font-monospace text-white">Rp {{ number_format($c['amount'], 0, ',', '.') }} ({{ $c['percentage'] }}%)</span>
                            </div>
                            <div class="progress progress-savra">
                                <div class="progress-bar" style="width: {{ $c['percentage'] }}%; background-color: {{ $c['color'] }};"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-pie-chart fs-2 mb-2 d-block"></i>
                        Belum ada data pengeluaran untuk periode ini.
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb text-warning me-2"></i>Rekomendasi Cerdas Finansial</h6>
                <div class="list-group list-group-flush bg-transparent" style="font-size: 0.875rem;">
                    <div class="list-group-item px-0 py-2 border-white border-opacity-10 bg-transparent">
                        <strong class="d-block text-white">1. Aturan 50/30/20</strong>
                        <span class="text-white-50">Alokasikan 50% untuk kebutuhan pokok, 30% untuk gaya hidup, dan minimal 20% langsung ke tabungan/investasi.</span>
                    </div>
                    <div class="list-group-item px-0 py-2 border-white border-opacity-10 bg-transparent">
                        <strong class="d-block text-white">2. Pantau Daily Safe-to-Spend</strong>
                        <span class="text-white-50">Cek Safe-to-Spend sebelum melakukan pengeluaran diskresioner di akhir pekan.</span>
                    </div>
                    <div class="list-group-item px-0 py-2 border-white border-opacity-10 bg-transparent">
                        <strong class="d-block text-white">3. Gunakan What-If Simulator</strong>
                        <span class="text-white-50">Sebelum membeli barang di atas Rp 500.000, uji dampaknya pada simulator belanja SAVRA.</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
