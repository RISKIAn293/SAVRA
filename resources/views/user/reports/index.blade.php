@extends('layouts.app')

@section('title', 'Laporan Keuangan — SAVRA')
@section('page_title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 d-print-none">
        <div>
            <h5 class="fw-bold mb-1">Laporan Arus Kas & Finansial</h5>
            <p class="text-muted small mb-0">Rangkuman transaksi, pendapatan bersih, dan kategori pengeluaran terperinci.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('user.reports.index') }}" method="GET" class="d-flex align-items-center gap-2">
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
            <a href="{{ route('user.reports.export_csv', ['month' => $month, 'year' => $year]) }}" class="btn btn-savra-outline btn-sm">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
            </a>
            <button onclick="window.print()" class="btn btn-savra-navy btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Printable Report Sheet -->
    <div class="savra-card p-4 p-md-5 shadow-sm">
        
        <!-- Report Header -->
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <h4 class="fw-bold mb-1">SAVRA Financial Statement</h4>
                <p class="text-muted small mb-0">Laporan Keuangan Pribadi: <strong>{{ $user->name }}</strong> ({{ $user->email }})</p>
                <p class="text-muted small mb-0">Periode: <strong>{{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}</strong></p>
            </div>
            <div class="text-end">
                <div class="savra-logo-icon ms-auto mb-1">
                    <i class="bi bi-wallet2"></i>
                </div>
                <small class="text-muted d-block">Dicetak pada: {{ now()->translatedFormat('d M Y H:i') }}</small>
            </div>
        </div>

        <!-- 3 Summary Metrics -->
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="p-3 rounded-4 text-center" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                    <span class="text-white-50 small d-block">Total Pemasukan</span>
                    <h5 class="fw-bold text-teal font-monospace mb-0 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 rounded-4 text-center" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                    <span class="text-white-50 small d-block">Total Pengeluaran</span>
                    <h5 class="fw-bold font-monospace mb-0 mt-1" style="color: var(--savra-soft-coral);">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 rounded-4 text-center" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                    <span class="text-white-50 small d-block">Arus Kas Bersih (Surplus/Defisit)</span>
                    <h5 class="fw-bold font-monospace mb-0 mt-1 {{ $netCashflow >= 0 ? 'text-teal' : 'text-danger' }}">
                        {{ $netCashflow >= 0 ? '+' : '' }}Rp {{ number_format($netCashflow, 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        </div>

        <!-- Transactions Ledger Table -->
        <h6 class="fw-bold mb-3 text-white">Rincian Buku Transaksi ({{ $transactions->count() }} Transaksi)</h6>
        
        <div class="table-responsive">
            <table class="table table-sm savra-table align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Pemasukan</th>
                        <th class="text-end">Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td class="small text-white">{{ $t->transaction_date->format('d/m/Y') }}</td>
                            <td class="text-white">{{ $t->category->name ?? 'Umum' }}</td>
                            <td class="text-white">{{ $t->description ?: '-' }}</td>
                            <td class="text-end font-monospace text-teal">
                                {{ $t->type === 'income' ? 'Rp ' . number_format($t->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-end font-monospace text-danger">
                                {{ $t->type === 'expense' ? 'Rp ' . number_format($t->amount, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-white-50">
                                Tidak ada transaksi yang tercatat pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="fw-bold border-top border-2 border-white border-opacity-25 text-white">
                        <td colspan="3" class="text-end text-white">TOTAL PERIODE:</td>
                        <td class="text-end font-monospace text-teal">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                        <td class="text-end font-monospace text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

</div>
@endsection
