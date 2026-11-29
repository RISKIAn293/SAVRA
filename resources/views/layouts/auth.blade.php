<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') — SAVRA Smart Finance</title>
    
    <!-- Google Fonts: Outfit (Fintech Display) + Plus Jakarta Sans (Body) + JetBrains Mono (Numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('css/savra.css') }}">
    
    <style>
        /* =======================================================
           SAVRA AUTH STYLESHEET - WORLD-CLASS FINTECH UI/UX
           Harmonized Cosmic Obsidian + Cyber Emerald/Teal Glass
           ======================================================= */
        :root {
            --savra-heading-font: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --savra-body-font:    'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --savra-mono-font:    'JetBrains Mono', monospace;

            --savra-teal:         #20B8A8;
            --savra-mint:         #8CE6C0;
            --savra-cyan:         #22D3EE;
            --savra-emerald:      #10B981;
            --savra-coral:        #FB7185;
            --savra-gold:         #F59E0B;
        }

        body.auth-body {
            background-color: #040706;
            color: #E2EAF2;
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--savra-body-font);
            position: relative;
            padding: 1.5rem 0;
        }

        /* Living Ambient Glow & Orbs */
        .auth-ambient-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            background: radial-gradient(circle 650px at var(--mouse-x, 50vw) var(--mouse-y, 50vh), rgba(16, 185, 129, 0.11) 0%, transparent 70%);
        }

        .auth-living-orbs {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .auth-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.45;
            animation: orbFloat 18s ease-in-out infinite alternate;
        }
        .auth-orb-1 {
            width: 45vw; height: 45vw;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.28) 0%, transparent 70%);
            top: -15%; left: -10%;
        }
        .auth-orb-2 {
            width: 50vw; height: 50vw;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.22) 0%, transparent 70%);
            bottom: -20%; right: -15%;
            animation-delay: -6s;
        }
        .auth-orb-3 {
            width: 35vw; height: 35vw;
            background: radial-gradient(circle, rgba(32, 184, 168, 0.2) 0%, transparent 70%);
            top: 40%; left: 45%;
            animation-delay: -12s;
        }
        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(5vw, -6vh) scale(1.12); }
        }

        /* =======================================================
           UNIFIED DUAL-COCKPIT AUTH CARD (Mastered from inventaris.org)
           ======================================================= */
        .auth-master-wrapper {
            max-width: 1050px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .auth-cockpit-card {
            display: flex;
            background: linear-gradient(155deg, rgba(14, 24, 21, 0.86) 0%, rgba(5, 9, 8, 0.94) 100%);
            backdrop-filter: blur(32px) saturate(210%);
            -webkit-backdrop-filter: blur(32px) saturate(210%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 35px 80px -15px rgba(0, 0, 0, 0.85),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2),
                        0 0 0 1px rgba(255, 255, 255, 0.04);
            position: relative;
            min-height: 620px;
        }

        /* Left Side: Rock-Solid Static Login Form */
        .auth-left-form {
            flex: 1.05;
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: rgba(6, 12, 10, 0.55);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            z-index: 10;
            transform: none !important;
        }

        /* Right Side: Interactive Animated Money & Wealth Stage */
        .auth-right-showcase {
            flex: 1.15;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 70% 30%, rgba(32, 184, 168, 0.12) 0%, rgba(10, 18, 32, 0.6) 80%);
            z-index: 10;
        }

        /* Typography & Headings in Outfit */
        .auth-brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 1.25rem;
        }
        .auth-brand-logo {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #10B981 0%, #20B8A8 50%, #22D3EE 100%);
            display: flex; align-items: center; justify-content: center;
            color: #0A1220; font-size: 1.2rem;
            box-shadow: 0 4px 18px rgba(32, 184, 168, 0.45);
        }

        .auth-title {
            font-family: var(--savra-heading-font);
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #FFFFFF;
            margin-bottom: 0.35rem;
            line-height: 1.15;
        }

        .auth-subtitle {
            color: #94A3B8;
            font-size: 0.92rem;
            line-height: 1.5;
            margin-bottom: 1.4rem;
        }

        /* Typewriter Promo Bar (Mastered from inventaris.org) */
        .auth-ticker-bar {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.45rem 1rem;
            border-radius: 99px;
            background: rgba(32, 184, 168, 0.08);
            border: 1px solid rgba(32, 184, 168, 0.28);
            margin-bottom: 1.5rem;
            max-width: 100%;
        }
        .auth-ticker-text {
            color: #8CE6C0;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            white-space: nowrap;
            overflow: hidden;
            border-right: 2px solid #22D3EE;
            animation: blinkCursor 0.75s step-end infinite;
        }
        @keyframes blinkCursor { 50% { border-color: transparent; } }

        /* Quick Demo Role Switcher Chips */
        .role-switch-container {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .role-chip {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #CBD5E1;
            padding: 0.4rem 0.85rem;
            border-radius: 50rem;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .role-chip:hover {
            background: rgba(32, 184, 168, 0.14);
            border-color: rgba(32, 184, 168, 0.45);
            color: #8CE6C0;
            transform: translateY(-1px);
        }
        .role-chip.active {
            background: linear-gradient(135deg, #10B981 0%, #20B8A8 100%);
            border-color: transparent;
            color: #0A1220;
            font-weight: 700;
            box-shadow: 0 4px 16px rgba(32, 184, 168, 0.45);
        }

        /* Glass Form Inputs */
        .auth-field-box {
            position: relative;
            margin-bottom: 1.25rem;
        }
        .auth-field-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #94A3B8;
            margin-bottom: 0.4rem;
            display: block;
        }
        .auth-field-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            border-radius: 14px;
            padding: 0.8rem 1rem 0.8rem 2.85rem;
            font-size: 0.92rem;
            transition: all 0.25s ease;
            outline: none;
        }
        .auth-field-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #20B8A8;
            box-shadow: 0 0 0 3px rgba(32, 184, 168, 0.25);
            color: #FFFFFF;
        }
        .auth-field-input::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }
        .auth-field-icon {
            position: absolute;
            left: 14px;
            top: 36px;
            color: #8CE6C0;
            font-size: 1rem;
            pointer-events: none;
        }

        /* Primary Submit Button with Animated Shimmer Sweep */
        .btn-auth-gradient {
            background: linear-gradient(135deg, #10B981 0%, #20B8A8 50%, #22D3EE 100%);
            color: #0A1220;
            font-family: var(--savra-heading-font);
            font-weight: 700;
            font-size: 1rem;
            border-radius: 14px;
            padding: 0.85rem 1.75rem;
            border: none;
            box-shadow: 0 8px 25px rgba(32, 184, 168, 0.45);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
        }
        .btn-auth-gradient::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transition: left 0.6s ease;
        }
        .btn-auth-gradient:hover::before {
            left: 100%;
        }
        .btn-auth-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(32, 184, 168, 0.65);
            color: #050B14;
        }
        .btn-auth-gradient:active {
            transform: translateY(0);
        }

        /* =======================================================
           RIGHT SHOWCASE: INTERACTIVE 3D FINTECH SVG STAGE
           Centerpiece Vault/Wallet + Floating Money/Coin Elements
           ======================================================= */
        .showcase-stage-pro {
            position: relative;
            height: 380px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1200px;
            margin: auto 0;
        }

        /* Wallet Centerpiece Box */
        .centerpiece-vault-box {
            position: relative;
            z-index: 5;
            filter: drop-shadow(0 25px 45px rgba(0, 0, 0, 0.75));
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), filter 0.3s ease;
            cursor: pointer;
        }
        .centerpiece-vault-box:hover {
            transform: translateY(-6px) scale(1.03);
            filter: drop-shadow(0 35px 60px rgba(0, 0, 0, 0.85)) drop-shadow(0 0 35px rgba(32, 184, 168, 0.35));
        }

        /* Moving Laser Beam on Wallet */
        .wallet-laser-beam {
            position: absolute;
            top: 0; bottom: 0; width: 2.5px;
            background: linear-gradient(to bottom, transparent, #22D3EE, #10B981, transparent);
            box-shadow: 0 0 12px #22D3EE;
            animation: walletLaser 4s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 6;
        }
        @keyframes walletLaser {
            0% { left: 8%; opacity: 0.2; }
            50% { opacity: 0.85; }
            100% { left: 92%; opacity: 0.2; }
        }

        /* Floating Interactive Money & Wealth Badges */
        .money-float-item {
            position: absolute;
            z-index: 8;
            pointer-events: auto;
            cursor: pointer;
            will-change: transform;
            transition: transform 0.15s cubic-bezier(0.2, 0.8, 0.2, 1), filter 0.25s ease;
        }

        .money-glass-pill {
            background: rgba(13, 23, 38, 0.82);
            backdrop-filter: blur(18px) saturate(200%);
            -webkit-backdrop-filter: blur(18px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
            padding: 0.65rem 1rem;
            box-shadow: 0 18px 38px -6px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.25s ease;
        }

        .money-float-item:hover .money-glass-pill {
            background: rgba(16, 29, 51, 0.95);
            border-color: rgba(32, 184, 168, 0.55);
            box-shadow: 0 22px 50px -6px rgba(0, 0, 0, 0.75), 0 0 30px rgba(32, 184, 168, 0.4);
            transform: scale(1.08);
        }

        /* Continuous gentle floating float animations */
        @keyframes floatSineA {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }
        @keyframes floatSineB {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(-2deg); }
        }

        .sine-float-a { animation: floatSineA 6s ease-in-out infinite; }
        .sine-float-b { animation: floatSineB 7s ease-in-out infinite 0.9s; }
        .sine-float-c { animation: floatSineA 8s ease-in-out infinite 1.8s; }

        /* Beacon dot */
        .beacon-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background-color: #10B981;
            box-shadow: 0 0 10px #10B981;
            position: relative;
            flex-shrink: 0;
        }
        .beacon-dot::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            border: 1.5px solid #10B981;
            animation: beaconPulse 2s ease-out infinite;
        }
        @keyframes beaconPulse {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(2.8); opacity: 0; }
        }

        /* Responsive Breakpoints */
        @media (max-width: 991.98px) {
            .auth-cockpit-card {
                flex-direction: column;
            }
            .auth-right-showcase {
                display: none;
            }
            .auth-left-form {
                padding: 2.25rem 1.75rem;
                border-right: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="auth-body" id="authBody">

    <!-- Living Ambient Background Engine -->
    <div class="auth-living-orbs">
        <div class="auth-orb auth-orb-1"></div>
        <div class="auth-orb auth-orb-2"></div>
        <div class="auth-orb auth-orb-3"></div>
    </div>
    
    <!-- Interactive Mouse Follower Aura -->
    <div class="auth-ambient-glow" id="authGlow"></div>

    <!-- Main Auth Viewport -->
    <main class="auth-master-wrapper px-3">
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Interactive Parallax & Form Helpers -->
    <script>
        // Toggle Password Text (SHOW / HIDE)
        function togglePasswordText(inputId) {
            const input = document.getElementById(inputId);
            const btn = document.getElementById('showHideBtn');
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                if (btn) btn.innerText = 'HIDE';
            } else {
                input.type = 'password';
                if (btn) btn.innerText = 'SHOW';
            }
        }

        // Mouse Tracking Ambient Glow & Float Items Parallax
        const floatElements = document.querySelectorAll('.money-float-item');
        const authGlow = document.getElementById('authGlow');

        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;
        let targetX = mouseX;
        let targetY = mouseY;

        document.addEventListener('mousemove', function(e) {
            targetX = e.clientX;
            targetY = e.clientY;

            if (authGlow) {
                authGlow.style.setProperty('--mouse-x', `${targetX}px`);
                authGlow.style.setProperty('--mouse-y', `${targetY}px`);
            }
        });

        // Parallax physics loop ONLY for floating SVG money items (Form box is 100% stable)
        function renderMoneyPhysics() {
            mouseX += (targetX - mouseX) * 0.08;
            mouseY += (targetY - mouseY) * 0.08;

            const centerX = window.innerWidth / 2;
            const centerY = window.innerHeight / 2;
            const deltaX = mouseX - centerX;
            const deltaY = mouseY - centerY;

            floatElements.forEach((el) => {
                const depth = parseFloat(el.getAttribute('data-depth')) || 0.04;
                const moveX = deltaX * depth;
                const moveY = deltaY * depth;
                const rot = deltaX * depth * 0.12;

                el.style.transform = `translate3d(${moveX}px, ${moveY}px, 0px) rotate(${rot}deg)`;
            });

            requestAnimationFrame(renderMoneyPhysics);
        }
        requestAnimationFrame(renderMoneyPhysics);

        // Role Quick Switcher Credentials
        function fillCredentials(role, email, pass) {
            document.querySelectorAll('.role-chip').forEach(btn => btn.classList.remove('active'));
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('active');
            }

            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput) {
                emailInput.value = email;
                emailInput.focus();
            }
            if (passInput) passInput.value = pass;
        }
    </script>

    @stack('scripts')
</body>
</html>
