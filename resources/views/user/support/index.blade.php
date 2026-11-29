@extends('layouts.app')

@section('title', 'Pusat Bantuan — SAVRA')
@section('page_title', 'Pusat Bantuan & Tiket')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Pusat Layanan Bantuan SAVRA</h5>
        <p class="text-muted small mb-0">Hubungi tim administrator jika Anda memerlukan bantuan terkait fitur, sinkronisasi AI, atau keamanan akun.</p>
    </div>

    <div class="row g-4">
        
        <!-- Submit Ticket Form -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-envelope-plus text-teal me-2"></i>Kirim Pertanyaan / Tiket Baru</h6>

                <form action="{{ route('user.support.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Subjek Pertanyaan</label>
                        <input type="text" name="subject" class="form-control" placeholder="Contoh: Kendala sinkronisasi AI Smart Recording" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="low">Rendah (Pertanyaan Umum)</option>
                            <option value="medium" selected>Sedang (Bantuan Fitur)</option>
                            <option value="high">Tinggi (Kendala Akses / Akun)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Detail Pesan / Pertanyaan</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Jelaskan kebutuhan atau kendala yang Anda alami secara rinci..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-savra-teal w-100">
                        <i class="bi bi-send me-1"></i> Kirim Tiket
                    </button>
                </form>
            </div>
        </div>

        <!-- Ticket History -->
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-teal me-2"></i>Riwayat Tiket & Jawaban Admin</h6>

                @forelse($tickets as $t)
                    <div class="p-3 rounded-4 mb-3" style="background: rgba(13, 23, 38, 0.72); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0 text-white">{{ $t->subject }}</h6>
                                <small class="text-white-50">Diajukan pada {{ $t->created_at->translatedFormat('d M Y H:i') }}</small>
                            </div>
                            <div class="d-flex gap-1">
                                <span class="badge rounded-pill text-capitalize" style="font-size: 0.7rem; background: rgba(255, 255, 255, 0.08); color: #CBD5E1; border: 1px solid rgba(255, 255, 255, 0.14);">{{ $t->priority }}</span>
                                @if($t->status === 'resolved')
                                    <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.7rem;">Selesai</span>
                                @elseif($t->status === 'in_progress')
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1" style="font-size: 0.7rem;">Diproses</span>
                                @else
                                    <span class="badge bg-info text-dark rounded-pill px-2 py-1" style="font-size: 0.7rem;">Terbuka</span>
                                @endif
                            </div>
                        </div>

                        <p class="small text-slate-300 mb-2">{{ $t->message }}</p>

                        @if($t->admin_reply)
                            <div class="p-3 rounded-4 mt-2" style="background: rgba(32,184,168,0.1); backdrop-filter: blur(8px); border: 1px solid rgba(32,184,168,0.3);">
                                <div class="d-flex align-items-center gap-1 small text-teal fw-bold mb-1">
                                    <i class="bi bi-reply-fill"></i> Balasan Administrator
                                    <small class="text-white-50 fw-normal ms-auto">{{ $t->replied_at ? $t->replied_at->diffForHumans() : '' }}</small>
                                </div>
                                <p class="small mb-0 text-white">{{ $t->admin_reply }}</p>
                            </div>
                        @else
                            <small class="text-muted fst-italic">Menunggu tanggapan dari tim Admin.</small>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-chat-heart fs-2 mb-2 d-block"></i>
                        Belum ada tiket bantuan yang diajukan.
                    </div>
                @endforelse

                <div class="mt-3">
                    {{ $tickets->links() }}
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
