@extends('layouts.app')

@section('title', 'Target Tabungan — SAVRA')
@section('page_title', 'Target Tabungan')

@section('content')
<div class="container-fluid px-0">
    
    <!-- Top Summary -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Target Tabungan & Dana Impian</h5>
            <p class="text-muted small mb-0">Rencanakan dana darurat, liburan, investasi, atau impian besar Anda.</p>
        </div>
        <button class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#createGoalModal">
            <i class="bi bi-plus-lg me-1"></i> Buat Target Tabungan
        </button>
    </div>

    <!-- 3 Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="savra-card p-3">
                <span class="text-muted small">Total Akumulasi Target</span>
                <h4 class="fw-bold mb-0 text-white font-monospace mt-1">Rp {{ number_format($totalTarget, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="savra-card p-3">
                <span class="text-muted small">Total Berhasil Disimpan</span>
                <h4 class="fw-bold mb-0 text-teal font-monospace mt-1">Rp {{ number_format($totalSaved, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="savra-card p-3">
                <span class="text-muted small">Pencapaian Keseluruhan</span>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <h4 class="fw-bold mb-0 text-white font-monospace">{{ $overallPercentage }}%</h4>
                    <div class="progress progress-savra flex-grow-1" style="height: 10px;">
                        <div class="progress-bar bg-teal" style="width: {{ $overallPercentage }}%; background-color: var(--savra-teal); box-shadow: 0 0 8px rgba(32,184,168,0.5);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Goals Grid -->
    <div class="row g-4">
        @forelse($goals as $goal)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between position-relative">
                    
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: {{ $goal->color ? $goal->color . '22' : 'rgba(32,184,168,0.15)' }}; color: {{ $goal->color ?: '#20B8A8' }};">
                                    <i class="bi bi-piggy-bank fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-white">{{ $goal->name }}</h6>
                                    <small class="text-muted">
                                        @if($goal->target_date)
                                            Target: {{ $goal->target_date->translatedFormat('d M Y') }}
                                        @else
                                            Tanpa batas waktu
                                        @endif
                                    </small>
                                </div>
                            </div>
                            
                            @if($goal->status === 'achieved')
                                <span class="badge bg-success rounded-pill px-2 py-1"><i class="bi bi-check-all me-1"></i>Tercapai</span>
                            @elseif($goal->status === 'cancelled')
                                <span class="badge bg-secondary rounded-pill px-2 py-1">Dibatalkan</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1">Proses</span>
                            @endif
                        </div>

                        <!-- Progress Bar & Amounts -->
                        <div class="my-3">
                            <div class="d-flex justify-content-between small text-muted font-monospace mb-1">
                                <span>Terkumpul: <strong class="text-white">Rp {{ number_format($goal->current_amount, 0, ',', '.') }}</strong></span>
                                <span class="fw-bold text-white">{{ $goal->percentage }}%</span>
                            </div>
                            <div class="progress progress-savra" style="height: 10px;">
                                <div class="progress-bar" style="width: {{ $goal->percentage }}%; background-color: {{ $goal->color ?: '#20B8A8' }}; box-shadow: 0 0 8px rgba(32,184,168,0.5);"></div>
                            </div>
                            <div class="text-end small text-muted font-monospace mt-1">
                                Target: Rp {{ number_format($goal->target_amount, 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Contribution History (latest 3) -->
                        <div class="mt-3 pt-2 border-top border-white border-opacity-10">
                            <span class="small fw-semibold text-white-50 d-block mb-1">Riwayat Setoran Terkini:</span>
                            @forelse($goal->contributions->take(3) as $c)
                                <div class="d-flex justify-content-between small text-muted py-1 border-bottom border-white border-opacity-10" style="font-size: 0.8rem;">
                                    <span>{{ $c->contribution_date->format('d/m/Y') }} {{ $c->note ? '('.$c->note.')' : '' }}</span>
                                    <span class="font-monospace fw-semibold text-teal">+Rp {{ number_format($c->amount, 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <small class="text-muted" style="font-size: 0.8rem;">Belum ada setoran.</small>
                            @endforelse
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-2 border-top border-white border-opacity-10">
                        <button type="button" class="btn btn-savra-teal btn-sm" data-bs-toggle="modal" data-bs-target="#contributeModal{{ $goal->id }}">
                            <i class="bi bi-plus-circle me-1"></i> Setor Dana
                        </button>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#editGoalModal{{ $goal->id }}" title="Edit Target">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('user.savings.destroy', $goal) }}" method="POST" onsubmit="return confirm('Hapus target tabungan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Target">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-piggy-bank fs-1 text-muted mb-2 d-block"></i>
                <p class="text-muted">Belum ada target tabungan yang dibuat. Mulai buat impian pertama Anda!</p>
            </div>
        @endforelse
    </div>

</div>

<!-- Savings Goals Modals (Cleanly placed outside cards to prevent stacking/overflow trapping) -->
@foreach($goals as $goal)
    <!-- Modal Setor Dana -->
    <div class="modal fade text-start" id="contributeModal{{ $goal->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-plus-circle text-teal me-2"></i>Setor Dana: {{ $goal->name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.savings.contribute', $goal) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nominal Setoran (Rp)</label>
                            <input type="number" step="any" min="1000" name="amount" class="form-control" required placeholder="Contoh: 500000">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Tanggal Setor</label>
                            <input type="date" name="contribution_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Catatan Setoran (Opsional)</label>
                            <input type="text" name="note" class="form-control" placeholder="Contoh: Dari fee freelance atau sisa belanja">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-savra-teal">Simpan Setoran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Goal -->
    <div class="modal fade text-start" id="editGoalModal{{ $goal->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square text-teal me-2"></i>Edit Target Tabungan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.savings.update', $goal) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nama Target</label>
                            <input type="text" name="name" class="form-control" value="{{ $goal->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Nominal Target (Rp)</label>
                            <input type="number" step="any" min="10000" name="target_amount" class="form-control" value="{{ $goal->target_amount }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Target Tanggal</label>
                            <input type="date" name="target_date" class="form-control" value="{{ $goal->target_date ? $goal->target_date->format('Y-m-d') : '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Status Target</label>
                            <select name="status" class="form-select" required>
                                <option value="in_progress" {{ $goal->status === 'in_progress' ? 'selected' : '' }}>Sedang Berjalan</option>
                                <option value="achieved" {{ $goal->status === 'achieved' ? 'selected' : '' }}>Tercapai (Selesai)</option>
                                <option value="cancelled" {{ $goal->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-white">Warna Aksen</label>
                            <input type="color" name="color" class="form-control form-control-color w-100" value="{{ $goal->color ?: '#20B8A8' }}">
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

<!-- Modal Create Goal -->
<div class="modal fade" id="createGoalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow" style="background: #0d1726; border: 1px solid rgba(255,255,255,0.15) !important; color: #fff;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-piggy-bank text-teal me-2"></i>Buat Target Tabungan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.savings.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nama Target Tabungan</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Dana Darurat 6 Bulan atau Beli Laptop" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Nominal Target Akhir (Rp)</label>
                        <input type="number" step="any" min="10000" name="target_amount" class="form-control" placeholder="Contoh: 20000000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Setoran Awal (Opsional - Rp)</label>
                        <input type="number" step="any" min="0" name="current_amount" class="form-control" value="0" placeholder="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Target Tanggal Tercapai (Opsional)</label>
                        <input type="date" name="target_date" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-white">Warna Aksen</label>
                        <input type="color" name="color" class="form-control form-control-color w-100" value="#20B8A8">
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-savra-teal">Buat Target</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
