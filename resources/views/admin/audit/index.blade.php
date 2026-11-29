@extends('layouts.app')

@section('title', 'Audit Log Operasional — Admin SAVRA')
@section('page_title', 'Audit Log Operasional')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Jejak Aktivitas Operasional (Audit Log)</h5>
        <p class="text-muted small mb-0">Catatan setiap tindakan penting pengguna dan administrator untuk integritas data dan keamanan.</p>
    </div>

    <div class="savra-card p-4">
        
        <!-- Filter Bar -->
        <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-2 mb-4 p-3 bg-glass rounded-3 border">
            <div class="col-12 col-md-5">
                <input type="text" name="action" class="form-control form-control-sm" placeholder="Cari nama aksi (misal: CREATE_TRANSACTION)..." value="{{ request('action') }}">
            </div>
            <div class="col-6 col-md-4">
                <select name="module" class="form-select form-select-sm">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-savra-navy btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['action', 'module']))
                    <a href="{{ route('admin.audit.index') }}" class="btn btn-light btn-sm border" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Waktu Kejadian</th>
                        <th>Akun Pelaku</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Deskripsi Aktivitas</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-muted small">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if($log->user)
                                    <div class="fw-semibold">{{ $log->user->name }}</div>
                                    <small class="text-muted">{{ $log->user->email }} ({{ $log->user->role }})</small>
                                @else
                                    <span class="text-muted fst-italic">Sistem / Pengunjung</span>
                                @endif
                            </td>
                            <td><span class="badge rounded-pill badge-glass">{{ $log->module }}</span></td>
                            <td class="font-monospace fw-bold" style="font-size: 0.8rem;">{{ $log->action }}</td>
                            <td class="small">{{ $log->description }}</td>
                            <td class="font-monospace text-muted small">{{ $log->ip_address ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ada log yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>

    </div>

</div>
@endsection
