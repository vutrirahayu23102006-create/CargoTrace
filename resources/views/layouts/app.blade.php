<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CargoTrace') | CargoTrace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('styles')
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --orange: #F97316;
            --orange-dark: #EA580C;
            --red-accent: #DC2626;
            --orange-soft: #FFF7ED;
            --bg: #FDF0E6;
            --card-bg: #FFFBF8;
            --text: #2B1912;
            --muted: #6E5246;
            --border: #F5DFD3;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top right, #FFE0C2 0%, #FDDCB8 48%, #FBCFA8 100%);
            color: var(--text);
            min-height: 100vh;
        }

        /* RED-TO-ORANGE GRADIENT SIDEBAR */
        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: linear-gradient(180deg, #DC2626 0%, #EA580C 55%, #F97316 100%);
            color: #FFFFFF;
            position: fixed;
            top: 0;
            left: 0;
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 50;
            box-shadow: 6px 0 30px rgba(234, 88, 12, 0.18);
            transition: transform 0.25s ease;
            overflow: hidden;
        }
        .sidebar::after {
            content: '';
            position: absolute;
            left: -20px;
            bottom: -20px;
            width: 240px;
            height: 220px;
            background: radial-gradient(circle at 20% 90%, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0.06) 45%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        .sidebar > * { position: relative; z-index: 1; }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 10px 22px;
            margin-bottom: 6px;
        }

        .sidebar-logo-box {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-brand-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #FFFFFF;
        }

        .menu-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: rgba(255, 255, 255, 0.68);
            padding: 12px 12px 8px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .nav-link-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
        }

        .nav-link.active {
            background: #FFFFFF;
            color: #EA580C;
            box-shadow: 0 8px 18px rgba(124, 45, 18, 0.2);
        }

        .nav-badge {
            background: #EF4444;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
        }

        .nav-link.active .nav-badge {
            background: #EA580C;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        /* MAIN WORKSPACE */
        .main-content {
            margin-left: 245px;
            padding: 26px 32px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .mobile-toggle {
            display: none;
            background: #FFFFFF;
            border: 1px solid #FED7AA;
            color: #EA580C;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
        }

        .page-header-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .page-header-row h1 {
            font-size: 26px;
            font-weight: 800;
            color: #7F1D1D;
            line-height: 1.15;
        }

        .page-header-row p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 3px;
        }

        .topbar-search {
            flex: 1;
            max-width: 440px;
            position: relative;
        }

        .topbar-search input {
            width: 100%;
            height: 40px;
            padding: 0 16px 0 40px;
            border-radius: 999px;
            border: 1px solid #F5DFD3;
            background: #FFFBF8;
            color: #2B1912;
            font-size: 13px;
            font-family: inherit;
            box-shadow: 0 3px 12px rgba(43, 25, 18, 0.04);
        }

        .topbar-search input:focus {
            outline: none;
            border-color: #EA580C;
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.14);
        }

        .topbar-search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9A6B56;
            pointer-events: none;
        }

        .topbar p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 3px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .lang-switch {
            display: inline-flex;
            align-items: center;
            background: #FFFBF8;
            border: 1px solid #FED7AA;
            border-radius: 999px;
            padding: 3px;
            gap: 2px;
            box-shadow: 0 3px 10px rgba(43, 25, 18, 0.04);
        }
        .lang-btn {
            border: none;
            background: transparent;
            color: #6E5246;
            font-size: 11px;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 999px;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s;
        }
        .lang-btn.active {
            background: linear-gradient(135deg, #DC2626, #EA580C);
            color: #FFFFFF;
        }

        /* Shared 3D Globe stage for Tracking / Locations */
        .globe3d-stage {
            position: relative;
            width: 100%;
            height: 320px;
            border-radius: 14px;
            overflow: hidden;
            background: radial-gradient(ellipse at 45% 40%, #1F2D4A 0%, #0F1A2E 60%, #070E1A 100%);
            border: 1px solid #F5DFD3;
        }
        .globe3d-canvas { width: 100%; height: 100%; cursor: grab; touch-action: none; }
        .globe3d-canvas:active { cursor: grabbing; }
        .globe3d-controls {
            position: absolute;
            bottom: 12px; right: 12px;
            z-index: 12;
            display: flex;
            gap: 6px;
        }
        .globe3d-btn {
            width: 32px; height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(15,26,46,0.85);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .globe3d-btn:hover { background: #EA580C; border-color: #EA580C; }
        .globe3d-reset { width: auto; padding: 0 11px; font-size: 11px; font-weight: 700; }

        /* Leaflet detail map overlay (hybrid 3D→2D) */
        .leaflet-detail-wrap {
            position: absolute;
            inset: 0;
            z-index: 50;
            display: none;
            border-radius: 14px;
            overflow: hidden;
        }
        .leaflet-detail-wrap.active { display: block; }
        .leaflet-detail-map { width: 100%; height: 100%; }
        .leaflet-back-btn {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 1000;
            padding: 7px 14px;
            border-radius: 10px;
            border: 1.5px solid rgba(255,255,255,0.7);
            background: linear-gradient(135deg, #DC2626, #EA580C);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(0,0,0,0.3);
        }
        .leaflet-back-btn:hover { background: linear-gradient(135deg, #B91C1C, #DC2626); }
        .leaflet-zoom-hint {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            padding: 5px 14px;
            border-radius: 999px;
            background: rgba(15,26,46,0.82);
            color: #E2E8F0;
            font-size: 10.5px;
            font-weight: 700;
            pointer-events: none;
            border: 1px solid rgba(255,255,255,0.15);
            white-space: nowrap;
        }

        @media print {
            .sidebar, .topbar-right, .mobile-menu-btn, .globe-controls, .globe-search-box, .btn-orange, .btn-outline, button[onclick*="print"] {
                display: none !important;
            }
            .main-wrap, main { margin-left: 0 !important; padding: 0 !important; background: #FFFFFF !important; }
            body { background: #FFFFFF !important; }
        }

        /* Clean CargoTrace styling for Laravel default Tailwind pagination (no Tailwind loaded) */
        nav[aria-label="Pagination Navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 13px;
            color: #64748B;
        }
        nav[aria-label="Pagination Navigation"] svg,
        svg.w-5.h-5 {
            width: 16px !important;
            height: 16px !important;
            display: inline-block;
            vertical-align: middle;
        }
        nav[aria-label="Pagination Navigation"] > div:first-child {
            display: none;
        }
        nav[aria-label="Pagination Navigation"] > div:last-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            flex-wrap: wrap;
            gap: 10px;
        }
        nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span,
        nav[aria-label="Pagination Navigation"] a,
        nav[aria-label="Pagination Navigation"] span[aria-disabled="true"] > span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #FED7AA;
            background: #FFFFFF;
            color: #4B362E;
            font-weight: 700;
            font-size: 12.5px;
            text-decoration: none;
            margin: 0 2px;
        }
        nav[aria-label="Pagination Navigation"] a:hover {
            background: #FFF7ED;
            border-color: #EA580C;
            color: #EA580C;
        }
        nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span {
            background: linear-gradient(135deg, #DC2626, #EA580C);
            color: #FFFFFF;
            border-color: transparent;
        }
        nav[aria-label="Pagination Navigation"] span[aria-disabled="true"] > span {
            opacity: 0.45;
            cursor: default;
        }
        @media (max-width: 640px) {
            nav[aria-label="Pagination Navigation"] > div:first-child { display: flex; gap: 8px; width: 100%; justify-content: space-between; }
            nav[aria-label="Pagination Navigation"] > div:last-child { display: none; }
        }

        .bell-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #FFFFFF;
            border: 1px solid #FED7AA;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #EA580C;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .bell-dot {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #EF4444;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 999px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            border: 1px solid #FED7AA;
            padding: 6px 14px 6px 8px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F97316, #EA580C);
            color: #FFFFFF;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-meta strong {
            display: block;
            font-size: 13px;
            color: #0F172A;
        }

        .user-meta span {
            display: block;
            font-size: 11px;
            color: #EA580C;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* SHARED UI CARDS & TABLES */
        .card {
            background: #FFFBF8;
            border: 1px solid #F5DFD3;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(43, 25, 18, 0.04);
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .card-header h2 {
            font-size: 16.5px;
            font-weight: 700;
            color: #2B1912;
        }

        .btn-orange {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #EA580C, #DC2626);
            color: #FFFFFF;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.25);
        }

        .btn-orange:hover { opacity: 0.94; }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FFF7ED;
            color: #EA580C;
            border: 1px solid #FED7AA;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            margin-bottom: 18px;
        }
        .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
        .alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }

        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left;
            padding: 11px 12px;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748B;
            border-bottom: 1px solid #F1F5F9;
        }
        td {
            padding: 12px;
            font-size: 13.5px;
            border-bottom: 1px solid #F8FAFC;
            color: #1E293B;
        }
        tr:hover td { background: #FFFBF7; }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .badge-CREATED { background: #F1F5F9; color: #475569; }
        .badge-BOOKED { background: #E0F2FE; color: #0369A1; }
        .badge-PICKED_UP { background: #FEF3C7; color: #B45309; }
        .badge-IN_TRANSIT { background: #FFEDD5; color: #C2410C; }
        .badge-DELIVERED { background: #DCFCE7; color: #15803D; }
        .badge-OPEN { background: #FEE2E2; color: #B91C1C; }
        .badge-INVESTIGATING { background: #DBEAFE; color: #1D4ED8; }
        .badge-RESOLVED { background: #DCFCE7; color: #15803D; }

        @media (max-width: 960px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 20px 18px 36px;
            }
            .mobile-toggle {
                display: inline-flex;
            }
        }
    </style>
</head>
<body>
@php
    $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->whereNull('read_at')->count();
@endphp

<aside class="sidebar" id="sidebar">
    <div>
        <div class="sidebar-brand">
            <div class="sidebar-logo-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 2L11 13"/>
                    <path d="M22 2L15 22L11 13L2 9L22 2Z"/>
                </svg>
            </div>
            <span class="sidebar-brand-name">CargoTrace</span>
        </div>

        @if(auth()->user()->role === 'customer')
            <div class="menu-label">Customer Portal</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-link-left">🏠 Dashboard</span>
            </a>
            <a href="{{ route('shipments.index') }}" class="nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
                <span class="nav-link-left">📦 My Shipments</span>
            </a>
            <a href="{{ route('tracking.index') }}" class="nav-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                <span class="nav-link-left">📍 Track Package</span>
            </a>
            <a href="{{ route('exceptions.index') }}" class="nav-link {{ request()->routeIs('exceptions.*') ? 'active' : '' }}">
                <span class="nav-link-left">⚠️ My Exceptions</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <span class="nav-link-left">🔔 Notifications</span>
                @if($unreadCount > 0)
                    <span class="nav-badge">{{ $unreadCount }}</span>
                @endif
            </a>
        @else
            <div class="menu-label">{{ auth()->user()->role === 'operator' ? 'Operations Menu' : 'Main Menu' }}</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-link-left">🏠 Dashboard</span>
            </a>
            <a href="{{ route('shipments.index') }}" class="nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
                <span class="nav-link-left">📦 Shipments</span>
            </a>
            <a href="{{ route('tracking.index') }}" class="nav-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                <span class="nav-link-left">📍 Tracking</span>
            </a>
            <a href="{{ route('exceptions.index') }}" class="nav-link {{ request()->routeIs('exceptions.*') ? 'active' : '' }}">
                <span class="nav-link-left">⚠️ Exceptions</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <span class="nav-link-left">🔔 Notifications</span>
                @if($unreadCount > 0)
                    <span class="nav-badge">{{ $unreadCount }}</span>
                @endif
            </a>
        @endif

        @if(in_array(auth()->user()->role, ['admin', 'operator'], true))
            <div class="menu-label">{{ auth()->user()->role === 'operator' ? 'Operations Data' : 'Management' }}</div>
            <a href="{{ route('carriers.index') }}" class="nav-link {{ request()->routeIs('carriers.*') ? 'active' : '' }}">
                <span class="nav-link-left">🚢 Carriers</span>
            </a>
            <a href="{{ route('locations.index') }}" class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                <span class="nav-link-left">🗺️ Locations</span>
            </a>
        @endif

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="nav-link-left">👥 User Management</span>
            </a>
            <a href="{{ route('audit-logs.index') }}" class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <span class="nav-link-left">📋 Audit Logs</span>
            </a>
            <a href="{{ route('settings.delay-rules') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <span class="nav-link-left">⚙️ Settings</span>
            </a>
        @endif

        <div class="menu-label">Account</div>
        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="nav-link-left">👤 My Profile</span>
        </a>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">
            <span>↪</span> Logout
        </button>
    </form>
</aside>

<main class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <button type="button" class="mobile-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <form action="{{ route('tracking.index') }}" method="GET" class="topbar-search">
                <svg class="topbar-search-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" name="shipment_number" value="{{ request('shipment_number') }}" placeholder="Search tracking number... (e.g. CT123456)">
            </form>
        </div>

        <div class="topbar-right">
            <div class="lang-switch" title="Switch Language (English / Bahasa Indonesia)">
                <button type="button" class="lang-btn active" data-lang-btn="en" onclick="setCargoLang('en')">EN</button>
                <button type="button" class="lang-btn" data-lang-btn="id" onclick="setCargoLang('id')">ID</button>
            </div>
            <a href="{{ route('notifications.index') }}" class="bell-btn" title="Notifications">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if($unreadCount > 0)
                    <span class="bell-dot">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('profile.index') }}" class="user-pill" style="text-decoration:none;">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-meta">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role }}</span>
                </div>
            </a>
        </div>
    </div>

    <div class="page-header-row">
        <div>
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-subtitle', 'Global Shipment Visibility & Tracking Platform')</p>
        </div>
        @yield('page-actions')
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="{{ asset('js/i18n.js') }}"></script>
@stack('scripts')
</body>
</html>
