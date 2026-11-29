@extends('layouts.app')

@section('title', 'Anggaran Bulanan — SAVRA')
@section('page_title', 'Anggaran Bulanan')

@section('content')
<div class="container-fluid px-0">
    
    <!-- Top Summary & Period Filter -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Kontrol Anggaran Bulanan</h5>
            <p class="text-muted small mb-0">Tetapkan batas pengeluaran per kategori untuk menjaga kesehatan finansial.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Period Selector Form -->
            <form action="{{ route('user.budgets.index') }}" method="GET" class="d-flex align-items-center gap-2">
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
            <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#setBudgetModal">
                <i class="bi bi-plus-lg me-1"></i> Atur Anggaran
            </button>
        </div>
    </div>

    <!-- 3 Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="savra-card p-3">
                <span class="text-muted small">Total Anggaran Dialokasikan</span>
                <h4 class="fw-bold mb-0 text-white font-monospace mt-1">Rp {{ number_format($budgetData['total_budget'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="savra-card p-3">
                <span class="text-muted small">Total Pengeluaran Terpakai</span>
                <h4 class="fw-bold mb-0 font-monospace mt-1" style="color: var(--savra-soft-coral);">Rp {{ number_format($budgetData['total_spent'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="savra-card p-3 border-start border-4 border-teal" style="border-left-color: var(--savra-teal) !important;">
                <span class="text-muted small">Sisa Anggaran Tersedia</span>
                <h4 class="fw-bold mb-0 text-teal font-monospace mt-1">Rp {{ number_format($budgetData['remaining_budget'], 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <!-- Budget List -->
    <div class="savra-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0 text-white">Rincian Anggaran Kategori ({{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }})</h6>
            <div class="d-flex gap-2">
                <span class="badge bg-success small">< 80% Terkendali</span>
                <span class="badge bg-warning text-dark small">80-99% Waspada</span>
                <span class="badge bg-danger small">≥ 100% Terlampaui</span>
            </div>
        </div>

        @if(count($budgetData['items']) > 0)
            <div class="row g-3">
                @foreach($budgetData['items'] as $item)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="p-3 rounded-4 h-100 d-flex flex-column justify-content-between" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,0.12) !important; box-shadow: 0 4px 18px rgba(0,0,0,0.3);">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: {{ $item['category']->color ? $item['category']->color . '22' : 'rgba(32,184,168,0.15)' }}; color: {{ $item['category']->color ?: '#20B8A8' }};">
                                            <i class="bi {{ $item['category']->icon ?? 'bi-tag' }}"></i>
                                        </div>
                                        <span class="fw-semibold text-white">{{ $item['category']->name }}</span>
                                    </div>
                                    <span class="badge {{ $item['badge_class'] }} rounded-pill" style="font-size: 0.72rem;">
                                        {{ $item['status_label'] }}
                                    </span>
                                </div>

                                <div class="my-2">
                                    <div class="d-flex justify-content-between small text-muted font-monospace mb-1">
                                        <span>Terpakai: Rp {{ number_format($item['spent'], 0, ',', '.') }}</span>
                                        <span>Limit: Rp {{ number_format($item['budgeted'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="progress progress-savra">
                                        <div class="progress-bar {{ $item['badge_class'] }}" style="width: {{ min(100, $item['percentage']) }}%; box-shadow: 0 0 8px rgba(32,184,168,0.4);"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-white border-opacity-10 mt-2">
                                <small class="text-muted">
                                    Sisa: <strong class="font-monospace {{ $item['remaining'] < 0 ? 'text-danger' : 'text-teal' }}">Rp {{ number_format($item['remaining'], 0, ',', '.') }}</strong>
                                </small>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editBudgetModal{{ $item['model']->id }}" title="Edit Anggaran">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('user.budgets.destroy', $item['model']) }}" method="POST" onsubmit="return confirm('Hapus anggaran kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Anggaran">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-pie-chart fs-2 mb-2 d-block"></i>
                <p class="mb-0">Belum ada anggaran untuk bulan ini. Klik tombol "Atur Anggaran" di atas untuk menetapkan batas!</p>
            </div>
        @endif

    </div>

</div>

<!-- Edit Budget Modals (Cleanly placed outside cards to prevent stacking/overflow trapping) -->
@foreach($budgetData['items'] as $item)
    <div class="modal fade text-start" id="editBudgetModal{{ $item['model']->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square text-teal me-2"></i>Edit Anggaran: {{ $item['category']->name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.budgets.update', $item['model']) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Kategori</label>
                            <input type="text" class="form-control" value="{{ $item['category']->name }}" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nominal Limit Anggaran (Rp)</label>
                            <input type="number" step="any" min="1000" name="amount" class="form-control" value="{{ $item['budgeted'] }}" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-savra-teal">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal Set Budget -->
<div class="modal fade" id="setBudgetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-sliders text-teal me-2"></i>Atur Anggaran Kategori</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.budgets.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Pilih Kategori Pengeluaran</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nominal Anggaran Bulanan (Rp)</label>
                        <input type="number" step="any" min="1000" name="amount" class="form-control" required placeholder="Contoh: 1500000">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-white">Bulan</label>
                            <select name="period_month" class="form-select" required>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-white">Tahun</label>
                            <select name="period_year" class="form-select" required>
                                @for($y = date('Y') - 1; $y <= date('Y') + 2; $y++)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Simpan Anggaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
