@extends('layouts.app')

@section('title', 'Personal Dashboard — SAVRA')
@section('page_title', 'Dashboard Keuangan')

@section('content')
<div class="container-fluid px-0">
    
    <!-- ========================================================
         DASHBOARD V35 BREADCRUMBS & STATUS BAR (TIKTOK: INTERFACE UI UX.mp4)
         ======================================================== -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="breadcrumbs-bar-v35 mb-0">
            <span class="status-dot-v35 available"></span>
            <span class="text-white-50">SAVRA</span>
            <i class="bi bi-chevron-right text-white-50" style="font-size: 0.65rem;"></i>
            <span class="crumb-active">Personal Dashboard</span>
            <span class="text-white-50">·</span>
            <span class="font-monospace text-teal">{{ now()->translatedFormat('d F Y') }}</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-1" style="background: rgba(32, 184, 168, 0.12); color: #8CE6C0; border: 1px solid rgba(32, 184, 168, 0.35); font-size: 0.75rem;">
                <span class="user-status-beacon-pulse d-inline-block position-relative me-1" style="width: 7px; height: 7px;"></span> Live Sync: Connected
            </span>
        </div>
    </div>

    <!-- Category Filter Pills Bar (Dashboard V35 - TIKTOK: INTERFACE UI UX.mp4) -->
    <div class="category-filter-pills-bar">
        <a href="#summary" class="filter-pill-btn active">
            <i class="bi bi-grid-fill"></i>
            <span>Semua Arus Kas</span>
        </a>
        <a href="{{ route('user.transactions.income') }}" class="filter-pill-btn">
            <i class="bi bi-arrow-down-left-circle text-teal"></i>
            <span>Pemasukan</span>
        </a>
        <a href="{{ route('user.transactions.expense') }}" class="filter-pill-btn">
            <i class="bi bi-arrow-up-right-circle text-danger"></i>
            <span>Pengeluaran</span>
        </a>
        <a href="{{ route('user.safe_spend.index') }}" class="filter-pill-btn">
            <i class="bi bi-shield-check text-info"></i>
            <span>Batas Aman (Safe-to-Spend)</span>
        </a>
        <a href="{{ route('user.savings.index') }}" class="filter-pill-btn">
            <i class="bi bi-piggy-bank text-warning"></i>
            <span>Target Tabungan</span>
        </a>
    </div>

    @php
        $safeHeadroomPct = $totalIncomeMonth > 0
            ? (int) min(100, max(12, round((1 - min(1, $totalExpenseMonth / $totalIncomeMonth)) * 100)))
            : ($safeSpend['daily_safe_limit'] > 0 ? 72 : 35);
    @endphp

    <!-- ========================================================
         HERO OBSIDIAN EMERALD STAGE + INTERACTIVE 3D WEALTH CORE
         ======================================================== -->
    <div class="hero-obsidian-stage animate-fade-in mb-4" id="summary">

        <!-- Animated SVG Telemetry Wave Background -->
        <svg class="billboard-svg-canvas" viewBox="0 0 1000 300" preserveAspectRatio="none">
            <defs>
                <linearGradient id="savraWaveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#10B981" stop-opacity="0" />
                    <stop offset="50%" stop-color="#6EE7B7" stop-opacity="0.75" />
                    <stop offset="100%" stop-color="#10B981" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path d="M 0,165 Q 250,65 500,155 T 1000,145" fill="none" stroke="url(#savraWaveGrad)" stroke-width="2.2">
                <animate attributeName="d" dur="8s" repeatCount="indefinite"
                    values="M 0,165 Q 250,65 500,155 T 1000,145; M 0,145 Q 250,245 500,150 T 1000,165; M 0,165 Q 250,65 500,155 T 1000,145" />
            </path>
            <path d="M 0,115 Q 320,210 620,105 T 1000,195" fill="none" stroke="rgba(16,185,129,0.28)" stroke-width="1.4">
                <animate attributeName="d" dur="12s" repeatCount="indefinite"
                    values="M 0,115 Q 320,210 620,105 T 1000,195; M 0,195 Q 320,75 620,205 T 1000,110; M 0,115 Q 320,210 620,105 T 1000,195" />
            </path>
            <circle cx="220" cy="118" r="3.5" fill="#6EE7B7"><animate attributeName="opacity" values="0.2;1;0.2" dur="3s" repeatCount="indefinite"/></circle>
            <circle cx="515" cy="155" r="4.5" fill="#10B981"><animate attributeName="opacity" values="1;0.25;1" dur="2.6s" repeatCount="indefinite"/></circle>
            <circle cx="810" cy="122" r="3.5" fill="#6EE7B7"><animate attributeName="opacity" values="0.25;1;0.25" dur="4s" repeatCount="indefinite"/></circle>
        </svg>

        <!-- Subtle Ambient Laser Scan -->
        <div class="billboard-laser-scan"></div>

        <!-- Left Column: Bold Stacked Display + Interactive CTAs -->
        <div class="hero-copy-col">
            <div class="hero-eyebrow">
                <span class="pulse-beacon"></span>
                SAVRA WEALTH · {{ strtoupper($user->name) }}
            </div>

            <h1 class="hero-stacked-display">
                Lacak.<br>
                Kendalikan.<br>
                <span class="accent-word">Kembangkan.</span>
            </h1>

            <p class="hero-subtitle-lead">
                Pantau arus kas riil, batas aman belanja harian, dan pencatatan AI otomatis dalam satu kokpit finansial yang presisi.
            </p>

            <div class="hero-cta-row">
                <button type="button" class="btn btn-savra-teal d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#quickTransactionModal">
                    <i class="bi bi-play-fill fs-5" style="margin-left: -4px;"></i>
                    <span>Catat Cepat</span>
                </button>
                <a href="{{ route('user.ai.smart_recording') }}" class="btn-glass-pill">
                    <i class="bi bi-stars" style="color: #34D399;"></i>
                    <span>AI Smart Record</span>
                </a>
            </div>
        </div>

        <!-- Center Visual: Interactive 3D Parallax Wallet & Upright Gold Coins -->
        <div class="hero-visual-center">
            <div class="wealth-3d-stage hero-parallax-core">
                <div class="wealth-orbit-ring ring-1"></div>
                <div class="wealth-orbit-ring ring-2"></div>

                <div class="gold-coin-orbit coin-1" title="Aset Digital & Emas">
                    <div class="coin-3d-disc">
                        <span class="coin-currency">Rp</span>
                    </div>
                </div>
                <div class="gold-coin-orbit coin-2" title="Arus Kas Stabil">
                    <div class="coin-3d-disc">
                        <span class="coin-currency">Rp</span>
                    </div>
                </div>
                <div class="gold-coin-orbit coin-3" title="Pertumbuhan Tabungan">
                    <div class="coin-3d-disc">
                        <span class="coin-currency">Rp</span>
                    </div>
                </div>

                <div class="cash-bill-floating bill-1">
                    <div class="cash-bill-inner">
                        <span class="cash-symbol">SAVRA</span>
                        <span class="cash-val">100K</span>
                    </div>
                </div>

                <div class="wallet-3d-container leather-wallet-3d">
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
                        <div class="wallet-brand-emboss">SAVRA</div>
                    </div>
                </div>

                <div class="wealth-glow-base"></div>
            </div>
        </div>

        <!-- Right Floating Glass Sub-Card: Daily Safe-to-Spend Challenge -->
        <div class="hero-challenge-glass">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-bold text-white" style="font-size: 0.9rem;">Daily Safe-to-Spend</span>
                <span class="badge bg-{{ $safeSpend['badge_color'] }}-subtle text-{{ $safeSpend['badge_color'] }} rounded-pill px-2 py-1" style="font-size: 0.65rem;">
                    {{ ucfirst($safeSpend['health_status']) }}
                </span>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="challenge-icon-box">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div class="fw-bold text-white font-monospace" style="font-size: 1.05rem;">
                        Rp {{ number_format($safeSpend['daily_safe_limit'], 0, ',', '.') }}/hr
                    </div>
                    <small class="text-white-50 d-block" style="font-size: 0.72rem; line-height: 1.3;">
                        Batas belanja aman untuk {{ $safeSpend['days_remaining'] }} hari ke depan.
                    </small>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.72rem;">
                <span class="text-white-50">Kapasitas Kas Aman</span>
                <span class="fw-bold font-monospace" style="color: #6EE7B7;">{{ $safeHeadroomPct }}%</span>
            </div>
            <div class="progress progress-savra-sm mb-3">
                <div class="progress-bar" style="width: {{ $safeHeadroomPct }}%;"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3" style="font-size: 0.72rem;">
                <span class="text-white-50"><i class="bi bi-lock-fill text-teal me-1"></i>AES-256</span>
                <span class="text-white-50"><i class="bi bi-cpu-fill text-teal me-1"></i>AI Engine Optimal</span>
            </div>

            <a href="{{ route('user.safe_spend.index') }}" class="btn btn-savra-teal btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-2">
                <span>Analisis Batas Aman</span>
                <i class="bi bi-chevron-right" style="font-size: 0.75rem;"></i>
            </a>
        </div>

    </div>

    <!-- Quick Action Section Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h5 class="fw-bold text-white mb-0">Ringkasan Arus Kas Finansial</h5>
            <small class="text-white-50">Pantau performa saldo kas riil, arus masuk, arus keluar, dan batas aman harian Anda.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('user.ai.smart_recording') }}" class="btn-glass-pill py-1 px-3" style="font-size: 0.8rem;">
                <i class="bi bi-mic" style="color: #34D399;"></i> <span>AI Smart Recording</span>
            </a>
            <button class="btn btn-savra-teal btn-sm d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#quickTransactionModal">
                <i class="bi bi-plus-lg"></i> Tambah Transaksi
            </button>
        </div>
    </div>

    <!-- 4 Volumetric Showcase Cards -->
    <div class="dashboard-stats-grid mb-4">

        <!-- Card 1: Total Saldo Kas -->
        <div class="stat-card-v35 animate-fade-in-up delay-1">
            <div>
                <div class="stat-card-v35-header">
                    <span class="stat-card-v35-title">Total Saldo Kas</span>
                    <span class="stat-card-v35-badge badge-up">
                        <i class="bi bi-arrow-up-right"></i> +Kas Riil
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3 my-2">
                    <div class="showcase-visual-badge flex-shrink-0">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="min-width-0">
                        <div class="stat-card-v35-value mb-0" data-countup="{{ (int) $totalBalance }}" data-prefix="Rp ">
                            Rp {{ number_format($totalBalance, 0, ',', '.') }}
                        </div>
                        <small class="text-white-50 d-block text-nowrap" style="font-size: 0.72rem;">
                            Awal: Rp {{ number_format($user->initial_balance, 0, ',', '.') }}
                        </small>
                    </div>
                </div>
            </div>
            <a href="{{ route('user.transactions.index') }}" class="showcase-action-pill w-100 mt-2">
                <span>Riwayat Kas</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <!-- Card 2: Pemasukan Bulan Ini -->
        <div class="stat-card-v35 animate-fade-in-up delay-2">
            <div>
                <div class="stat-card-v35-header">
                    <span class="stat-card-v35-title">Pemasukan Bulan Ini</span>
                    <span class="stat-card-v35-badge badge-up">
                        <i class="bi bi-arrow-down-left"></i> Masuk
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3 my-2">
                    <div class="showcase-visual-badge flex-shrink-0">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="min-width-0">
                        <div class="stat-card-v35-value text-teal mb-0" data-countup="{{ (int) $totalIncomeMonth }}" data-prefix="Rp ">
                            Rp {{ number_format($totalIncomeMonth, 0, ',', '.') }}
                        </div>
                        <small class="text-white-50 d-block text-nowrap" style="font-size: 0.72rem;">
                            Periode {{ now()->translatedFormat('M Y') }}
                        </small>
                    </div>
                </div>
            </div>
            <a href="{{ route('user.transactions.income') }}" class="showcase-action-pill w-100 mt-2">
                <span>Lihat Pemasukan</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <!-- Card 3: Pengeluaran Bulan Ini -->
        <div class="stat-card-v35 animate-fade-in-up delay-3">
            <div>
                <div class="stat-card-v35-header">
                    <span class="stat-card-v35-title">Pengeluaran Bulan Ini</span>
                    <span class="stat-card-v35-badge badge-down">
                        <i class="bi bi-arrow-up-right"></i> Keluar
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3 my-2">
                    <div class="showcase-visual-badge flex-shrink-0" style="background: rgba(251, 113, 133, 0.14); border-color: rgba(251, 113, 133, 0.28); color: #FB7185; box-shadow: 0 0 18px rgba(251, 113, 133, 0.15);">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="min-width-0">
                        <div class="stat-card-v35-value mb-0" style="color: #FB7185;" data-countup="{{ (int) $totalExpenseMonth }}" data-prefix="Rp ">
                            Rp {{ number_format($totalExpenseMonth, 0, ',', '.') }}
                        </div>
                        <small class="text-white-50 d-block text-nowrap" style="font-size: 0.72rem;">
                            Bersih: Rp {{ number_format($netCashflowMonth, 0, ',', '.') }}
                        </small>
                    </div>
                </div>
            </div>
            <a href="{{ route('user.transactions.expense') }}" class="showcase-action-pill w-100 mt-2">
                <span>Lihat Pengeluaran</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <!-- Card 4: Daily Safe Limit -->
        <div class="stat-card-v35 animate-fade-in-up delay-4">
            <div>
                <div class="stat-card-v35-header">
                    <span class="stat-card-v35-title">Daily Safe Limit</span>
                    <span class="badge bg-{{ $safeSpend['badge_color'] }}-subtle text-{{ $safeSpend['badge_color'] }} rounded-pill px-2 py-1" style="font-size: 0.65rem;">
                        {{ ucfirst($safeSpend['health_status']) }}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3 my-2">
                    <div class="showcase-visual-badge flex-shrink-0" style="background: rgba(34, 211, 238, 0.14); border-color: rgba(34, 211, 238, 0.28); color: #22D3EE; box-shadow: 0 0 18px rgba(34, 211, 238, 0.15);">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <div class="min-width-0">
                        <div class="stat-card-v35-value mb-0" style="color: #6EE7B7;" data-countup="{{ (int) $safeSpend['daily_safe_limit'] }}" data-prefix="Rp " data-suffix="/hr">
                            Rp {{ number_format($safeSpend['daily_safe_limit'], 0, ',', '.') }}/hr
                        </div>
                        <small class="text-white-50 d-block text-nowrap" style="font-size: 0.72rem;">
                            Sisa {{ $safeSpend['days_remaining'] }} hari lagi
                        </small>
                    </div>
                </div>
            </div>
            <a href="{{ route('user.safe_spend.index') }}" class="showcase-action-pill w-100 mt-2">
                <span>Detail Batas Aman</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>

    </div>

    <!-- Charts Row: Trend Line & Category Doughnut -->
    <div class="row g-3 mb-4">
        
        <!-- 6 Months Arus Kas Trend Chart -->
        <div class="col-12 col-lg-8 animate-fade-in-up delay-2">
            <div class="savra-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-white">Tren Arus Kas (6 Bulan Terakhir)</h6>
                        <small class="text-muted">Perbandingan pemasukan, pengeluaran, dan tabungan bersih</small>
                    </div>
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(255, 255, 255, 0.08); color: #CBD5E1; border: 1px solid rgba(255, 255, 255, 0.14);">Data Historis</span>
                </div>
                <div style="height: 280px;">
                    <canvas id="cashflowTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Expense by Category Doughnut -->
        <div class="col-12 col-lg-4 animate-fade-in-up delay-3">
            <div class="savra-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold mb-0">Distribusi Pengeluaran</h6>
                        <small class="text-muted">Bulan {{ now()->translatedFormat('F Y') }}</small>
                    </div>
                </div>

                @if(count($categoryExpenses['amounts']) > 0)
                    <div class="position-relative flex-grow-1 d-flex align-items-center justify-content-center" style="max-height: 220px;">
                        <canvas id="categoryDoughnutChart"></canvas>
                    </div>
                    <div class="mt-3 overflow-auto" style="max-height: 120px;">
                        @foreach($categoryExpenses['raw']->take(4) as $cat)
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-white border-opacity-10" style="font-size: 0.825rem;">
                                <span><i class="bi {{ $cat->category_icon ?? 'bi-tag' }} me-1" style="color: {{ $cat->category_color ?: '#20B8A8' }};"></i> {{ $cat->category_name }}</span>
                                <span class="fw-semibold font-monospace">Rp {{ number_format($cat->total_amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center flex-grow-1 text-center py-4">
                        <i class="bi bi-pie-chart text-muted fs-1 mb-2"></i>
                        <p class="text-muted small mb-0">Belum ada transaksi pengeluaran bulan ini.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Bottom Row: Recent Transactions & Savings Goals -->
    <div class="row g-3">
        
        <!-- Recent Transactions -->
        <div class="col-12 col-lg-7 animate-fade-in-up delay-3">
            <div class="savra-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-white">Transaksi Terkini</h6>
                        <small class="text-white-50">Aktivitas keuangan terbaru yang tercatat di sistem</small>
                    </div>
                    <a href="{{ route('user.transactions.index') }}" class="btn btn-savra-outline btn-sm text-nowrap flex-shrink-0">
                        Lihat Semua
                    </a>
                </div>

                @if($recentTransactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table savra-table align-middle">
                            <thead>
                                <tr>
                                    <th>Kategori & Catatan</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $tx)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; background: {{ $tx->category->color ? $tx->category->color . '22' : 'rgba(32,184,168,0.15)' }}; color: {{ $tx->category->color ?: '#20B8A8' }};">
                                                    <i class="bi {{ $tx->category->icon ?? 'bi-tag' }} fs-6"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-white" style="font-size: 0.875rem;">{{ $tx->category->name ?? 'Umum' }}</div>
                                                    <small class="text-white-50">{{ Str::limit($tx->description ?: 'Tanpa keterangan', 32) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-white-50 small text-nowrap">
                                            {{ $tx->transaction_date->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="text-end font-monospace fw-bold text-nowrap">
                                            @if($tx->type === 'income')
                                                <span class="text-teal">+Rp {{ number_format($tx->amount, 0, ',', '.') }}</span>
                                            @else
                                                <span style="color: var(--savra-soft-coral);">-Rp {{ number_format($tx->amount, 0, ',', '.') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-receipt text-muted fs-1 mb-2"></i>
                        <p class="text-muted mb-0">Belum ada transaksi. Klik tombol "Catat Cepat" di atas untuk menambahkan!</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Savings Goals & Monthly Budgets Overview -->
        <div class="col-12 col-lg-5 animate-fade-in-up delay-4">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold mb-0 text-white">Target Tabungan Aktif</h6>
                            <small class="text-white-50">Pantau progres dana darurat & impian Anda</small>
                        </div>
                        <a href="{{ route('user.savings.index') }}" class="btn btn-savra-outline btn-sm text-nowrap flex-shrink-0">
                            Kelola
                        </a>
                    </div>

                    @forelse($savingsGoals as $goal)
                        <div class="mb-3 p-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255, 255, 255, 0.04);">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span class="fw-semibold text-white" style="font-size: 0.885rem;">{{ $goal->name }}</span>
                                <span class="badge rounded-pill fw-bold flex-shrink-0" style="background: rgba(32,184,168,0.15); color: #8CE6C0; border: 1px solid rgba(32,184,168,0.3);">
                                    {{ $goal->percentage }}%
                                </span>
                            </div>
                            <div class="progress progress-savra my-2">
                                <div class="progress-bar" style="width: {{ $goal->percentage }}%; background-color: {{ $goal->color ?: '#20B8A8' }};"></div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between gap-2 small text-white-50 font-monospace">
                                <span class="text-nowrap">Terkumpul: Rp {{ number_format($goal->current_amount, 0, ',', '.') }}</span>
                                <span class="text-nowrap">Target: Rp {{ number_format($goal->target_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-white-50">
                            <i class="bi bi-piggy-bank fs-2 mb-2 d-block"></i>
                            <p class="small mb-0">Belum ada target tabungan aktif. Buat target pertama Anda!</p>
                        </div>
                    @endforelse
                </div>

                <!-- Safe-to-Spend Health Highlight Box -->
                <div class="p-3 rounded-4 mt-3" style="background: rgba(10, 18, 15, 0.86); border: 1px solid rgba(52, 211, 153, 0.22); box-shadow: 0 6px 20px rgba(0,0,0,0.4);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-lightbulb-fill text-warning"></i>
                        <span class="fw-bold small text-white">Financial Intelligence Tip</span>
                    </div>
                    <p class="small text-white-50 mb-0">
                        {{ $safeSpend['health_message'] }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    <!-- Bottom Live Financial Telemetry Dock -->
    <div class="savra-telemetry-dock animate-fade-in-up delay-4">
        <div class="telemetry-metrics-row">
            <div class="telemetry-unit">
                <div class="telemetry-icon-dot"><i class="bi bi-wallet2"></i></div>
                <div>
                    <span class="telemetry-label">Saldo Riil</span>
                    <span class="telemetry-val">Rp {{ number_format($totalBalance, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="telemetry-unit">
                <div class="telemetry-icon-dot"><i class="bi bi-arrow-down-left"></i></div>
                <div>
                    <span class="telemetry-label">Kas Bersih</span>
                    <span class="telemetry-val" style="color: #6EE7B7;">Rp {{ number_format($netCashflowMonth, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="telemetry-unit">
                <div class="telemetry-icon-dot"><i class="bi bi-piggy-bank"></i></div>
                <div>
                    <span class="telemetry-label">Target Aktif</span>
                    <span class="telemetry-val">{{ $savingsGoals->count() }} Impian</span>
                </div>
            </div>
            <div class="telemetry-unit">
                <div class="telemetry-icon-dot"><i class="bi bi-activity"></i></div>
                <div>
                    <span class="telemetry-label">Status Aman</span>
                    <span class="telemetry-val" style="color: #34D399;">{{ ucfirst($safeSpend['health_status']) }}</span>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-savra-teal d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#quickTransactionModal">
            <span>Catat Transaksi</span>
            <i class="bi bi-chevron-right" style="font-size: 0.78rem;"></i>
        </button>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Cashflow Trend Line Chart
    const trendCtx = document.getElementById('cashflowTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($trendData['labels']) !!},
            datasets: [
                {
                    label: 'Pemasukan',
                    data: {!! json_encode($trendData['income']) !!},
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    pointBackgroundColor: '#34D399',
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode($trendData['expense']) !!},
                    borderColor: '#FB7185',
                    backgroundColor: 'rgba(251, 113, 133, 0.06)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointBackgroundColor: '#FB7185',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: { 
                        boxWidth: 12,
                        boxHeight: 12,
                        borderRadius: 4,
                        useBorderRadius: true,
                        font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600', size: 12 } 
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(10, 17, 15, 0.96)',
                    borderColor: 'rgba(52, 211, 153, 0.35)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 12,
                    titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 13 },
                    bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                    callbacks: {
                        label: function(ctx) {
                            return ' ' + ctx.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(val) {
                            return 'Rp ' + (val >= 1000000 ? (val / 1000000) + 'jt' : (val >= 1000 ? (val/1000) + 'rb' : val));
                        },
                        font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 }
                    },
                    grid: { color: 'rgba(255, 255, 255, 0.06)', borderDash: [4, 4] },
                    border: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '500' } },
                    border: { display: false }
                }
            }
        }
    });

    // Category Doughnut Chart
    @if(count($categoryExpenses['amounts']) > 0)
    const doughnutCtx = document.getElementById('categoryDoughnutChart').getContext('2d');
    new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryExpenses['labels']) !!},
            datasets: [{
                data: {!! json_encode($categoryExpenses['amounts']) !!},
                backgroundColor: {!! json_encode($categoryExpenses['colors']) !!},
                borderWidth: 2,
                borderColor: 'rgba(13, 23, 38, 0.9)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return ctx.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw);
                        }
                    }
                }
            }
        }
    });
    @endif
</script>
@endpush
