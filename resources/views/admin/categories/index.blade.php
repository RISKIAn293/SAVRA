@extends('layouts.app')

@section('title', 'Kategori Default — Admin SAVRA')
@section('page_title', 'Kelola Kategori Sistem Default')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Kategori Keuangan Default Sistem</h5>
            <p class="text-muted small mb-0">Kategori master yang dapat digunakan oleh seluruh pengguna aplikasi secara global.</p>
        </div>
        <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addDefaultCategoryModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori Default
        </button>
    </div>

    <div class="savra-card p-4">
        
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Icon & Warna</th>
                        <th>Penggunaan Transaksi</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: {{ $cat->color ? $cat->color . '22' : 'rgba(32,184,168,0.15)' }}; color: {{ $cat->color ?: '#20B8A8' }};">
                                        <i class="bi {{ $cat->icon ?: 'bi-tag' }}"></i>
                                    </div>
                                    <span class="fw-semibold text-white">{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-pill-savra {{ $cat->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                    {{ ucfirst($cat->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="small font-monospace text-white-50">{{ $cat->icon }}</span>
                                <span class="badge border ms-2" style="background-color: {{ $cat->color }}; color: #fff;">{{ $cat->color }}</span>
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="background: rgba(255,255,255,0.08); color: #8CE6C0; border: 1px solid rgba(255,255,255,0.14);">{{ $cat->transactions()->count() }} Transaksi</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editModal{{ $cat->id }}" title="Edit Kategori">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori default ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Kategori">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>

<!-- Edit Modals (Cleanly placed outside table to prevent DOM stacking / transform trapping) -->
@foreach($categories as $cat)
    <div class="modal fade text-start" id="editModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white">Edit Kategori Default</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.categories.update', $cat) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nama Kategori</label>
                            <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Jenis</label>
                            <select name="type" class="form-select" required>
                                <option value="expense" {{ $cat->type === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                                <option value="income" {{ $cat->type === 'income' ? 'selected' : '' }}>Pemasukan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Icon (Bootstrap Icon)</label>
                            <input type="text" name="icon" class="form-control" value="{{ $cat->icon }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Warna Label</label>
                            <input type="color" name="color" class="form-control form-control-color w-100" value="{{ $cat->color }}">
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

<!-- Modal Add Default Category -->
<div class="modal fade" id="addDefaultCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-plus-circle text-teal me-2"></i>Tambah Kategori Default</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Asuransi atau Investasi Emas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Jenis Kategori</label>
                        <select name="type" class="form-select" required>
                            <option value="expense">Pengeluaran</option>
                            <option value="income">Pemasukan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Icon Bootstrap</label>
                        <input type="text" name="icon" class="form-control" value="bi-tag">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Warna Label</label>
                        <input type="color" name="color" class="form-control form-control-color w-100" value="#20B8A8">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Buat Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
