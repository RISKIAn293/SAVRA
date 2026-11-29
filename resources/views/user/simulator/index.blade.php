@extends('layouts.app')

@section('title', 'What-If Purchase Simulator — SAVRA')
@section('page_title', 'What-If Purchase Simulator')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Simulasi Keputusan Belanja (What-If Simulator)</h5>
        <p class="text-muted small mb-0">Uji dampak rencana pembelian terhadap saldo, anggaran bulanan, dan batas aman harian Anda sebelum mengeluarkan uang nyata.</p>
    </div>

    <div class="row g-4">
        
        <!-- Input Form -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-cart-check text-teal me-2"></i>Rencana Pembelian Barang</h6>
                
                <form action="{{ route('user.simulator.index') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Barang / Keinginan</label>
                        <input type="text" name="item_name" class="form-control" value="{{ request('item_name') }}" placeholder="Contoh: Sepatu Lari atau Headphone" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Estimasi Harga (Rp)</label>
                        <input type="number" step="any" min="1" name="price" class="form-control" value="{{ request('price') }}" placeholder="Contoh: 850000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Pengeluaran Terkait</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Rencana Tanggal Pembelian</label>
                        <input type="date" name="purchase_date" class="form-control" value="{{ request('purchase_date', now()->toDateString()) }}">
                    </div>

                    <button type="submit" class="btn btn-savra-teal w-100 py-2">
                        <i class="bi bi-play-circle me-1"></i> Jalankan Simulasi
                    </button>
                </form>
            </div>
        </div>

        <!-- Simulation Output / Verdict -->
        <div class="col-12 col-lg-7">
            @if($simulationResult)
                <div class="savra-card p-4 h-100 border-start border-4 border-{{ $simulationResult['verdict_badge'] }}">
                    
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-{{ $simulationResult['verdict_badge'] }} rounded-pill px-3 py-1 mb-2 font-monospace" style="font-size: 0.8rem;">
                                {{ $simulationResult['verdict_title'] }}
                            </span>
                            <h4 class="fw-bold mb-0 text-white">Simulasi: {{ $simulationResult['item_name'] }}</h4>
                            <span class="text-muted small">Kategori: {{ $simulationResult['category_name'] }} | Biaya: <strong class="text-white">Rp {{ number_format($simulationResult['price'], 0, ',', '.') }}</strong></span>
                        </div>
                    </div>

                    <div class="alert alert-{{ $simulationResult['verdict_badge'] }} alert-savra mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> {{ $simulationResult['verdict_note'] }}
                    </div>

                    <h6 class="fw-bold mb-3 text-white">Perbandingan Dampak Finansial:</h6>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="border-bottom border-white border-opacity-10 text-muted small">
                                <tr>
                                    <th>Indikator Keuangan</th>
                                    <th>Kondisi Saat Ini</th>
                                    <th>Setelah Pembelian</th>
                                    <th>Selisih</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-bottom border-white border-opacity-10">
                                    <td class="fw-semibold text-white">Total Saldo Kas</td>
                                    <td class="font-monospace text-white-50">Rp {{ number_format($simulationResult['current_balance'], 0, ',', '.') }}</td>
                                    <td class="font-monospace fw-bold {{ $simulationResult['simulated_balance'] < 0 ? 'text-danger' : 'text-white' }}">Rp {{ number_format($simulationResult['simulated_balance'], 0, ',', '.') }}</td>
                                    <td class="font-monospace text-danger">-Rp {{ number_format($simulationResult['price'], 0, ',', '.') }}</td>
                                </tr>
                                <tr class="border-bottom border-white border-opacity-10">
                                    <td class="fw-semibold text-white">Daily Safe-to-Spend</td>
                                    <td class="font-monospace text-white-50">Rp {{ number_format($simulationResult['current_daily_safe'], 0, ',', '.') }}/hari</td>
                                    <td class="font-monospace fw-bold text-teal">Rp {{ number_format($simulationResult['simulated_daily_safe'], 0, ',', '.') }}/hari</td>
                                    <td class="font-monospace text-danger">-Rp {{ number_format($simulationResult['current_daily_safe'] - $simulationResult['simulated_daily_safe'], 0, ',', '.') }}</td>
                                </tr>
                                @if($simulationResult['cat_budget_remaining'] !== null)
                                    <tr class="border-bottom border-white border-opacity-10">
                                        <td class="fw-semibold text-white">Sisa Anggaran Kategori</td>
                                        <td class="font-monospace text-white-50">Rp {{ number_format($simulationResult['cat_budget_remaining'], 0, ',', '.') }}</td>
                                        <td class="font-monospace fw-bold {{ $simulationResult['simulated_cat_remaining'] < 0 ? 'text-danger' : 'text-white' }}">Rp {{ number_format($simulationResult['simulated_cat_remaining'], 0, ',', '.') }}</td>
                                        <td class="font-monospace text-danger">-Rp {{ number_format($simulationResult['price'], 0, ',', '.') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 rounded-4 border border-white border-opacity-10 small text-muted" style="background: rgba(255, 255, 255, 0.04);">
                        <i class="bi bi-shield-check text-success me-1"></i> <strong class="text-white">Aman & Terisolasi:</strong> Simulasi ini murni kalkulasi matematis di memori. Saldo nyata Anda tidak berubah dan tidak ada transaksi yang disimpan ke database.
                    </div>

                </div>
            @else
                <div class="savra-card p-5 h-100 d-flex flex-column align-items-center justify-content-center text-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: rgba(32,184,168,0.12); color: var(--savra-teal);">
                        <i class="bi bi-calculator fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Siap untuk Menguji Pembelian?</h5>
                    <p class="text-muted small mb-0" style="max-width: 420px;">
                        Masukkan nama barang dan nominal harga di formulir sebelah kiri untuk melihat dampak instan pada arus kas dan batas aman belanja harian Anda.
                    </p>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
