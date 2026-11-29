@extends('layouts.app')

@section('title', 'Pusat Bantuan — Admin SAVRA')
@section('page_title', 'Kelola Tiket Bantuan')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Tiket Pertanyaan & Bantuan Pengguna</h5>
        <p class="text-muted small mb-0">Tindak lanjuti pertanyaan, kendala teknis, dan masukan dari pengguna platform SAVRA.</p>
    </div>

    <div class="savra-card p-4">
        
        <!-- Filter Bar -->
        <form action="{{ route('admin.support.index') }}" method="GET" class="row g-2 mb-4 p-3 bg-glass rounded-3 border">
            <div class="col-6 col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Terbuka (Open)</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Diproses</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Selesai (Resolved)</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>
            <div class="col-6 col-md-4">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Semua Prioritas</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Rendah</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-1">
                <button type="submit" class="btn btn-savra-navy btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['status', 'priority']))
                    <a href="{{ route('admin.support.index') }}" class="btn btn-light btn-sm border" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Tickets Table -->
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Subjek & Pesan</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Waktu Diajukan</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $t)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $t->user->name ?? 'User Terhapus' }}</div>
                                <small class="text-muted">{{ $t->user->email ?? '-' }}</small>
                            </td>
                            <td>
                                <strong class="d-block text-dark">{{ $t->subject }}</strong>
                                <small class="text-muted">{{ Str::limit($t->message, 80) }}</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill badge-glass text-capitalize">{{ $t->priority }}</span>
                            </td>
                            <td>
                                @if($t->status === 'resolved')
                                    <span class="badge bg-success rounded-pill px-2 py-1">Resolved</span>
                                @elseif($t->status === 'in_progress')
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1">In Progress</span>
                                @else
                                    <span class="badge bg-info text-dark rounded-pill px-2 py-1">Open</span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $t->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-savra-teal" data-bs-toggle="modal" data-bs-target="#replyModal{{ $t->id }}">
                                    <i class="bi bi-reply-fill me-1"></i> Balas
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ada tiket yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tickets->links() }}
        </div>

    </div>

</div>

<!-- Reply Ticket Modals (Cleanly placed outside table to prevent stacking/transform trapping) -->
@foreach($tickets as $t)
    <div class="modal fade text-start" id="replyModal{{ $t->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-reply-fill text-teal me-2"></i>Tindak Lanjut Tiket #{{ $t->id }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.support.reply', $t) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        
                        <div class="p-3 rounded-4 mb-3" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="fw-semibold text-white">{{ $t->subject }}</div>
                            <small class="text-white-50 d-block mb-1">Dari: {{ $t->user->name ?? '-' }} ({{ $t->user->email ?? '-' }})</small>
                            <p class="small text-white-50 mb-0">{{ $t->message }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Jawaban Administrator</label>
                            <textarea name="admin_reply" class="form-control" rows="4" required placeholder="Tuliskan respon atau solusi yang jelas...">{{ $t->admin_reply }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Update Status Tiket</label>
                            <select name="status" class="form-select" required>
                                <option value="resolved" {{ $t->status === 'resolved' ? 'selected' : '' }}>Selesai (Resolved)</option>
                                <option value="in_progress" {{ $t->status === 'in_progress' ? 'selected' : '' }}>Sedang Diproses (In Progress)</option>
                                <option value="closed" {{ $t->status === 'closed' ? 'selected' : '' }}>Tutup Tiket (Closed)</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-savra-teal">Kirim Balasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
