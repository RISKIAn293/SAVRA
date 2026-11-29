@extends('layouts.app')

@section('title', 'Kelola Pengumuman — Admin SAVRA')
@section('page_title', 'Kelola Pengumuman Sistem')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Pengumuman & Notifikasi Global</h5>
            <p class="text-muted small mb-0">Informasi dan tips yang akan tampil pada banner dashboard seluruh pengguna.</p>
        </div>
        <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
            <i class="bi bi-megaphone me-1"></i> Buat Pengumuman
        </button>
    </div>

    <div class="savra-card p-4">
        
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Judul Pengumuman</th>
                        <th>Konten Singkat</th>
                        <th>Status</th>
                        <th>Diterbitkan</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $ann)
                        <tr>
                            <td class="fw-semibold">{{ $ann->title }}</td>
                            <td class="text-muted small">{{ Str::limit($ann->content, 90) }}</td>
                            <td>
                                @if($ann->status === 'published')
                                    <span class="badge bg-success rounded-pill px-2 py-1">Published</span>
                                @elseif($ann->status === 'draft')
                                    <span class="badge bg-secondary rounded-pill px-2 py-1">Draft</span>
                                @else
                                    <span class="badge rounded-pill badge-glass rounded-pill px-2 py-1">Archived</span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $ann->published_at ? $ann->published_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editAnnModal{{ $ann->id }}" title="Edit Pengumuman">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Pengumuman">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Belum ada pengumuman yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $announcements->links() }}
        </div>

    </div>

</div>

<!-- Edit Announcement Modals (Cleanly placed outside table to prevent stacking/transform trapping) -->
@foreach($announcements as $ann)
    <div class="modal fade text-start" id="editAnnModal{{ $ann->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square text-teal me-2"></i>Edit Pengumuman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.announcements.update', $ann) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Judul Pengumuman</label>
                            <input type="text" name="title" class="form-control" value="{{ $ann->title }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Konten Pengumuman</label>
                            <textarea name="content" class="form-control" rows="4" required>{{ $ann->content }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="published" {{ $ann->status === 'published' ? 'selected' : '' }}>Published (Tampil)</option>
                                <option value="draft" {{ $ann->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="archived" {{ $ann->status === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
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

<!-- Modal Create Announcement -->
<div class="modal fade" id="createAnnouncementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-megaphone text-teal me-2"></i>Buat Pengumuman Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.announcements.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Judul</label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Tips Mengatur Safe-to-Spend" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Isi Pengumuman</label>
                        <textarea name="content" class="form-control" rows="4" placeholder="Tuliskan pesan atau informasi untuk pengguna..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Status Publikasi</label>
                        <select name="status" class="form-select" required>
                            <option value="published" selected>Published (Langsung Tayang)</option>
                            <option value="draft">Draft (Simpan Sementara)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Terbitkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
