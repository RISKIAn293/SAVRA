<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAVRA') — Smart Finance Management</title>
    
    <!-- Google Fonts: Outfit (Modern Fintech Display) + Plus Jakarta Sans (Body) + JetBrains Mono (Numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script>
        if (typeof Chart !== 'undefined') {
            Chart.defaults.color = '#94A3B8';
            Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.08)';
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        }
    </script>
    
    <!-- SAVRA Master Design System -->
    <link rel="stylesheet" href="{{ asset('css/savra.css') }}">
    
    @stack('styles')
</head>
<body>

    <!-- ========================================================
         LIVING BACKGROUND ENGINE (FROM INVENTARIS.ORG - SAVRA PALETTE)
         ======================================================== -->
    <div class="living-bg"></div>
    <div class="living-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div class="data-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- ========================================================
         APP COCKPIT WRAPPER (ADAPTED FROM INVENTARIS.ORG)
         ======================================================== -->
    <div class="app-wrapper">
        
        <!-- FLOATING SIDEBAR (GLASSY SIDEBAR V5 - TIKTOK: glassy sidebar.mp4) -->
        <aside class="savra-sidebar-wrapper sidebar" id="savraSidebar">
            <div class="savra-sidebar">
            
            <!-- Brand Logo Pill & Collapse Button (Glassy SideBar V5) -->
            <div class="sidebar-header-pill">
                <a href="{{ auth()->user()->isUser() ? route('user.dashboard') : (auth()->user()->isAdmin() ? route('admin.dashboard') : route('developer.dashboard')) }}" class="sidebar-brand-pill">
                    <div class="sidebar-brand-logo">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-white" style="letter-spacing: -0.02em;">SAVRA</h5>
                        <span style="font-size: 0.65rem; font-weight: 700; color: #8CE6C0; letter-spacing: 0.08em; text-transform: uppercase;">
                            @if(auth()->user()->isDeveloper())
                                SYSTEM DEV
                            @elseif(auth()->user()->isAdmin())
                                ADMIN CENTER
                            @else
                                SMART WEALTH
                            @endif
                        </span>
                    </div>
                </a>
                <button type="button" class="sidebar-collapse-btn" onclick="toggleSidebar()" title="Tutup / Collapse Sidebar">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>

            <!-- ⌘K Search Capsule Input (Glassy SideBar V5) -->
            <div class="sidebar-search-capsule">
                <i class="bi bi-search text-white-50" style="font-size: 0.85rem;"></i>
                <input type="text" placeholder="Search..." onkeydown="handleGlobalSearch(event)" id="sidebarSearchInput">
                <kbd class="cmd-badge">⌘K</kbd>
            </div>

            <!-- Navigation Links according to User Role -->
            <ul class="savra-nav-list">
                
                @if(auth()->user()->isUser())
                    <li class="savra-nav-category">MENU UTAMA</li>
                    <!-- PENGGUNA MENU -->
                    <li class="savra-nav-item">
                        <a href="{{ route('user.dashboard') }}" class="savra-nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2"></i>
                            <span>Personal Dashboard</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.transactions.income') }}" class="savra-nav-link {{ request()->routeIs('user.transactions.income') ? 'active' : '' }}">
                            <i class="bi bi-arrow-down-left-circle text-teal"></i>
                            <span>Pemasukan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.transactions.expense') }}" class="savra-nav-link {{ request()->routeIs('user.transactions.expense') ? 'active' : '' }}">
                            <i class="bi bi-arrow-up-right-circle text-danger"></i>
                            <span>Pengeluaran</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.transactions.index') }}" class="savra-nav-link {{ request()->routeIs('user.transactions.index') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Transaksi</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.categories.index') }}" class="savra-nav-link {{ request()->routeIs('user.categories.index') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.budgets.index') }}" class="savra-nav-link {{ request()->routeIs('user.budgets.index') ? 'active' : '' }}">
                            <i class="bi bi-pie-chart"></i>
                            <span>Anggaran Bulanan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.safe_spend.index') }}" class="savra-nav-link {{ request()->routeIs('user.safe_spend.index') ? 'active' : '' }}">
                            <i class="bi bi-shield-check text-teal"></i>
                            <span>Daily Safe-to-Spend</span>
                            <span class="badge badge-indicator bg-success">Aman</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.savings.index') }}" class="savra-nav-link {{ request()->routeIs('user.savings.index') ? 'active' : '' }}">
                            <i class="bi bi-piggy-bank"></i>
                            <span>Target Tabungan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.spending_intelligence.index') }}" class="savra-nav-link {{ request()->routeIs('user.spending_intelligence.index') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Spending Intelligence</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.simulator.index') }}" class="savra-nav-link {{ request()->routeIs('user.simulator.index') ? 'active' : '' }}">
                            <i class="bi bi-calculator"></i>
                            <span>What-If Simulator</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.forecast.index') }}" class="savra-nav-link {{ request()->routeIs('user.forecast.index') ? 'active' : '' }}">
                            <i class="bi bi-compass"></i>
                            <span>Financial Forecast</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.ai.smart_recording') }}" class="savra-nav-link {{ request()->routeIs('user.ai.smart_recording*') ? 'active' : '' }}">
                            <i class="bi bi-mic text-teal"></i>
                            <span>AI Smart Recording</span>
                            <span class="badge badge-indicator bg-primary">AI</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.ai.assistant') }}" class="savra-nav-link {{ request()->routeIs('user.ai.assistant*') ? 'active' : '' }}">
                            <i class="bi bi-robot text-teal"></i>
                            <span>AI Finance Assistant</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.calendar.index') }}" class="savra-nav-link {{ request()->routeIs('user.calendar.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar3"></i>
                            <span>Kalender Keuangan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.reports.index') }}" class="savra-nav-link {{ request()->routeIs('user.reports.index') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.support.index') }}" class="savra-nav-link {{ request()->routeIs('user.support.index') ? 'active' : '' }}">
                            <i class="bi bi-question-circle"></i>
                            <span>Pusat Bantuan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('user.profile.index') }}" class="savra-nav-link {{ request()->routeIs('user.profile.index') ? 'active' : '' }}">
                            <i class="bi bi-person-gear"></i>
                            <span>Pengaturan Profil</span>
                        </a>
                    </li>

                @elseif(auth()->user()->isAdmin())
                    <li class="savra-nav-category">ADMIN PANEL</li>
                    <!-- ADMIN MENU -->
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="savra-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>Admin Dashboard</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.users.index') }}" class="savra-nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Kelola Pengguna</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.categories.index') }}" class="savra-nav-link {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori Default</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.announcements.index') }}" class="savra-nav-link {{ request()->routeIs('admin.announcements.index') ? 'active' : '' }}">
                            <i class="bi bi-megaphone"></i>
                            <span>Pengumuman Sistem</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.support.index') }}" class="savra-nav-link {{ request()->routeIs('admin.support.index') ? 'active' : '' }}">
                            <i class="bi bi-headset"></i>
                            <span>Pusat Tiket Bantuan</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.reports.index') }}" class="savra-nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart-line"></i>
                            <span>Laporan Agregat</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('admin.audit.index') }}" class="savra-nav-link {{ request()->routeIs('admin.audit.index') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span>Audit Log Operasional</span>
                        </a>
                    </li>

                @elseif(auth()->user()->isDeveloper())
                    <li class="savra-nav-category">SYSTEM CONTROL</li>
                    <!-- DEVELOPER MENU -->
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.dashboard') }}" class="savra-nav-link {{ request()->routeIs('developer.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-cpu"></i>
                            <span>System Overview</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.server.index') }}" class="savra-nav-link {{ request()->routeIs('developer.server.index') ? 'active' : '' }}">
                            <i class="bi bi-hdd-network"></i>
                            <span>Server Monitoring</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.database.index') }}" class="savra-nav-link {{ request()->routeIs('developer.database.index') ? 'active' : '' }}">
                            <i class="bi bi-database"></i>
                            <span>Database Monitoring</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.api.index') }}" class="savra-nav-link {{ request()->routeIs('developer.api.index') ? 'active' : '' }}">
                            <i class="bi bi-braces"></i>
                            <span>API Management</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.ai.config') }}" class="savra-nav-link {{ request()->routeIs('developer.ai.config') ? 'active' : '' }}">
                            <i class="bi bi-sliders"></i>
                            <span>AI Configuration</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.ai.performance') }}" class="savra-nav-link {{ request()->routeIs('developer.ai.performance') ? 'active' : '' }}">
                            <i class="bi bi-activity"></i>
                            <span>AI Performance</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.logs.index') }}" class="savra-nav-link {{ request()->routeIs('developer.logs.index') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-code"></i>
                            <span>Application Logs</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.security.index') }}" class="savra-nav-link {{ request()->routeIs('developer.security.index') ? 'active' : '' }}">
                            <i class="bi bi-shield-lock"></i>
                            <span>Security Monitoring</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.backup.index') }}" class="savra-nav-link {{ request()->routeIs('developer.backup.index') ? 'active' : '' }}">
                            <i class="bi bi-cloud-arrow-down"></i>
                            <span>Backup & Recovery</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.config.index') }}" class="savra-nav-link {{ request()->routeIs('developer.config.index') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i>
                            <span>System Configuration</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.features.index') }}" class="savra-nav-link {{ request()->routeIs('developer.features.index') ? 'active' : '' }}">
                            <i class="bi bi-toggle-on"></i>
                            <span>Feature Management</span>
                        </a>
                    </li>
                    <li class="savra-nav-item">
                        <a href="{{ route('developer.audit.index') }}" class="savra-nav-link {{ request()->routeIs('developer.audit.index') ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i>
                            <span>Audit Trail</span>
                        </a>
                    </li>
                @endif

            </ul>

            <!-- Night Mode Slider Switch (Glassy SideBar V5) -->
            <div class="savra-theme-slider-container">
                <div class="theme-slider-label">
                    <i class="bi bi-moon-stars-fill text-teal"></i>
                    <span>Night Mode</span>
                </div>
                <div class="savra-theme-slider" onclick="toggleDarkModeVisual(this)" title="Toggle Tema Tampilan">
                    <div class="theme-slider-knob">
                        <i class="bi bi-moon-fill"></i>
                    </div>
                </div>
            </div>

            <!-- Bottom User Profile Capsule Card (Obsidian Telemetry Dock Style) -->
            <div class="sidebar-bottom-user-card">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="sidebar-user-avatar-wrap flex-shrink-0">
                        <div class="avatar-pill" style="width: 36px; height: 36px; font-size: 0.85rem; background: linear-gradient(135deg, #059669 0%, #34D399 100%); color: #FFFFFF; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 14px rgba(16, 185, 129, 0.35);">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="user-status-beacon-pulse"></span>
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-truncate fw-bold text-white" style="font-size: 0.82rem; line-height: 1.2;">{{ auth()->user()->name }}</div>
                        <small class="text-truncate d-flex align-items-center gap-1" style="font-size: 0.68rem; color: #34D399;">
                            <span>Connected</span>
                            <span class="text-white-50">·</span>
                            <span class="text-white-50 text-truncate">{{ auth()->user()->email }}</span>
                        </small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="sidebar-chevron-btn" title="Keluar / Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>

        </div>
    </aside>

    <!-- ========================================================
         MAIN CONTENT AREA (FLOATING COCKPIT)
         ======================================================== -->
    <main class="savra-main-wrapper main-content" id="savraMainContent">
        
        <!-- Top Navbar -->
        <header class="savra-topbar">
            
            <div class="d-flex align-items-center gap-3 savra-topbar-left">
                <button class="btn btn-sm rounded-3 px-2 py-1 text-white" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s ease;" onclick="toggleSidebar()" title="Minimize / Expand Sidebar" id="topbarSidebarToggle">
                    <i class="bi bi-layout-sidebar-inset fs-5"></i>
                </button>
                <div class="savra-topbar-heading">
                    <h5 class="mb-0 fw-bold text-white">@yield('page_title', 'Overview')</h5>
                    <small class="text-white-50 d-none d-sm-inline">
                        <i class="bi bi-calendar-event me-1 text-teal"></i> {{ now()->translatedFormat('l, d F Y') }}
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 savra-topbar-right">
                
                <!-- Modern Aesthetic Search Capsule -->
                <div class="savra-topbar-search d-none d-md-flex" title="Cari cepat (Tekan ⌘K atau Ctrl+K)">
                    <div class="search-icon-wrap">
                        <i class="bi bi-search"></i>
                    </div>
                    <input type="text" 
                           placeholder="Cari transaksi..." 
                           id="globalSearchInput" 
                           autocomplete="off"
                           spellcheck="false"
                           onkeydown="handleGlobalSearch(event)">
                    <div class="search-kbd-capsule">
                        <kbd>⌘K</kbd>
                    </div>
                </div>

                <!-- Theme Quick Toggle Button -->
                <button type="button" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(255,255,255,0.06);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.14);transition:all 0.2s ease;" onclick="toggleDarkModeVisual(this)" title="Ganti Mode Tampilan (Night / Cyber)" id="topbarThemeToggleBtn">
                    <i class="bi bi-moon-stars-fill" id="topbarThemeIcon" style="font-size:1rem;color:#20B8A8;"></i>
                </button>

                <!-- Quick Action Modal Trigger for Users -->
                @if(auth()->user()->isUser())
                    <button class="btn rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px;height:38px;background:rgba(255,255,255,0.06);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.14);color:#8CE6C0;" title="Notifikasi">
                        <i class="bi bi-bell" style="font-size:1rem;"></i>
                    </button>
                    <button type="button" class="btn btn-savra-teal btn-sm d-flex align-items-center gap-1 shadow-sm flex-shrink-0" data-bs-toggle="modal" data-bs-target="#quickTransactionModal">
                        <i class="bi bi-plus-lg"></i>
                        <span class="d-none d-xl-inline">Catat Cepat</span>
                    </button>
                @endif

                <!-- User Dropdown Menu -->
                <div class="dropdown flex-shrink-0">
                    <button class="btn rounded-pill px-2 py-1 border border-white border-opacity-10 d-flex align-items-center gap-2" style="background: rgba(255,255,255,0.06); color: #fff; max-width: 170px;" type="button" data-bs-toggle="dropdown">
                        <div class="avatar-pill flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.75rem; background: linear-gradient(135deg, #20B8A8 0%, #8CE6C0 100%); color: #0A1220; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="fw-semibold small d-none d-md-inline text-white text-truncate" style="max-width: 90px;">{{ auth()->user()->name }}</span>
                        <i class="bi bi-chevron-down small text-white-50 flex-shrink-0"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 rounded-4 p-2 mt-2" style="min-width: 210px; background: rgba(13, 23, 38, 0.94); backdrop-filter: blur(24px) saturate(190%); -webkit-backdrop-filter: blur(24px) saturate(190%); border: 1px solid rgba(255, 255, 255, 0.14) !important; box-shadow: 0 20px 45px -5px rgba(0, 0, 0, 0.75);">
                        <li class="px-2 py-1">
                            <span class="fw-bold d-block text-truncate text-white">{{ auth()->user()->name }}</span>
                            <small class="text-white-50">{{ auth()->user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider my-2 border-white border-opacity-10"></li>
                        @if(auth()->user()->isUser())
                            <li><a class="dropdown-item rounded-3 py-1" href="{{ route('user.profile.index') }}"><i class="bi bi-person me-2 text-teal"></i> Pengaturan Profil</a></li>
                            <li><a class="dropdown-item rounded-3 py-1" href="{{ route('user.safe_spend.index') }}"><i class="bi bi-shield-check me-2 text-teal"></i> Safe-to-Spend</a></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3 py-1 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </header>

        <!-- Global Flash Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-savra mb-4 d-flex align-items-center justify-content-between shadow-sm" role="alert" style="background: rgba(32,184,168,0.08); backdrop-filter: blur(12px); border-left: 4px solid #20B8A8; border-top: 1px solid rgba(32,184,168,0.3); border-right: 1px solid rgba(32,184,168,0.3); border-bottom: 1px solid rgba(32,184,168,0.3);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-savra mb-4 d-flex align-items-center justify-content-between shadow-sm" role="alert" style="background: rgba(242,120,134,0.08); backdrop-filter: blur(12px); border-left: 4px solid #F27886; border-top: 1px solid rgba(242,120,134,0.3); border-right: 1px solid rgba(242,120,134,0.3); border-bottom: 1px solid rgba(242,120,134,0.3);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Main View Injected Content -->
        @yield('content')

    </main>
</div>

    <!-- ========================================================
         MOBILE BOTTOM FLOATING NOTCH BAR (NAVIGATION TABS V10 - TIKTOK: UI UX TOMBOL MOBILE DAN WEB.mp4)
         Floating curved island with elevated center action button
         ======================================================== -->
    <nav class="savra-mobile-notch-bar">
        @if(auth()->user()->isUser())
            <a href="{{ route('user.dashboard') }}" class="mobile-notch-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('user.transactions.index') }}" class="mobile-notch-item {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Transaksi</span>
            </a>

            <!-- Elevated Center Action Button in the Notch Dip -->
            <div class="mobile-notch-center-action">
                <button type="button" class="mobile-notch-action-btn" data-bs-toggle="modal" data-bs-target="#quickTransactionModal" title="Catat Transaksi Cepat">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>

            <a href="{{ route('user.ai.smart_recording') }}" class="mobile-notch-item {{ request()->routeIs('user.ai.*') ? 'active' : '' }}">
                <i class="bi bi-robot"></i>
                <span>AI Voice</span>
            </a>
            <a href="{{ route('user.safe_spend.index') }}" class="mobile-notch-item {{ request()->routeIs('user.safe_spend.index') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i>
                <span>Safe</span>
            </a>
        @elseif(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="mobile-notch-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="mobile-notch-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
            <div class="mobile-notch-center-action">
                <a href="{{ route('admin.announcements.index') }}" class="mobile-notch-action-btn" title="Pengumuman">
                    <i class="bi bi-megaphone-fill"></i>
                </a>
            </div>
            <a href="{{ route('admin.support.index') }}" class="mobile-notch-item {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
                <i class="bi bi-headset"></i>
                <span>Tiket</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="mobile-notch-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Laporan</span>
            </a>
        @else
            <a href="{{ route('developer.dashboard') }}" class="mobile-notch-item {{ request()->routeIs('developer.dashboard') ? 'active' : '' }}">
                <i class="bi bi-cpu"></i>
                <span>System</span>
            </a>
            <a href="{{ route('developer.server.index') }}" class="mobile-notch-item {{ request()->routeIs('developer.server.*') ? 'active' : '' }}">
                <i class="bi bi-hdd-network"></i>
                <span>Server</span>
            </a>
            <div class="mobile-notch-center-action">
                <a href="{{ route('developer.ai.performance') }}" class="mobile-notch-action-btn" title="AI Monitor">
                    <i class="bi bi-activity"></i>
                </a>
            </div>
            <a href="{{ route('developer.logs.index') }}" class="mobile-notch-item {{ request()->routeIs('developer.logs.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-code"></i>
                <span>Logs</span>
            </a>
            <a href="{{ route('developer.database.index') }}" class="mobile-notch-item {{ request()->routeIs('developer.database.*') ? 'active' : '' }}">
                <i class="bi bi-database"></i>
                <span>DB</span>
            </a>
        @endif
    </nav>

    <!-- Quick Transaction Modal for Users -->
    @if(auth()->user()->isUser())
    <div class="modal fade" id="quickTransactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="background: rgba(13, 23, 38, 0.94); backdrop-filter: blur(28px) saturate(190%); -webkit-backdrop-filter: blur(28px) saturate(190%); border: 1px solid rgba(32, 184, 168, 0.35) !important; border-radius: 1.75rem; box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.85), inset 0 1px 1px rgba(255,255,255,0.18);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-plus-circle text-teal me-2"></i>Catat Transaksi Cepat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.transactions.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        
                        <div class="d-flex gap-2 mb-3">
                            <input type="radio" class="btn-check" name="type" id="quickExpense" value="expense" checked onchange="toggleCategoryFilter(this.value)">
                            <label class="btn btn-outline-danger w-50 rounded-3 fw-semibold" for="quickExpense">
                                <i class="bi bi-arrow-up-right-circle me-1"></i> Pengeluaran
                            </label>

                            <input type="radio" class="btn-check" name="type" id="quickIncome" value="income" onchange="toggleCategoryFilter(this.value)">
                            <label class="btn btn-outline-success w-50 rounded-3 fw-semibold" for="quickIncome">
                                <i class="bi bi-arrow-down-left-circle me-1"></i> Pemasukan
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nominal (Rp)</label>
                            <input type="number" step="any" min="1" name="amount" class="form-control" required placeholder="Contoh: 50000">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="category_id" id="quickCategorySelect" class="form-select" required>
                                @foreach(\App\Models\Category::availableFor(auth()->id())->orderBy('type')->orderBy('name')->get() as $cat)
                                    <option value="{{ $cat->id }}" data-type="{{ $cat->type }}">{{ $cat->name }} ({{ ucfirst($cat->type) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Transaksi</label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi / Catatan (Opsional)</label>
                            <input type="text" name="description" class="form-control" placeholder="Contoh: Makan siang soto">
                        </div>

                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-savra-teal">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @stack('modals')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Desktop Sidebar Collapse & Mobile Offcanvas Toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('savraSidebar');
            if (!sidebar) return;

            if (window.innerWidth < 992) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                document.body.classList.toggle('sidebar-collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('savra_sidebar_collapsed', isCollapsed ? '1' : '0');
                
                // Trigger dynamic resize event for Charts and responsive grid
                setTimeout(() => {
                    window.dispatchEvent(new Event('resize'));
                }, 350);
            }
        }

        // Night Mode & Cyber Theme Toggle
        function toggleDarkModeVisual(sliderEl) {
            const isCyber = document.body.classList.toggle('theme-cyber');
            localStorage.setItem('savra_theme', isCyber ? 'cyber' : 'obsidian');
            updateThemeUI(isCyber);
        }

        function updateThemeUI(isCyber) {
            const knob = document.querySelector('.theme-slider-knob');
            const label = document.querySelector('.theme-slider-label span');
            const slider = document.querySelector('.savra-theme-slider');
            const topbarIcon = document.getElementById('topbarThemeIcon');

            if (topbarIcon) {
                if (isCyber) {
                    topbarIcon.className = 'bi bi-sun-fill';
                    topbarIcon.style.color = '#F59E0B';
                } else {
                    topbarIcon.className = 'bi bi-moon-stars-fill';
                    topbarIcon.style.color = '#20B8A8';
                }
            }

            if (!knob) return;

            if (isCyber) {
                knob.style.left = '2px';
                knob.innerHTML = '<i class="bi bi-sun-fill" style="font-size: 0.6rem; color: #F59E0B;"></i>';
                if (label) label.innerText = 'Cyber Mode';
                if (slider) slider.style.background = 'rgba(245, 158, 11, 0.25)';
            } else {
                knob.style.left = '20px';
                knob.innerHTML = '<i class="bi bi-moon-fill" style="font-size: 0.6rem; color: #20B8A8;"></i>';
                if (label) label.innerText = 'Night Mode';
                if (slider) slider.style.background = 'rgba(32, 184, 168, 0.25)';
            }
        }

        // Restore State on Load
        document.addEventListener('DOMContentLoaded', function() {
            // Restore Sidebar Collapsed State
            if (window.innerWidth >= 992 && localStorage.getItem('savra_sidebar_collapsed') === '1') {
                const sidebar = document.getElementById('savraSidebar');
                if (sidebar) {
                    sidebar.classList.add('collapsed');
                    document.body.classList.add('sidebar-collapsed');
                }
            }

            // Restore Theme State
            const savedTheme = localStorage.getItem('savra_theme');
            if (savedTheme === 'cyber') {
                document.body.classList.add('theme-cyber');
                updateThemeUI(true);
            } else {
                updateThemeUI(false);
            }
        });

        // Global ⌘K / Ctrl+K Shortcut Handler
        document.addEventListener('keydown', function(e) {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.getElementById('sidebarSearchInput') || document.getElementById('globalSearchInput');
                if (searchInput) searchInput.focus();
            }
        });

        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('savraSidebar');
            const toggleBtn = e.target.closest('button[onclick="toggleSidebar()"]');
            if (sidebar && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !toggleBtn) {
                sidebar.classList.remove('show');
            }
        });

        // Global Modal Auto-Hoist (Ensures modals escape any local CSS stacking context or overflow trapping)
        document.addEventListener('show.bs.modal', function(event) {
            const modal = event.target;
            if (modal && modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
        });

        function handleGlobalSearch(e) {
            if (e.key === 'Enter') {
                const query = e.target.value.trim();
                if (query.length > 0) {
                    @if(auth()->user()->isAdmin())
                        window.location.href = "{{ route('admin.users.index') }}?search=" + encodeURIComponent(query);
                    @elseif(auth()->user()->isDeveloper())
                        window.location.href = "{{ route('developer.logs.index') }}?search=" + encodeURIComponent(query);
                    @else
                        window.location.href = "{{ route('user.transactions.index') }}?search=" + encodeURIComponent(query);
                    @endif
                }
            }
        }

        function toggleCategoryFilter(type) {
            const select = document.getElementById('quickCategorySelect');
            if (!select) return;
            const options = select.querySelectorAll('option');
            let firstSelected = false;
            options.forEach(opt => {
                if (opt.getAttribute('data-type') === type) {
                    opt.style.display = '';
                    if (!firstSelected) {
                        opt.selected = true;
                        firstSelected = true;
                    }
                } else {
                    opt.style.display = 'none';
                }
            });
        }

        // Initialize Quick Category Filter & Interactive Glass Animations
        document.addEventListener('DOMContentLoaded', function() {
            toggleCategoryFilter('expense');
            const quickModal = document.getElementById('quickTransactionModal');
            if (quickModal) {
                quickModal.addEventListener('show.bs.modal', function() {
                    const selectedType = document.querySelector('input[name="type"]:checked')?.value || 'expense';
                    toggleCategoryFilter(selectedType);
                });
            }

            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduceMotion) return;

            // 1. Cursor Specular Spotlight Tracking on Obsidian Glass Surfaces
            const spotlightSelector = '.savra-card, .stat-card-v35, .hero-obsidian-stage, .hero-challenge-glass';
            document.querySelectorAll(spotlightSelector).forEach((el) => {
                let rafId = null;
                el.addEventListener('pointermove', (e) => {
                    if (rafId) return;
                    rafId = requestAnimationFrame(() => {
                        const rect = el.getBoundingClientRect();
                        el.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                        el.style.setProperty('--my', (e.clientY - rect.top) + 'px');
                        rafId = null;
                    });
                });
            });

            // 2. Interactive 3D Hero Parallax Core
            const heroStage = document.querySelector('.hero-obsidian-stage');
            const parallaxCore = document.querySelector('.hero-parallax-core');
            if (heroStage && parallaxCore) {
                heroStage.addEventListener('pointermove', (e) => {
                    const rect = heroStage.getBoundingClientRect();
                    const nx = ((e.clientX - rect.left) / rect.width) - 0.5;
                    const ny = ((e.clientY - rect.top) / rect.height) - 0.5;
                    parallaxCore.style.transform = `perspective(900px) rotateY(${(nx * 14).toFixed(2)}deg) rotateX(${(-ny * 10).toFixed(2)}deg) translate3d(${(nx * 10).toFixed(1)}px, ${(ny * 8).toFixed(1)}px, 0)`;
                });
                heroStage.addEventListener('pointerleave', () => {
                    parallaxCore.style.transform = 'perspective(900px) rotateY(0deg) rotateX(0deg) translate3d(0, 0, 0)';
                });
            }

            // 3. Smooth Tabular Count-Up for Monetary Figures
            document.querySelectorAll('[data-countup]').forEach((el) => {
                const target = Number(el.getAttribute('data-countup'));
                if (!Number.isFinite(target) || target === 0) return;
                const sign = target < 0 ? '-' : '';
                const absTarget = Math.abs(target);
                const prefix = el.getAttribute('data-prefix') ?? 'Rp ';
                const suffix = el.getAttribute('data-suffix') ?? '';
                const duration = 780;
                const start = performance.now();

                function tick(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.round(absTarget * eased);
                    el.textContent = sign + prefix + new Intl.NumberFormat('id-ID').format(current) + suffix;
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = sign + prefix + new Intl.NumberFormat('id-ID').format(absTarget) + suffix;
                    }
                }
                requestAnimationFrame(tick);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
