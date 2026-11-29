@extends('layouts.app')

@section('title', 'Riwayat Transaksi — SAVRA')
@section('page_title', 'Riwayat Transaksi')

@section('content')
<div class="container-fluid px-0">
    
    <!-- Top Summary Pills -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="savra-card p-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-teal-subtle text-teal" style="width: 44px; height: 44px; background: rgba(32,184,168,0.15); color: #127a6f;">
                    <i class="bi bi-wallet2 fs-5"></i>
                </div>
                <div>
                    <span class="text-white-50 small">Total Saldo Kas</span>
                    <h5 class="fw-bold mb-0 font-monospace text-white">Rp {{ number_format($totalBalance, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="savra-card p-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(32,184,168,0.15); color: #127a6f;">
                    <i class="bi bi-arrow-down-left fs-5"></i>
                </div>
                <div>
                    <span class="text-white-50 small">Total Pemasukan Kumulatif</span>
                    <h5 class="fw-bold mb-0 text-teal font-monospace">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="savra-card p-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(242,120,134,0.15); color: #c94050;">
                    <i class="bi bi-arrow-up-right fs-5"></i>
                </div>
                <div>
                    <span class="text-white-50 small">Total Pengeluaran Kumulatif</span>
                    <h5 class="fw-bold mb-0 font-monospace" style="color: var(--savra-soft-coral);">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="savra-card p-4">
        
        <!-- Header & Action -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-white mb-1">Seluruh Riwayat Transaksi</h5>
                <p class="text-white-50 small mb-0">Kelola dan telusuri transaksi pemasukan dan pengeluaran Anda.</p>
            </div>
            <div class="d-flex gap-2 flex-shrink-0">
                <a href="{{ route('user.reports.export_csv') }}" class="btn btn-savra-outline btn-sm">
                    <i class="bi bi-download me-1"></i> Export CSV
                </a>
                <button type="button" class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#quickTransactionModal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
                </button>
            </div>
        </div>

        <!-- Filter Bar -->
        <form action="{{ route('user.transactions.index') }}" method="GET" class="row g-2 align-items-center savra-filter-form mb-4 p-3 rounded-4" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.4);">
            <div class="col-12 col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari deskripsi..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ ucfirst($cat->type) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}" title="Tanggal Mulai">
            </div>
            <div class="col-6 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-savra-navy btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'type', 'category_id', 'start_date', 'end_date']))
                    <a href="{{ route('user.transactions.index') }}" class="btn btn-light btn-sm border" title="Reset Filter">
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
                            <td class="text-white small fw-medium text-nowrap">
                                {{ $t->transaction_date->format('d M Y') }}
                            </td>
                            <td class="text-nowrap">
                                <span class="badge-pill-savra {{ $t->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                    <i class="bi {{ $t->category->icon ?? 'bi-tag' }}"></i>
                                    {{ $t->category->name ?? 'Kategori' }}
                                </span>
                            </td>
                            <td class="fw-medium text-white">
                                {{ $t->description ?: 'Tanpa keterangan' }}
                            </td>
                            <td class="text-nowrap">
                                @if($t->source === 'ai')
                                    <span class="badge rounded-pill px-2 py-1 text-nowrap" style="font-size: 0.7rem; background: rgba(34,211,238,0.15); color: #22D3EE; border: 1px solid rgba(34,211,238,0.3);">
                                        <i class="bi bi-robot me-1"></i> AI Smart
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-2 py-1 text-nowrap" style="font-size: 0.7rem; background: rgba(255,255,255,0.08); color: #CBD5E1; border: 1px solid rgba(255,255,255,0.14);">
                                        Manual
                                    </span>
                                @endif
                            </td>
                            <td class="text-end font-monospace fw-bold text-nowrap">
                                @if($t->type === 'income')
                                    <span class="text-teal">+Rp {{ number_format($t->amount, 0, ',', '.') }}</span>
                                @else
                                    <span style="color: var(--savra-soft-coral);">-Rp {{ number_format($t->amount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Edit Trigger -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editModal{{ $t->id }}" title="Edit Transaksi">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <!-- Delete Trigger -->
                                    <form action="{{ route('user.transactions.destroy', $t) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Transaksi">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-search fs-2 mb-2 d-block"></i>
                                Tidak ditemukan data transaksi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

<!-- Edit Transaction Modals (Cleanly placed outside table to prevent stacking/transform trapping) -->
@foreach($transactions as $t)
    <div class="modal fade text-start" id="editModal{{ $t->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square text-teal me-2"></i>Edit Transaksi #{{ $t->id }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.transactions.update', $t) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Jenis Transaksi</label>
                            <select name="type" class="form-select" required onchange="filterEditModalCategories(this.value, {{ $t->id }})">
                                <option value="expense" {{ $t->type === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                                <option value="income" {{ $t->type === 'income' ? 'selected' : '' }}>Pemasukan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nominal (Rp)</label>
                            <input type="number" step="any" min="1" name="amount" class="form-control" value="{{ $t->amount }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Kategori</label>
                            <select name="category_id" id="editCatSelect{{ $t->id }}" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" data-type="{{ $cat->type }}" {{ $t->category_id == $cat->id ? 'selected' : '' }} style="{{ $cat->type !== $t->type ? 'display:none;' : '' }}">
                                        {{ $cat->name }} ({{ ucfirst($cat->type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Tanggal Transaksi</label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ $t->transaction_date->format('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Deskripsi</label>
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

@push('scripts')
<script>
    function filterEditModalCategories(type, id) {
        const sel = document.getElementById('editCatSelect' + id);
        if (!sel) return;
        let visibleFound = false;
        sel.querySelectorAll('option').forEach(opt => {
            if (opt.getAttribute('data-type') === type) {
                opt.style.display = '';
                if (!visibleFound) {
                    opt.selected = true;
                    visibleFound = true;
                }
            } else {
                opt.style.display = 'none';
            }
        });
    }
</script>
@endpush
@endsection
