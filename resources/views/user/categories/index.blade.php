@extends('layouts.app')

@section('title', 'Manajemen Kategori — SAVRA')
@section('page_title', 'Kategori Keuangan')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Daftar Kategori Transaksi</h5>
            <p class="text-muted small mb-0">Kategori sistem default disediakan aplikasi, dan Anda dapat menambah kategori khusus pribadi.</p>
        </div>
        <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori Pribadi
        </button>
    </div>

    <div class="row g-4">
        
        <!-- Personal Categories -->
        <div class="col-12 col-lg-6">
            <div class="savra-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-white"><i class="bi bi-person-badge text-teal me-2"></i>Kategori Khusus Pribadi Anda</h6>
                    <span class="badge bg-teal-subtle text-teal rounded-pill">{{ $personalCategories->count() }} Kategori</span>
                </div>

                @if($personalCategories->count() > 0)
                    <div class="list-group list-group-flush bg-transparent">
                        @foreach($personalCategories as $pCat)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-white border-opacity-10 bg-transparent">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: {{ $pCat->color ? $pCat->color . '22' : 'rgba(32,184,168,0.15)' }}; color: {{ $pCat->color ?: '#20B8A8' }};">
                                        <i class="bi {{ $pCat->icon ?: 'bi-tag' }}"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-white">{{ $pCat->name }}</span>
                                        <span class="badge-pill-savra ms-2 {{ $pCat->type === 'income' ? 'badge-income' : 'badge-expense' }}" style="font-size: 0.7rem;">
                                            {{ ucfirst($pCat->type) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $pCat->id }}" title="Edit Kategori">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('user.categories.destroy', $pCat) }}" method="POST" onsubmit="return confirm('Hapus kategori pribadi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Kategori">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-tag fs-2 mb-2 d-block"></i>
                        <p class="small mb-0">Belum ada kategori pribadi. Anda dapat membuat kategori seperti "Koleksi", "Kucing", dll.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- System Default Categories -->
        <div class="col-12 col-lg-6">
            <div class="savra-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-white"><i class="bi bi-shield-check text-muted me-2"></i>Kategori Sistem Default</h6>
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.08); color: #CBD5E1; border: 1px solid rgba(255,255,255,0.14);">{{ $systemCategories->count() }} Kategori</span>
                </div>

                <div class="list-group list-group-flush overflow-auto" style="max-height: 480px;">
                    @foreach($systemCategories as $sCat)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-white border-opacity-10 bg-transparent">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: {{ $sCat->color ? $sCat->color . '22' : 'rgba(32,184,168,0.15)' }}; color: {{ $sCat->color ?: '#20B8A8' }};">
                                    <i class="bi {{ $sCat->icon ?: 'bi-tag' }}"></i>
                                </div>
                                <span class="fw-semibold text-white">{{ $sCat->name }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge-pill-savra {{ $sCat->type === 'income' ? 'badge-income' : 'badge-expense' }}" style="font-size: 0.7rem;">
                                    {{ ucfirst($sCat->type) }}
                                </span>
                                <span class="badge rounded-pill" style="font-size: 0.65rem; background: rgba(255,255,255,0.08); color: #CBD5E1; border: 1px solid rgba(255,255,255,0.14);">Default</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Edit Personal Category Modals (Cleanly placed outside cards to prevent stacking/overflow trapping) -->
@foreach($personalCategories as $pCat)
    <div class="modal fade text-start" id="editCatModal{{ $pCat->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square text-teal me-2"></i>Edit Kategori Pribadi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.categories.update', $pCat) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nama Kategori</label>
                            <input type="text" name="name" class="form-control" value="{{ $pCat->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Jenis Kategori</label>
                            <select name="type" class="form-select" required>
                                <option value="expense" {{ $pCat->type === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                                <option value="income" {{ $pCat->type === 'income' ? 'selected' : '' }}>Pemasukan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Icon Bootstrap (misal: bi-trophy, bi-star, bi-book)</label>
                            <input type="text" name="icon" class="form-control" value="{{ $pCat->icon }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Warna Label</label>
                            <input type="color" name="color" class="form-control form-control-color w-100" value="{{ $pCat->color ?: '#20B8A8' }}">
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

<!-- Modal Add Category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-plus-circle text-teal me-2"></i>Tambah Kategori Pribadi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Skincare atau Gadget" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Jenis Kategori</label>
                        <select name="type" class="form-select" required>
                            <option value="expense">Pengeluaran</option>
                            <option value="income">Pemasukan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Icon Bootstrap (contoh: bi-gift, bi-star, bi-book)</label>
                        <input type="text" name="icon" class="form-control" value="bi-tag">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Warna Label</label>
                        <input type="color" name="color" class="form-control form-control-color w-100" value="#20B8A8">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
