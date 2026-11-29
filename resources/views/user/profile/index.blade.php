@extends('layouts.app')

@section('title', 'Pengaturan Profil — SAVRA')
@section('page_title', 'Profil & Pengaturan Finansial')

@section('content')
<div class="container-fluid px-0">
    
    <div class="row g-4">
        
        <!-- Profile Card & Bio -->
        <div class="col-12 col-lg-4">
            <div class="savra-card p-4 text-center">
                <div class="avatar-pill mx-auto mb-3" style="width: 72px; height: 72px; font-size: 1.8rem; background: var(--savra-primary-gradient);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-1 font-monospace" style="font-size: 0.75rem;">
                    Role: {{ ucfirst($user->role) }} | Status: {{ ucfirst($user->status) }}
                </span>

                <hr class="my-4">

                <div class="text-start">
                    <span class="text-muted small d-block">Tanggal Bergabung:</span>
                    <strong class="d-block mb-3" style="font-size: 0.9rem;">{{ $user->created_at->translatedFormat('d F Y') }}</strong>

                    <span class="text-muted small d-block">Nomor Telepon:</span>
                    <strong class="d-block" style="font-size: 0.9rem;">{{ $user->phone ?: 'Belum diisi' }}</strong>
                </div>
            </div>
        </div>

        <!-- Form Tabs / Accordion -->
        <div class="col-12 col-lg-8">
            
            <!-- 1. Financial Baseline Settings -->
            <div class="savra-card p-4 mb-4 border-start border-4 border-teal" style="border-left-color: var(--savra-teal) !important;">
                <h6 class="fw-bold mb-1"><i class="bi bi-wallet2 text-teal me-2"></i>Parameter Finansial & Safe-to-Spend</h6>
                <p class="text-muted small mb-3">Pengaturan saldo awal dan siklus hari aman yang mendasari kalkulasi otomatis seluruh dashboard.</p>

                <form action="{{ route('user.profile.financial') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Saldo Awal Kas Riil (Rp)</label>
                            <input type="number" step="any" min="0" name="initial_balance" class="form-control" value="{{ $user->initial_balance }}" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Uang riil yang Anda pegang sebelum pencatatan transaksi sistem.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Pemasukan Bulanan (Rp)</label>
                            <input type="number" step="any" min="0" name="monthly_income_target" class="form-control" value="{{ $user->monthly_income_target ?: '' }}" placeholder="Contoh: 15000000">
                            <small class="text-muted" style="font-size: 0.72rem;">Digunakan sebagai tolok ukur perbandingan arus kas.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Default Hari Siklus Safe-to-Spend (Hari)</label>
                            <input type="number" name="safe_spend_days" class="form-control" value="{{ $user->safe_spend_days }}" min="1" max="90" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Jumlah hari pembagi likuiditas bebas (standar: 30 hari).</small>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-savra-teal btn-sm">
                            <i class="bi bi-check-lg me-1"></i> Simpan Parameter Finansial
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. Personal Information Settings -->
            <div class="savra-card p-4 mb-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-person text-teal me-2"></i>Informasi Akun</h6>

                <form action="{{ route('user.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Email Terdaftar</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            <small class="text-muted" style="font-size: 0.72rem;">Alamat email terikat pada hak akses login Anda.</small>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-savra-navy btn-sm">
                            <i class="bi bi-check-lg me-1"></i> Perbarui Profil
                        </button>
                    </div>
                </form>
            </div>

            <!-- 3. Password Settings -->
            <div class="savra-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock text-teal me-2"></i>Keamanan Kata Sandi</h6>

                <form action="{{ route('user.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Ulangi Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi sandi">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-savra-outline btn-sm">
                            <i class="bi bi-key me-1"></i> Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
