<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CargoTrace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow-x: hidden;
            color: #FFFFFF;
            background: #1E1B18;
        }

        /* FULL-BLEED SUNSET LOGISTICS BACKGROUND */
        .scene-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
        }

        .scene-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(
                95deg,
                rgba(15, 23, 42, 0.72) 0%,
                rgba(67, 20, 7, 0.36) 42%,
                rgba(249, 115, 22, 0.14) 100%
            );
            z-index: 1;
        }

        /* DECORATIVE ORANGE WAVE AT BOTTOM-LEFT (LIKE REFERENCE) */
        .corner-wave {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 340px;
            height: 190px;
            z-index: 2;
            pointer-events: none;
        }

        /* ANIMATED TRANSPORT LAYER OVER FULL SCENE */
        .transport-layer {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            overflow: hidden;
        }

        .anim-plane {
            position: absolute;
            top: 20%;
            left: -140px;
            width: 118px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.42));
            animation: flyPlane 15s linear infinite;
        }

        /* Ocean strip for animated ship */
        .anim-sea-strip {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 13.5%;
            height: 36px;
            background: linear-gradient(180deg, rgba(56, 189, 248, 0.22) 0%, rgba(14, 116, 144, 0.48) 55%, rgba(15, 23, 42, 0.58) 100%);
            border-top: 1.5px solid rgba(186, 230, 253, 0.45);
            backdrop-filter: blur(2px);
            overflow: hidden;
        }
        .anim-sea-waves {
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                90deg,
                rgba(255,255,255,0.22) 0px,
                rgba(255,255,255,0.22) 26px,
                transparent 26px,
                transparent 58px
            );
            height: 2px;
            top: 9px;
            animation: seaWaveSlide 4s linear infinite;
        }
        @keyframes seaWaveSlide {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-58px); }
        }

        .anim-ship {
            position: absolute;
            bottom: calc(13.5% + 14px);
            left: -140px;
            width: 124px;
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.5));
            animation: sailShip 24s linear infinite;
        }

        /* Asphalt road strip for animated truck */
        .anim-road-strip {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 40px;
            background: linear-gradient(180deg, #1E293B 0%, #0F172A 100%);
            border-top: 2px solid rgba(251, 146, 60, 0.55);
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }
        .anim-road-dashes {
            position: absolute;
            left: 0;
            right: -60px;
            top: 50%;
            height: 3px;
            margin-top: -1.5px;
            background: repeating-linear-gradient(
                90deg,
                #FACC15 0px,
                #FACC15 26px,
                transparent 26px,
                transparent 52px
            );
            opacity: 0.85;
            animation: roadDashSlide 1.4s linear infinite;
        }
        @keyframes roadDashSlide {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-52px); }
        }

        .anim-truck {
            position: absolute;
            bottom: 12px;
            left: -130px;
            width: 110px;
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.55));
            animation: driveTruck 14s linear infinite;
        }

        @keyframes flyPlane {
            0%   { transform: translateX(-80px) translateY(30px) rotate(-6deg); opacity: 0; }
            8%   { opacity: 0.95; }
            50%  { transform: translateX(48vw) translateY(-28px) rotate(-3deg); opacity: 0.95; }
            90%  { opacity: 0.95; }
            100% { transform: translateX(108vw) translateY(-60px) rotate(-5deg); opacity: 0; }
        }

        @keyframes sailShip {
            0%   { transform: translateX(-120px) translateY(0px) rotate(0deg); opacity: 0; }
            6%   { opacity: 0.95; }
            25%  { transform: translateX(22vw) translateY(-3px) rotate(-1deg); }
            50%  { transform: translateX(48vw) translateY(2px) rotate(1deg); }
            75%  { transform: translateX(74vw) translateY(-2px) rotate(-1deg); }
            94%  { opacity: 0.95; }
            100% { transform: translateX(105vw) translateY(0px) rotate(0deg); opacity: 0; }
        }

        @keyframes driveTruck {
            0%   { transform: translateX(-100px); opacity: 0; }
            6%   { opacity: 0.96; }
            94%  { opacity: 0.96; }
            100% { transform: translateX(105vw); opacity: 0; }
        }

        /* MAIN FULL-SCREEN LAYOUT */
        .page-container {
            position: relative;
            z-index: 3;
            min-height: 100vh;
            max-width: 1320px;
            margin: 0 auto;
            padding: 36px 48px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 40px;
        }

        /* LEFT BRAND & HERO TEXT */
        .hero-col {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 540px;
            padding: 8px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #FB923C, #EA580C);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 22px rgba(249, 115, 22, 0.45);
        }

        .brand-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #FFFFFF;
        }

        .brand-title span {
            color: #FB923C;
        }

        .brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.82);
            letter-spacing: 0.5px;
        }

        .hero-copy {
            max-width: 470px;
            margin: auto 0;
        }

        .hero-copy h1 {
            font-size: 46px;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(15, 23, 42, 0.45);
        }

        .hero-copy h1 span {
            display: block;
            color: #FB923C;
        }

        .hero-copy p {
            margin-top: 16px;
            font-size: 16px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.92);
            text-shadow: 0 2px 10px rgba(15, 23, 42, 0.5);
        }

        .hero-spacer {
            height: 40px;
        }

        /* FLOATING WHITE LOGIN CARD */
        .card-col {
            display: flex;
            justify-content: flex-end;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 22px;
            padding: 34px 30px 28px;
            color: #0F172A;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .login-card h2 {
            font-size: 26px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.5px;
        }

        .login-card .subtitle {
            margin-top: 4px;
            font-size: 13.5px;
            color: #64748B;
            margin-bottom: 22px;
        }

        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #B91C1C;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12.5px;
            margin-bottom: 16px;
        }

        .alert-info {
            display: none;
            background: #FFF7ED;
            border: 1px solid #FED7AA;
            color: #9A3412;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .field {
            margin-bottom: 14px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: #94A3B8;
            width: 17px;
            height: 17px;
            pointer-events: none;
        }

        .input-group input {
            width: 100%;
            height: 46px;
            padding: 0 42px 0 42px;
            border-radius: 10px;
            border: 1.5px solid #E2E8F0;
            background: #FFFFFF;
            font-size: 13.5px;
            color: #0F172A;
            font-family: inherit;
            transition: all 0.2s;
        }

        .input-group input:focus {
            outline: none;
            border-color: #F97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.14);
        }

        .toggle-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 4px;
        }

        .toggle-btn:hover {
            color: #EA580C;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 6px 0 18px;
            font-size: 12.5px;
            color: #475569;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: #F97316;
            width: 15px;
            height: 15px;
        }

        .forgot-link {
            color: #F97316;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #FB923C 0%, #EA580C 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(234, 88, 12, 0.35);
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(234, 88, 12, 0.42);
        }

        .or-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 16px 0;
            color: #94A3B8;
            font-size: 12px;
        }

        .or-divider::before,
        .or-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E2E8F0;
        }

        .google-btn {
            width: 100%;
            height: 44px;
            border-radius: 999px;
            border: 1.5px solid #E2E8F0;
            background: #FFFFFF;
            color: #334155;
            font-size: 13.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.15s;
        }

        .google-btn:hover {
            background: #F8FAFC;
        }

        .card-footer {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: #64748B;
        }

        .card-footer span {
            color: #EA580C;
            font-weight: 700;
        }

        /* COMPACT EMAIL-ONLY DEMO PILLS */
        .demo-box {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px dashed #E2E8F0;
        }

        .demo-title {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #94A3B8;
            margin-bottom: 8px;
            text-align: center;
        }

        .demo-pills {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
        }

        .demo-pill {
            padding: 6px 4px;
            border-radius: 8px;
            border: 1px solid #FED7AA;
            background: #FFF7ED;
            color: #9A3412;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s;
        }

        .demo-pill:hover {
            background: #FFEDD5;
            border-color: #F97316;
        }

        /* Language toggle on login */
        .login-lang-toggle {
            position: fixed;
            top: 18px;
            right: 22px;
            z-index: 20;
            display: inline-flex;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            padding: 4px;
            border-radius: 999px;
            border: 1px solid rgba(254, 215, 170, 0.8);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }
        .login-lang-btn {
            border: none;
            background: transparent;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            color: #6B7280;
            cursor: pointer;
            transition: all 0.2s;
        }
        .login-lang-btn.active {
            background: linear-gradient(135deg, #DC2626, #EA580C);
            color: #FFFFFF;
        }

        /* Google Account Picker Modal */
        .google-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .google-modal-backdrop.open { display: flex; }
        .google-modal {
            width: 100%;
            max-width: 370px;
            background: #FFFFFF;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
            color: #1F2937;
        }
        .google-acct-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            text-align: left;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            background: #F9FAFB;
            cursor: pointer;
            margin-bottom: 8px;
            transition: all 0.15s;
        }
        .google-acct-item:hover {
            border-color: #F97316;
            background: #FFF7ED;
        }

        @media (max-width: 960px) {
            .page-container {
                grid-template-columns: 1fr;
                padding: 28px 20px;
            }
            .hero-col {
                min-height: auto;
                gap: 20px;
            }
            .hero-copy h1 {
                font-size: 34px;
            }
            .card-col {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="login-lang-toggle" role="group" aria-label="Language">
        <button type="button" class="login-lang-btn active" data-lang-btn="en" onclick="setCargoLang('en')">EN</button>
        <button type="button" class="login-lang-btn" data-lang-btn="id" onclick="setCargoLang('id')">ID</button>
    </div>

    <img src="{{ asset('images/cargotrace-login-bg.jpg') }}"
         alt="CargoTrace Global Logistics"
         class="scene-bg">
    <div class="scene-overlay"></div>

    {{-- Decorative Bottom-Left Orange Wave --}}
    <svg class="corner-wave" viewBox="0 0 340 190" fill="none" aria-hidden="true">
        <path d="M0 40C75 45 95 130 180 140C245 148 285 168 340 190H0V40Z" fill="#F97316" fill-opacity="0.92"/>
        <path d="M0 95C60 100 90 155 170 165C225 172 260 182 300 190H0V95Z" fill="#FB923C" fill-opacity="0.75"/>
    </svg>

    {{-- Animated Plane, Ship (+ Sea) & Truck (+ Road) --}}
    <div class="transport-layer" aria-hidden="true">
        <svg class="anim-plane" viewBox="0 0 92 36" fill="none">
            <path d="M2 21L22 19" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="3 3"/>
            <path d="M6 24L18 22.5" stroke="rgba(253,186,116,0.45)" stroke-width="1.2" stroke-linecap="round"/>
            <path d="M26 20L42 16L54 5L61 6L55 16L74 14L81 9L85 10L79 17L84 23L79 24L72 20L53 22L44 32L38 31L42 22L28 24L23 22L26 20Z" fill="#FFFFFF"/>
            <path d="M47 18.5L70 16.5" stroke="#F97316" stroke-width="2.2" stroke-linecap="round"/>
        </svg>

        <div class="anim-sea-strip">
            <div class="anim-sea-waves"></div>
        </div>
        <svg class="anim-ship" viewBox="0 0 104 44" fill="none">
            <rect x="26" y="14" width="15" height="10" rx="1.5" fill="#F97316"/>
            <rect x="43" y="14" width="15" height="10" rx="1.5" fill="#38BDF8"/>
            <rect x="34" y="5" width="15" height="9" rx="1.5" fill="#FACC15"/>
            <rect x="62" y="9" width="11" height="15" rx="1.5" fill="#FFFFFF"/>
            <rect x="64" y="11.5" width="6" height="3.5" rx="0.5" fill="#38BDF8"/>
            <rect x="66" y="4" width="3.5" height="5" fill="#DC2626"/>
            <path d="M8 24H90L81 38H16L8 24Z" fill="#0F172A" stroke="#FDBA74" stroke-width="1.5"/>
            <path d="M13 33H84" stroke="#DC2626" stroke-width="2"/>
        </svg>

        <div class="anim-road-strip">
            <div class="anim-road-dashes"></div>
        </div>
        <svg class="anim-truck" viewBox="0 0 102 38" fill="none">
            <rect x="4" y="6" width="48" height="20" rx="3" fill="#F97316"/>
            <rect x="8" y="10" width="22" height="4" rx="1" fill="#FFEDD5"/>
            <path d="M52 12H70L79 19V26H52V12Z" fill="#FFFFFF"/>
            <path d="M56 15H67L73 20H56V15Z" fill="#38BDF8"/>
            <path d="M79 21L98 17V27L79 24V21Z" fill="rgba(254, 240, 138, 0.38)"/>
            <circle cx="18" cy="28" r="5" fill="#0F172A" stroke="#CBD5E1" stroke-width="2"/>
            <circle cx="42" cy="28" r="5" fill="#0F172A" stroke="#CBD5E1" stroke-width="2"/>
            <circle cx="67" cy="28" r="5" fill="#0F172A" stroke="#CBD5E1" stroke-width="2"/>
        </svg>
    </div>

    <main class="page-container">
        {{-- LEFT BRAND & HEADLINE --}}
        <section class="hero-col">
            <div class="brand">
                <div class="brand-logo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 2L11 13"/>
                        <path d="M22 2L15 22L11 13L2 9L22 2Z"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Cargo<span>Trace</span></div>
                    <div class="brand-sub">Track &bull; Monitor &bull; Deliver</div>
                </div>
            </div>

            <div class="hero-copy">
                <h1>
                    Global Shipment
                    <span>Tracking Platform</span>
                </h1>
                <p>
                    Track your shipments in real-time and manage your logistics with ease.
                </p>
            </div>

            <div class="hero-spacer"></div>
        </section>

        {{-- RIGHT FLOATING WHITE CARD --}}
        <section class="card-col">
            <div class="login-card">
                <h2>Welcome Back!</h2>
                <p class="subtitle">Sign in to your CargoTrace account</p>

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div id="infoNotice" class="alert-info"></div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="field">
                        <div class="input-group">
                            <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Email Address"
                                autocomplete="email"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="field">
                        <div class="input-group">
                            <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="toggle-btn" onclick="togglePassword()" aria-label="Toggle password visibility">
                                <svg id="eyeIcon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            Remember Me
                        </label>
                        <a class="forgot-link" onclick="showNotice('Please contact your CargoTrace Admin to reset your password.')">Forgot Password?</a>
                    </div>

                    <button type="submit" class="submit-btn">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 2L11 13"/>
                            <path d="M22 2L15 22L11 13L2 9L22 2Z"/>
                        </svg>
                        Login
                    </button>
                </form>

                <div class="or-divider">or</div>

                <button type="button" class="google-btn" onclick="openGoogleModal()">
                    <svg width="18" height="18" viewBox="0 0 24 24">
                        <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.2-1.4 3.6-5.4 3.6-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.1 14.6 2.2 12 2.2 6.6 2.2 2.2 6.6 2.2 12s4.4 9.8 9.8 9.8c5.7 0 9.4-4 9.4-9.6 0-.6-.1-1.1-.2-2H12z"/>
                    </svg>
                    Continue with Google
                </button>

                <div class="card-footer">
                    Don't have an account? <span>Contact Admin</span>
                </div>

                {{-- Email-only quick fill (NO password auto-fill) --}}
                <div class="demo-box">
                    <div class="demo-title">Quick Fill Email (Password Manual)</div>
                    <div class="demo-pills">
                        <button type="button" class="demo-pill" onclick="fillEmail('admin@cargotrace.test')">Admin</button>
                        <button type="button" class="demo-pill" onclick="fillEmail('operator@cargotrace.test')">Operator</button>
                        <button type="button" class="demo-pill" onclick="fillEmail('vutri@cargotrace.test')">Customer</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Google Account Picker Modal --}}
    <div id="googleModal" class="google-modal-backdrop" onclick="if(event.target===this) closeGoogleModal()">
        <div class="google-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                <div style="display:flex;align-items:center;gap:8px;font-weight:800;font-size:15px;">
                    <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.2-1.4 3.6-5.4 3.6-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.1 14.6 2.2 12 2.2 6.6 2.2 2.2 6.6 2.2 12s4.4 9.8 9.8 9.8c5.7 0 9.4-4 9.4-9.6 0-.6-.1-1.1-.2-2H12z"/></svg>
                    <span>Choose a CargoTrace Account</span>
                </div>
                <button type="button" onclick="closeGoogleModal()" style="border:none;background:none;font-size:18px;font-weight:800;cursor:pointer;color:#6B7280;">&times;</button>
            </div>
            <p style="font-size:12px;color:#6B7280;margin-bottom:14px;">Select your account below, then enter your password to sign in.</p>
            <button type="button" class="google-acct-item" onclick="selectGoogleAccount('vutri@cargotrace.test')">
                <div style="width:34px;height:34px;border-radius:50%;background:#EA580C;color:#FFF;display:flex;align-items:center;justify-content:center;font-weight:800;">V</div>
                <div><div style="font-weight:700;font-size:13px;">Vutri (Customer)</div><div style="font-size:11.5px;color:#6B7280;">vutri@cargotrace.test</div></div>
            </button>
            <button type="button" class="google-acct-item" onclick="selectGoogleAccount('operator@cargotrace.test')">
                <div style="width:34px;height:34px;border-radius:50%;background:#0D9488;color:#FFF;display:flex;align-items:center;justify-content:center;font-weight:800;">O</div>
                <div><div style="font-weight:700;font-size:13px;">CargoTrace Operator</div><div style="font-size:11.5px;color:#6B7280;">operator@cargotrace.test</div></div>
            </button>
            <button type="button" class="google-acct-item" onclick="selectGoogleAccount('admin@cargotrace.test')">
                <div style="width:34px;height:34px;border-radius:50%;background:#1E3A8A;color:#FFF;display:flex;align-items:center;justify-content:center;font-weight:800;">A</div>
                <div><div style="font-weight:700;font-size:13px;">CargoTrace Admin</div><div style="font-size:11.5px;color:#6B7280;">admin@cargotrace.test</div></div>
            </button>
        </div>
    </div>

    <script src="{{ asset('js/i18n.js') }}"></script>
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function fillEmail(email) {
            document.getElementById('email').value = email;
            const pass = document.getElementById('password');
            pass.value = '';
            pass.focus();
        }

        function openGoogleModal() {
            document.getElementById('googleModal').classList.add('open');
        }
        function closeGoogleModal() {
            document.getElementById('googleModal').classList.remove('open');
        }
        function selectGoogleAccount(email) {
            closeGoogleModal();
            fillEmail(email);
            showNotice('Account selected: ' + email + '. Enter your password to continue.');
        }

        function showNotice(msg) {
            const el = document.getElementById('infoNotice');
            el.textContent = msg;
            el.style.display = 'block';
        }
    </script>
</body>
</html>
