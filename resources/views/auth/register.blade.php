@extends('layouts.auth')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="auth-cockpit-card">
    
    <!-- ========================================================
         LEFT COLUMN: SOLID & STATIC REGISTRATION FORM
         ======================================================== -->
    <div class="auth-left-form">
        
        <div>
            <!-- Brand Badge -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="auth-brand-pill">
                    <div class="auth-brand-logo">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <span class="fw-bold fs-4 tracking-wide text-white" style="font-family: var(--savra-heading-font);">SAVRA</span>
                        <div style="font-size: 0.65rem; color: #8CE6C0; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">Smart Finance Platform</div>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1" style="background: rgba(32, 184, 168, 0.12); color: #8CE6C0; border: 1px solid rgba(32, 184, 168, 0.3); font-size: 0.72rem;">
                    <i class="bi bi-person-plus-fill me-1"></i> Akun Pengguna
                </span>
            </div>

            <!-- Heading in Outfit Display -->
            <h1 class="auth-title">
                Mulai Sekarang<span style="color: #20B8A8;">.</span>
            </h1>
            <p class="auth-subtitle">
                Buat akun pribadi Anda untuk mengatur arus kas, anggaran cerdas, dan proteksi target tabungan.
            </p>

            <!-- Ticker Promo Bar -->
            <div class="auth-ticker-bar">
                <i class="bi bi-shield-check text-teal fs-6"></i>
                <span class="auth-ticker-text">Enkripsi AES-256 Bit · Data Pribadi Terisolasi</span>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-savra mb-3 py-2 px-3" style="background: rgba(244, 63, 94, 0.12); border: 1px solid rgba(244, 63, 94, 0.35); color: #FDA4AF; border-radius: 12px;">
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- Nama Lengkap -->
                <div class="auth-field-box">
                    <label for="name" class="auth-field-label">Nama Lengkap</label>
                    <i class="bi bi-person auth-field-icon"></i>
                    <input type="text" class="auth-field-input" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Pratama">
                </div>

                <!-- Email Input -->
                <div class="auth-field-box">
                    <label for="email" class="auth-field-label">Alamat Email</label>
                    <i class="bi bi-envelope auth-field-icon"></i>
                    <input type="email" class="auth-field-input" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                </div>

                <!-- Saldo Awal Kas -->
                <div class="auth-field-box">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="initial_balance" class="auth-field-label mb-0">Saldo Kas Awal Saat Ini</label>
                        <span style="font-size: 0.72rem; color: #8CE6C0;">Opsional</span>
                    </div>
                    <span style="position: absolute; left: 14px; top: 37px; z-index: 10; color: #8CE6C0; font-family: var(--savra-heading-font); font-weight: 700; font-size: 0.95rem;">Rp</span>
                    <input type="number" step="any" min="0" class="auth-field-input" id="initial_balance" name="initial_balance" value="{{ old('initial_balance', 0) }}" placeholder="0" style="padding-left: 2.85rem;">
                    <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">Saldo riil yang Anda miliki saat ini sebelum mencatat transaksi baru.</small>
                </div>

                <!-- Password Row -->
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="auth-field-box mb-0">
                            <label for="password" class="auth-field-label">Kata Sandi</label>
                            <i class="bi bi-lock auth-field-icon"></i>
                            <input type="password" class="auth-field-input" id="password" name="password" required placeholder="Min. 8 karakter">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="auth-field-box mb-0">
                            <label for="password_confirmation" class="auth-field-label">Konfirmasi Sandi</label>
                            <i class="bi bi-shield-lock auth-field-icon"></i>
                            <input type="password" class="auth-field-input" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi sandi">
                        </div>
                    </div>
                </div>

                <div class="mb-4 text-white-50 small d-flex align-items-center gap-2" style="font-size: 0.78rem;">
                    <i class="bi bi-check-circle-fill text-teal" style="color: #8CE6C0; font-size: 1rem;"></i>
                    <span>Registrasi publik secara otomatis menghasilkan akun <strong>Pengguna Pribadi</strong> dengan enkripsi terisolasi.</span>
                </div>

                <button type="submit" class="btn-auth-gradient">
                    <span>Daftarkan Akun Baru</span>
                    <i class="bi bi-arrow-right-short fs-4"></i>
                </button>

            </form>
        </div>

        <!-- Login Footer -->
        <div class="text-center text-white-50 small pt-3 mt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
            Sudah memiliki akun SAVRA? 
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #8CE6C0;">
                Masuk di Sini
            </a>
        </div>

    </div>

    <!-- ========================================================
         RIGHT COLUMN: INTERACTIVE FINTECH SHOWCASE & BENEFITS
         ======================================================== -->
    <div class="auth-right-showcase">
        
        <!-- Showcase Top Bar -->
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="beacon-dot"></span>
                <span class="fw-bold text-white tracking-wide" style="font-size: 0.8rem; font-family: var(--savra-heading-font); letter-spacing: 0.05em;">
                    ARSITEKTUR CERDAS SAVRA
                </span>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="background: rgba(34, 211, 238, 0.12); color: #22D3EE; border: 1px solid rgba(34, 211, 238, 0.35); font-size: 0.72rem;">
                <i class="bi bi-cpu me-1"></i> AI Engine Ready
            </span>
        </div>

        <!-- Centerpiece Stage: Interactive Benefits & Levitating Money SVGs -->
        <div class="showcase-stage-pro">
            
            <!-- Floating Rupiah Coin (Top-Left) -->
            <div class="money-float-item sine-float-a" data-depth="0.05" style="top: 15px; left: 15px;">
                <div class="d-flex align-items-center" style="filter: drop-shadow(0 10px 22px rgba(245, 158, 11, 0.55));">
                    <svg width="54" height="54" viewBox="0 0 58 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="29" cy="29" r="27" fill="url(#coinBevelGrad)" stroke="#FEF08A" stroke-width="1.5"/>
                        <circle cx="29" cy="29" r="23" fill="url(#coinGoldBase)" stroke="#B45309" stroke-width="1"/>
                        <circle cx="29" cy="29" r="20" stroke="#FDE68A" stroke-width="0.8" stroke-dasharray="3 2" opacity="0.75"/>
                        <circle cx="29" cy="29" r="17" fill="url(#coinGoldFace)"/>
                        <text x="29" y="35" font-family="'Outfit', sans-serif" font-weight="900" font-size="16" fill="#78350F" text-anchor="middle">Rp</text>
                        <text x="29" y="34" font-family="'Outfit', sans-serif" font-weight="900" font-size="16" fill="#FFFBEB" text-anchor="middle">Rp</text>
                    </svg>
                </div>
            </div>

            <!-- Floating Growth Badge (Top-Right) -->
            <div class="money-float-item sine-float-b" data-depth="0.04" style="top: 20px; right: 15px;">
                <div class="money-glass-pill">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 32px; height: 32px; background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.45); color: #34D399;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <span class="d-block fw-bold text-white font-monospace" style="font-size: 0.8rem;">Otomasi Arus Kas</span>
                        <small style="font-size: 0.65rem; color: #8CE6C0;">Pencatatan Instan via Suara &amp; Teks</small>
                    </div>
                </div>
            </div>

            <!-- Floating Safe Spend Badge (Bottom-Left) -->
            <div class="money-float-item sine-float-c" data-depth="0.045" style="bottom: 20px; left: 15px;">
                <div class="money-glass-pill">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 32px; height: 32px; background: rgba(34, 211, 238, 0.18); border: 1px solid rgba(34, 211, 238, 0.45); color: #22D3EE;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <span class="d-block text-white fw-bold" style="font-size: 0.8rem;">Daily Safe-to-Spend</span>
                        <small style="font-size: 0.65rem; color: #94A3B8;">Kalkulasi Batas Aman Harian</small>
                    </div>
                </div>
            </div>

            <!-- Centerpiece 3D Card Graphic -->
            <div class="centerpiece-vault-box">
                <div class="wallet-laser-beam"></div>
                <svg width="290" height="190" viewBox="0 0 310 205" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="15" y="15" width="280" height="175" rx="18" fill="url(#vaultLeatherGrad)" stroke="rgba(255, 255, 255, 0.16)" stroke-width="1.2"/>
                    <rect x="22" y="22" width="266" height="161" rx="12" fill="none" stroke="rgba(32, 184, 168, 0.4)" stroke-width="1" stroke-dasharray="4 3"/>
                    
                    <g transform="rotate(-3 155 105)">
                        <rect x="28" y="28" width="254" height="150" rx="14" fill="url(#titaniumCardGrad)" stroke="rgba(255, 255, 255, 0.25)" stroke-width="1.2"/>
                        <path d="M28 28 L160 28 L75 178 L28 178 Z" fill="url(#specularGleam)" opacity="0.2"/>
                        <circle cx="240" cy="50" r="40" fill="rgba(16, 185, 129, 0.25)" filter="blur(16px)"/>
                        
                        <g transform="translate(48, 55)">
                            <rect width="32" height="25" rx="4" fill="url(#chipGoldGrad)" stroke="#B45309" stroke-width="0.8"/>
                            <rect x="13" y="7" width="6" height="11" rx="1.5" fill="#FEF08A" opacity="0.95"/>
                        </g>

                        <text x="48" y="118" font-family="'JetBrains Mono', monospace" font-weight="700" font-size="14" fill="#FFFFFF" letter-spacing="3" opacity="0.95">
                            SAVRA PLATINUM
                        </text>
                        <text x="48" y="152" font-family="'Outfit', sans-serif" font-size="9.5" font-weight="700" fill="#CBD5E1">NEW MEMBER ACCESS</text>
                        <text x="262" y="152" font-family="'Outfit', sans-serif" font-weight="900" font-size="13" fill="#8CE6C0" text-anchor="end">SAVRA</text>
                    </g>

                    <path d="M 15 130 Q 155 152 295 130 L 295 180 Q 295 190 285 190 L 25 190 Q 15 190 15 180 Z" fill="url(#frontPocketGrad)" stroke="rgba(255,255,255,0.18)" stroke-width="1.2"/>
                    <rect x="135" y="158" width="40" height="8" rx="4" fill="url(#claspGoldGrad)" stroke="#B45309" stroke-width="0.6"/>
                    <text x="155" y="180" font-family="'Outfit', sans-serif" font-size="8.5" font-weight="800" fill="rgba(255,255,255,0.45)" text-anchor="middle" letter-spacing="2">SMART FINTECH VAULT</text>

                    <defs>
                        <linearGradient id="vaultLeatherGrad" x1="15" y1="15" x2="295" y2="190" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0B1626"/><stop offset="0.5" stop-color="#0E2238"/><stop offset="1" stop-color="#07111E"/>
                        </linearGradient>
                        <linearGradient id="frontPocketGrad" x1="15" y1="130" x2="295" y2="190" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0E263D"/><stop offset="0.6" stop-color="#0A1C2E"/><stop offset="1" stop-color="#06121F"/>
                        </linearGradient>
                        <linearGradient id="titaniumCardGrad" x1="28" y1="28" x2="282" y2="178" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0F283C"/><stop offset="0.4" stop-color="#0B353A"/><stop offset="0.8" stop-color="#09202E"/><stop offset="1" stop-color="#051420"/>
                        </linearGradient>
                        <linearGradient id="specularGleam" x1="28" y1="28" x2="160" y2="178" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FFFFFF" stop-opacity="0.6"/><stop offset="0.5" stop-color="#FFFFFF" stop-opacity="0.12"/><stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
                        </linearGradient>
                        <linearGradient id="chipGoldGrad" x1="0" y1="0" x2="32" y2="25" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FEF08A"/><stop offset="0.35" stop-color="#F59E0B"/><stop offset="0.75" stop-color="#D97706"/><stop offset="1" stop-color="#B45309"/>
                        </linearGradient>
                        <linearGradient id="claspGoldGrad" x1="135" y1="158" x2="175" y2="166" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FEF08A"/><stop offset="0.5" stop-color="#F59E0B"/><stop offset="1" stop-color="#B45309"/>
                        </linearGradient>
                        <linearGradient id="coinBevelGrad" x1="0" y1="0" x2="58" y2="58" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FEF08A"/><stop offset="0.5" stop-color="#D97706"/><stop offset="1" stop-color="#78350F"/>
                        </linearGradient>
                        <linearGradient id="coinGoldBase" x1="6" y1="6" x2="52" y2="52" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#F59E0B"/><stop offset="1" stop-color="#92400E"/>
                        </linearGradient>
                        <linearGradient id="coinGoldFace" x1="12" y1="12" x2="46" y2="46" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FEF3C7"/><stop offset="0.6" stop-color="#FBBF24"/><stop offset="1" stop-color="#D97706"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

        </div>

        <!-- Bottom Status Indicators -->
        <div class="row g-2 text-center pt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
            <div class="col-4">
                <div class="text-white-50" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.06em;">PROTEKSI DATA</div>
                <div class="fw-bold text-white" style="font-size: 0.82rem; font-family: var(--savra-heading-font);"><i class="bi bi-shield-check text-teal me-1"></i>Terenkripsi</div>
            </div>
            <div class="col-4">
                <div class="text-white-50" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.06em;">REKOMENDASI</div>
                <div class="fw-bold text-white" style="font-size: 0.82rem; font-family: var(--savra-heading-font);"><i class="bi bi-stars text-info me-1"></i>AI-Driven</div>
            </div>
            <div class="col-4">
                <div class="text-white-50" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.06em;">GRATIS AKSES</div>
                <div class="fw-bold" style="color: #34D399; font-size: 0.82rem; font-family: var(--savra-heading-font);"><i class="bi bi-check-all me-1"></i>Selamanya</div>
            </div>
        </div>

    </div>

</div>
@endsection
