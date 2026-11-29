@extends('layouts.app')

@section('title', 'Manajemen Pemasukan — SAVRA')
@section('page_title', 'Manajemen Pemasukan')

@section('content')
<div class="container-fluid px-0">
    
    <!-- Top Stats -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="savra-card p-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(32,184,168,0.15); color: #127a6f;">
                    <i class="bi bi-calendar-check fs-4"></i>
                </div>
                <div>
                    <span class="text-white-50 small">Pemasukan Bulan Ini ({{ now()->translatedFormat('F Y') }})</span>
                    <h4 class="fw-bold mb-0 text-teal font-monospace">Rp {{ number_format($totalIncomeMonth, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="savra-card p-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(32,184,168,0.15); color: #127a6f;">
                    <i class="bi bi-wallet2 fs-4"></i>
                </div>
                <div>
                    <span class="text-white-50 small">Total Pemasukan Keseluruhan</span>
                    <h4 class="fw-bold mb-0 text-white font-monospace">Rp {{ number_format($totalIncomeAll, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="savra-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-white mb-1">Daftar Pemasukan</h5>
                <p class="text-white-50 small mb-0">Kelola sumber gaji, bonus, freelance, investasi, dan pendapatan lainnya.</p>
            </div>
            <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pemasukan
            </button>
        </div>

        <!-- Filter Bar -->
        <form action="{{ route('user.transactions.income') }}" method="GET" class="row g-2 align-items-center savra-filter-form mb-4 p-3 rounded-4" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.4);">
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari deskripsi..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-4">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori Pemasukan</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="month" class="form-select form-select-sm">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-savra-navy btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'category_id', 'month']))
                    <a href="{{ route('user.transactions.income') }}" class="btn btn-light btn-sm border" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive rounded-4 overflow-hidden">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Sumber</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td class="text-white small fw-medium text-nowrap">{{ $t->transaction_date->format('d M Y') }}</td>
                            <td class="text-nowrap">
                                <span class="badge-pill-savra badge-income">
                                    <i class="bi {{ $t->category->icon ?? 'bi-tag' }}"></i>
                                    {{ $t->category->name ?? 'Pemasukan' }}
                                </span>
                            </td>
                            <td class="fw-medium text-white">{{ $t->description ?: 'Tanpa keterangan' }}</td>
                            <td class="text-nowrap">
                                <span class="badge rounded-pill px-2 py-1 text-nowrap" style="font-size: 0.7rem; {{ $t->source === 'ai' ? 'background: rgba(34,211,238,0.15); color: #22D3EE; border: 1px solid rgba(34,211,238,0.3);' : 'background: rgba(255,255,255,0.08); color: #CBD5E1; border: 1px solid rgba(255,255,255,0.14);' }}">
                                    {{ $t->source === 'ai' ? 'AI Smart' : 'Manual' }}
                                </span>
                            </td>
                            <td class="text-end font-monospace fw-bold text-teal text-nowrap">
                                +Rp {{ number_format($t->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editIncomeModal{{ $t->id }}" title="Edit Pemasukan">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('user.transactions.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus pemasukan ini?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-cash-coin fs-2 mb-2 d-block"></i>
                                Belum ada pemasukan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

<!-- Edit Income Modals (Cleanly placed outside table to prevent stacking/overflow trapping) -->
@foreach($transactions as $t)
    <div class="modal fade text-start" id="editIncomeModal{{ $t->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square text-teal me-2"></i>Edit Pemasukan #{{ $t->id }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.transactions.update', $t) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="type" value="income">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nominal Pemasukan (Rp)</label>
                            <input type="number" step="any" min="1" name="amount" class="form-control" value="{{ $t->amount }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Kategori Pemasukan</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $t->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Tanggal Transaksi</label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ $t->transaction_date->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Deskripsi / Sumber</label>
                            <input type="text" name="description" class="form-control" value="{{ $t->description }}">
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

<!-- Modal Add Income -->
<div class="modal fade" id="addIncomeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-arrow-down-left-circle text-teal me-2"></i>Tambah Pemasukan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.transactions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="income">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nominal Pemasukan (Rp)</label>
                        <input type="number" step="any" min="1" name="amount" class="form-control" required placeholder="Contoh: 5000000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Kategori Pemasukan</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Tanggal</label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Deskripsi / Sumber</label>
                        <input type="text" name="description" class="form-control" placeholder="Contoh: Gaji Bulanan atau Fee Project">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Simpan Pemasukan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
