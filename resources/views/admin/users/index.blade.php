@extends('layouts.app')

@section('title', 'Kelola Pengguna — Admin SAVRA')
@section('page_title', 'Kelola Akun Pengguna')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Daftar Akun Pengguna Platform</h5>
            <p class="text-muted small mb-0">Kelola status aktif, role kewenangan, dan pengawasan akun secara aman.</p>
        </div>
        <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus me-1"></i> Tambah Akun
        </button>
    </div>

    <div class="savra-card p-4">
        
        <!-- Filter Bar -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 mb-4 p-3 rounded-4 glass-filter-bar" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12) !important;">
            <div class="col-12 col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama atau email..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Pengguna</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="developer" {{ request('role') === 'developer' ? 'selected' : '' }}>Developer</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-savra-navy btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'role', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm text-white" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Users Table -->
        <div class="table-responsive rounded-4 overflow-hidden">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Saldo Awal</th>
                        <th>Terdaftar</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-pill" style="width: 36px; height: 36px; font-size: 0.85rem;">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-white">{{ $u->name }}</div>
                                        <small class="text-white-50">{{ $u->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($u->role === 'developer')
                                    <span class="badge bg-dark rounded-pill px-2 py-1"><i class="bi bi-code-slash me-1"></i>Developer</span>
                                @elseif($u->role === 'admin')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1"><i class="bi bi-shield-check me-1"></i>Admin</span>
                                @else
                                    <span class="badge rounded-pill badge-glass rounded-pill px-2 py-1"><i class="bi bi-person me-1"></i>User</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $u->status === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-2 py-1">
                                    {{ ucfirst($u->status) }}
                                </span>
                            </td>
                            <td class="font-monospace text-white small">
                                Rp {{ number_format($u->initial_balance, 0, ',', '.') }}
                            </td>
                            <td class="text-white-50 small">
                                {{ $u->created_at->format('d/m/Y') }}
                            </td>
                            <td class="text-center">
                                @if(!$u->isDeveloper())
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Toggle Status -->
                                        <form action="{{ route('admin.users.toggle_status', $u) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-3 {{ $u->status === 'active' ? 'text-danger' : 'text-success' }}" title="{{ $u->status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                <i class="bi {{ $u->status === 'active' ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                            </button>
                                        </form>

                                         <!-- Role Update Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#roleModal{{ $u->id }}" title="Ubah Role">
                                            <i class="bi bi-shield"></i>
                                        </button>
                                    </div>
                                @else
                                    <small class="text-muted fst-italic">Terkunci</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ada data pengguna yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>

    </div>

</div>

<!-- Role Update Modals (Cleanly placed outside table to prevent stacking/transform trapping) -->
@foreach($users as $u)
    @if(!$u->isDeveloper())
        <div class="modal fade text-start" id="roleModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-white"><i class="bi bi-shield text-teal me-2"></i>Ubah Role: {{ $u->name }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.users.update_role', $u) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-white">Pilih Role Akses</label>
                                <select name="role" class="form-select" required>
                                    <option value="user" {{ $u->role === 'user' ? 'selected' : '' }}>Pengguna Biasa (Finance Space)</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Administrator (Admin Center)</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-savra-teal">Simpan Role</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- Modal Add User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-person-plus text-teal me-2"></i>Tambah Akun Pengguna Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Rina Anggraini">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Alamat Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="rina@savra.id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-white">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="user" selected>Pengguna Biasa</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-white">Status Awal</label>
                            <select name="status" class="form-select" required>
                                <option value="active" selected>Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
