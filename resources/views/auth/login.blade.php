@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-cockpit-card animate-fade-in" style="min-height: 640px;">
    
    <!-- ========================================================
         LEFT COLUMN: 3D ANIMATED WEALTH & MONEY MANAGEMENT SHOWCASE
         (Tema Pengelolaan Keuangan: Dompet 3D, Uang Koin Emas, Kartu Pintar)
         ======================================================== -->
    <div class="login-wealth-showcase d-none d-lg-flex">
        
        <!-- Top Tag & Brand Monogram -->
        <div class="d-flex align-items-center justify-content-between">
            <div class="auth-brand-pill mb-0">
                <div class="auth-brand-logo">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <span class="fw-bold fs-4 tracking-wide text-white" style="font-family: var(--savra-heading-font);">SAVRA</span>
                    <div style="font-size: 0.65rem; color: #8CE6C0; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">Smart Wealth Platform</div>
                </div>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="background: rgba(32, 184, 168, 0.15); color: #8CE6C0; border: 1px solid rgba(32, 184, 168, 0.35); font-size: 0.72rem;">
                <span class="user-status-beacon-pulse d-inline-block position-relative me-1" style="width: 7px; height: 7px;"></span> AI Engine Active
            </span>
        </div>

        <!-- 3D Wealth Centerpiece: 3D Leather Wallet + Rotating Gold Coins + Card -->
        <div class="login-wealth-centerpiece" id="wealthCenterpiece">
            
            <!-- Floating Holographic Orbital Rings -->
            <div class="wealth-orbit-ring ring-1" style="inset: 10px;"></div>
            <div class="wealth-orbit-ring ring-2" style="inset: -15px;"></div>

            <!-- Floating Metric Chip 1 (Top Right) -->
            <div class="login-metric-chip chip-top">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: rgba(16, 185, 129, 0.2); color: #34D399;">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
                <div>
                    <div style="font-size: 0.62rem; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Arus Kas Masuk</div>
                    <div style="font-size: 0.85rem; font-weight: 800; color: #34D399;" class="font-monospace">+Rp 18.450.000</div>
                </div>
            </div>

            <!-- Floating Metric Chip 2 (Bottom Left) -->
            <div class="login-metric-chip chip-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: rgba(34, 211, 238, 0.2); color: #22D3EE;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div style="font-size: 0.62rem; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Daily Safe Limit</div>
                    <div style="font-size: 0.85rem; font-weight: 800; color: #22D3EE;" class="font-monospace">Rp 350.000/hari</div>
                </div>
            </div>

            <!-- Rotating 3D Gold Coins (Uang Koin Emas 3D Berputar) -->
            <div class="gold-coin-orbit" style="top: 15px; left: 35px; z-index: 12;" title="Koin Emas 3D">
                <div class="coin-3d-disc" style="width: 44px; height: 44px;">
                    <span class="coin-currency" style="font-size: 0.85rem;">Rp</span>
                </div>
            </div>
            <div class="gold-coin-orbit" style="bottom: 30px; right: 40px; z-index: 12;" title="Koin Emas 3D">
                <div class="coin-3d-disc" style="width: 38px; height: 38px;">
                    <span class="coin-currency" style="font-size: 0.75rem;">Rp</span>
                </div>
            </div>
            <div class="gold-coin-orbit" style="top: 50%; left: -5px; z-index: 12;" title="Koin Emas 3D">
                <div class="coin-3d-disc" style="width: 32px; height: 32px;">
                    <span class="coin-currency" style="font-size: 0.65rem;">Rp</span>
                </div>
            </div>

            <!-- Floating Cash Bills (Uang Kertas Hijau Melayang) -->
            <div class="cash-bill-floating" style="top: 4px; left: 10px; transform: rotate(-10deg); z-index: 6;">
                <div class="cash-bill-inner" style="width: 85px; height: 44px;">
                    <span class="cash-symbol" style="font-size: 0.65rem;">SAVRA CASH</span>
                    <span class="cash-val" style="font-size: 0.8rem;">Rp 100K</span>
                </div>
            </div>

            <!-- 3D Leather & Cyber Glass Wallet (Dompet Pintar 3D) -->
            <div class="login-3d-wallet" id="interactive3dWallet">
                <div class="wallet-back-flap"></div>
                <div class="wallet-cards-slot">
                    <div class="wallet-card card-teal"></div>
                    <div class="wallet-card card-cyan"></div>
                </div>
                <div class="wallet-front-body">
                    <div class="wallet-stitching"></div>
                    <div class="wallet-clasp">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="wallet-brand-emboss">SAVRA WALLET</div>
                </div>
            </div>

            <!-- Ambient Glow Base -->
            <div class="wealth-glow-base" style="width: 240px; height: 50px;"></div>

        </div>

        <!-- Showcase Feature Highlights -->
        <div class="p-3 rounded-4" style="background: rgba(10, 18, 32, 0.65); border: 1px solid rgba(255, 255, 255, 0.08);">
            <div class="row g-2 text-center">
                <div class="col-4">
                    <div style="font-size: 0.65rem; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Keamanan</div>
                    <div class="fw-bold text-teal small">AES-256 Bit</div>
                </div>
                <div class="col-4">
                    <div style="font-size: 0.65rem; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Analisis AI</div>
                    <div class="fw-bold text-white small">Otomatis</div>
                </div>
                <div class="col-4">
                    <div style="font-size: 0.65rem; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Safe-to-Spend</div>
                    <div class="fw-bold small" style="color: #22D3EE;">Real-Time</div>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================================
         RIGHT COLUMN: FROSTED GLASS LOGIN FORM COCKPIT
         ======================================================== -->
    <div class="auth-left-form" style="flex: 1.05;">
        
        <div>
            <!-- Header Pill Tag -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="studio-access-badge mb-0">
                    <i class="bi bi-shield-lock-fill text-teal me-1"></i>
                    <span>SAVRA ACCESS · PORTAL RESMI</span>
                </div>
                <span class="badge rounded-pill px-2 py-1" style="background: rgba(32, 184, 168, 0.15); color: #8CE6C0; font-size: 0.7rem; border: 1px solid rgba(32, 184, 168, 0.3);">
                    <span class="user-status-beacon-pulse d-inline-block position-relative me-1" style="width: 7px; height: 7px;"></span> Live
                </span>
            </div>

            <!-- Heading & Subtitle -->
            <h1 class="auth-title" style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 0.35rem; color: #FFFFFF;">
                Welcome back<span style="color: #20B8A8;">.</span>
            </h1>
            <p class="auth-subtitle mb-3" style="color: #94A3B8; font-size: 0.92rem; line-height: 1.5;">
                Akses pusat kendali arus kas pribadi, anggaran, dan proteksi finansial cerdas Anda.
            </p>

            <!-- Quick Demo Accounts Switcher -->
            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span style="font-size: 0.72rem; color: #94A3B8; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">
                        Akun Demo Cepat:
                    </span>
                    <span style="font-size: 0.72rem; color: #8CE6C0;">Klik untuk isi otomatis</span>
                </div>
                <div class="role-switch-container">
                    <button type="button" class="role-chip active" onclick="fillCredentials('user', 'user@savra.id', 'password')">
                        <i class="bi bi-person-fill"></i> User (Budi)
                    </button>
                    <button type="button" class="role-chip" onclick="fillCredentials('admin', 'admin@savra.id', 'password')">
                        <i class="bi bi-shield-check"></i> Admin
                    </button>
                    <button type="button" class="role-chip" onclick="fillCredentials('developer', 'developer@savra.id', 'password')">
                        <i class="bi bi-terminal-fill"></i> Developer
                    </button>
                </div>
            </div>

            <!-- Flash Alerts -->
            @if(session('error'))
                <div class="alert alert-danger alert-savra mb-3 py-2 px-3 d-flex align-items-center gap-2" role="alert" style="background: rgba(244, 63, 94, 0.12); border: 1px solid rgba(244, 63, 94, 0.35); color: #FDA4AF; border-radius: 14px;">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div class="small">{{ session('error') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-savra mb-3 py-2 px-3 d-flex align-items-center gap-2" role="alert" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35); color: #6EE7B7; border-radius: 14px;">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div class="small">{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-savra mb-3 py-2 px-3" style="background: rgba(244, 63, 94, 0.12); border: 1px solid rgba(244, 63, 94, 0.35); color: #FDA4AF; border-radius: 14px;">
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Email Input -->
                <div class="auth-field-box">
                    <label for="email" class="auth-field-label">Email Address</label>
                    <i class="bi bi-envelope auth-field-icon"></i>
                    <input type="email" class="auth-field-input" id="email" name="email" 
                           value="{{ old('email', 'user@savra.id') }}" required placeholder="name@domain.com">
                </div>

                <!-- Password Input with SHOW/HIDE toggle button -->
                <div class="auth-field-box">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="auth-field-label mb-0">Password</label>
                        <button type="button" class="password-toggle-btn" id="showHideBtn" onclick="togglePasswordText('password')">
                            SHOW
                        </button>
                    </div>
                    <i class="bi bi-lock auth-field-icon"></i>
                    <input type="password" class="auth-field-input pe-5" id="password" name="password" 
                           value="password" required placeholder="••••••••">
                </div>

                <!-- Remember me & Forgot Password -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check custom-checkbox">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" checked style="background-color: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.2);">
                        <label class="form-check-label small text-slate-300" for="remember">
                            Keep me signed in
                        </label>
                    </div>
                    <a href="javascript:void(0)" onclick="alert('Untuk keperluan demo lokal, seluruh akun demo menggunakan kata sandi: password')" 
                       class="text-decoration-none" style="color: #8CE6C0; font-size: 0.78rem; font-weight: 600;">
                        Forgot password?
                    </a>
                </div>

                <!-- Glow Submit Button -->
                <button type="submit" class="btn-savra-signin mb-3" id="submitBtn">
                    <span>Masuk ke Portal SAVRA</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <!-- Footer / Register Link -->
            <div class="text-center pt-3 border-top border-white border-opacity-10">
                <p class="mb-0 text-white-50 small">
                    Belum memiliki akun? 
                    <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: #8CE6C0;">
                        Daftar Akun Sekarang
                    </a>
                </p>
            </div>

        </div>

    </div>

</div>

<!-- 3D Interactive Parallax Tilt Script for Wallet & Coins -->
<script>
    document.addEventListener('mousemove', function(e) {
        const wallet = document.getElementById('interactive3dWallet');
        if (!wallet) return;

        const rect = wallet.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;

        const deltaX = (e.clientX - centerX) / (window.innerWidth / 2);
        const deltaY = (e.clientY - centerY) / (window.innerHeight / 2);

        const rotateY = deltaX * 18;
        const rotateX = -deltaY * 18 + 12;

        wallet.style.transform = `translateY(-8px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
    });
</script>
@endsection
