@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Global Shipment Visibility & Tracking Platform')

@section('page-actions')
    <div class="date-filter-pill" id="topDateFilter">
        <svg width="15" height="15" fill="none" stroke="#DC2626" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        <span id="topDateLabel">Last 30 Days</span>
        <svg width="13" height="13" fill="none" stroke="#6E5246" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
        </svg>
    </div>
@endsection

@push('styles')
<style>
    /* ===== PEACH BACKGROUND WITH WORLD MAP WATERMARK ===== */
    .main-content {
        position: relative;
    }
    .main-content::before {
        content: '';
        position: fixed;
        top: 0; left: 245px; right: 0; bottom: 0;
        background:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600' opacity='0.06'%3E%3Cpath fill='%23C2410C' d='M220 120c20-10 60-20 80-5s30 30 60 25 50-20 80-15 40 20 50 10 20-30 50-25 40 15 60 20 50-5 70-10 30-20 60-15 50 25 70 20c-10 40-30 60-50 80s-50 30-80 40-70 10-100 5-60-15-80-25-40-20-70-15-50 20-80 25-60 0-90-10-40-30-60-40-50-10-70-5-30 20-50 30-50 10-80 5-40-15-60-25-30-20-50-30-40-10-60-5-20 10-40 20-30 10-50 5z'/%3E%3Cpath fill='%23C2410C' d='M650 200c15-5 40-15 60-5s30 25 50 20 35-15 55-10 25 15 35 10 15-20 35-15 30 10 50 15 40-5 55-10 20-15 45-10 35 20 55 15c-5 30-20 50-40 65s-40 25-65 30-55 5-80 0-50-15-70-20-35-15-55-10-40 15-60 20-45 0-70-10-30-25-50-35-40-5-55-5z'/%3E%3C/svg%3E") center/cover no-repeat;
        pointer-events: none;
        z-index: 0;
    }
    .main-content > * { position: relative; z-index: 1; }

    .date-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FFFBF8;
        border: 1px solid #F5DFD3;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        color: #2B1912;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(43,25,18,0.04);
    }

    /* ===== WELCOME BANNER — clean gradient only, no background image ===== */
    .welcome-banner {
        border-radius: 18px;
        padding: 28px 30px 38px;
        color: #FFFFFF;
        overflow: hidden;
        margin-bottom: 16px;
        min-height: 190px;
        display: flex;
        align-items: center;
        background: linear-gradient(105deg, #B91C1C 0%, #DC2626 22%, #EA580C 52%, #F97316 78%, #FB923C 100%);
        box-shadow: 0 12px 32px rgba(185, 28, 28, 0.22);
        position: relative;
    }
    .banner-left { max-width: 440px; position: relative; z-index: 2; }

    /* Spinning banner globe — centred on the right half of the banner */
    .banner-globe-stage {
        position: absolute;
        right: 90px;
        top: 50%;
        transform: translateY(-50%);
        width: 180px;
        height: 180px;
        z-index: 2;
        pointer-events: none;
    }
    .banner-globe-wrap {
        position: relative;
        width: 180px;
        height: 180px;
        z-index: 2;
        pointer-events: none;
    }
    #bannerGlobe {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        overflow: hidden;
        background: transparent;
    }
    .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(4px);
        font-size: 11.5px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .welcome-badge::before {
        content: '';
        width: 7px; height: 7px;
        border-radius: 50%;
        background: #FACC15;
    }
    .welcome-banner h2 {
        font-size: 27px;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 7px;
        text-shadow: 0 2px 8px rgba(124,45,18,0.25);
        color: #FFFFFF;
    }
    .welcome-banner h2 .title-orange {
        color: #FDBA74;
    }
    .welcome-banner p {
        font-size: 12.8px;
        color: rgba(255,255,255,0.95);
        line-height: 1.5;
        margin-bottom: 15px;
    }
    .banner-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,255,255,0.18);
        border: 1.5px solid rgba(255,255,255,0.55);
        color: #FFFFFF;
        padding: 8px 18px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        backdrop-filter: blur(4px);
    }
    .banner-btn:hover { background: rgba(255,255,255,0.3); }

    /* ===== WELCOME BANNER ANIMATIONS (AIRPLANE ORBIT, SHIP ON SEA, TRUCK ON ASPHALT) ===== */
    .banner-badges-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }
    .banner-badges-row .welcome-badge {
        margin-bottom: 0;
    }
    .banner-weather-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 999px;
        background: rgba(255,255,255,0.22);
        backdrop-filter: blur(4px);
        font-size: 11px;
        font-weight: 700;
        color: #FFFFFF;
    }

    .banner-orbit {
        /* ring wraps the 180px globe — 220px ring = 20px clearance each side */
        position: absolute;
        top: -20px;
        left: -20px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        border: 2px dashed rgba(255,255,255,0.42);
        pointer-events: none;
        z-index: 3;
        animation: orbitSpin 18s linear infinite;
    }
    .banner-orbit-plane {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%) rotate(90deg);
        filter: drop-shadow(0 2px 5px rgba(0,0,0,0.35));
    }
    @keyframes orbitSpin {
        0%   { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Ocean & Ship */
    .banner-sea {
        position: absolute;
        right: 0;
        bottom: 18px;
        width: 52%;
        height: 24px;
        background: linear-gradient(180deg, rgba(14,116,144,0.45) 0%, rgba(15,23,42,0.65) 100%);
        border-top: 2px solid rgba(186,230,253,0.45);
        overflow: hidden;
        pointer-events: none;
        z-index: 1;
    }
    .banner-waves {
        position: absolute;
        top: 2px;
        left: 0;
        width: 200%;
        height: 10px;
        background: repeating-linear-gradient(90deg, rgba(255,255,255,0.3) 0 14px, transparent 14px 28px);
        opacity: 0.5;
        animation: waveSlide 7s linear infinite;
    }
    @keyframes waveSlide {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .banner-ship {
        position: absolute;
        bottom: 20px;
        right: 8%;
        z-index: 2;
        pointer-events: none;
        filter: drop-shadow(0 3px 6px rgba(0,0,0,0.35));
        animation: shipSail 20s ease-in-out infinite;
    }
    @keyframes shipSail {
        0%   { transform: translateX(40px) translateY(0px) rotate(-0.8deg); }
        50%  { transform: translateX(-140px) translateY(-3px) rotate(0.8deg); }
        100% { transform: translateX(40px) translateY(0px) rotate(-0.8deg); }
    }

    /* Asphalt Road & Cargo Truck */
    .banner-road {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 18px;
        background: linear-gradient(180deg, #334155 0%, #1E293B 100%);
        border-top: 1.5px solid rgba(255,255,255,0.28);
        overflow: hidden;
        pointer-events: none;
        z-index: 2;
    }
    .banner-road-dashes {
        position: absolute;
        top: 8px;
        left: 0;
        width: 200%;
        height: 2px;
        background: repeating-linear-gradient(90deg, #FDE047 0 18px, transparent 18px 36px);
        opacity: 0.85;
        animation: roadMove 5s linear infinite;
    }
    @keyframes roadMove {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .banner-truck {
        position: absolute;
        bottom: 5px;
        left: -90px;
        z-index: 3;
        pointer-events: none;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.45));
        animation: truckDrive 20s linear infinite;
    }
    @keyframes truckDrive {
        0%   { left: -90px; }
        100% { left: 105%; }
    }

    /* ===== 4 STAT CARDS WITH SPARKLINES ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 16px;
    }
    .stat-card {
        background: #FFFBF7;
        border-radius: 14px;
        padding: 15px 16px;
        border: 1px solid #F5DFD3;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        box-shadow: 0 3px 10px rgba(43,25,18,0.04);
        position: relative;
        overflow: hidden;
    }
    .stat-left {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 2;
    }
    .stat-icon {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .icon-red    { background: #FEE2E2; color: #DC2626; }
    .icon-green  { background: #DCFCE7; color: #16A34A; }
    .icon-blue   { background: #DBEAFE; color: #2563EB; }
    .icon-orange { background: #FFEDD5; color: #EA580C; }
    .stat-info span {
        display: block;
        font-size: 11.5px;
        color: #6E5246;
        font-weight: 600;
    }
    .stat-info strong {
        display: block;
        font-size: 22px;
        font-weight: 800;
        color: #2B1912;
        line-height: 1.2;
    }
    .stat-meta {
        font-size: 10px;
        font-weight: 700;
        margin-top: 2px;
        color: #16A34A;
        white-space: nowrap;
    }
    .stat-spark {
        width: 68px;
        height: 36px;
        flex-shrink: 0;
        opacity: 0.9;
    }

    /* ===== MIDDLE ROW: ROUTE OVERVIEW + RECENT SHIPMENTS ===== */
    .mid-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr);
        gap: 16px;
        margin-bottom: 16px;
    }
    .mid-grid > .card,
    .bottom-grid > .card {
        min-width: 0;
        overflow: hidden;
    }
    .card {
        background: #FFFBF7;
        border: 1px solid #F5DFD3;
        border-radius: 16px;
        padding: 16px 18px;
        box-shadow: 0 4px 14px rgba(43,25,18,0.04);
        margin-bottom: 0;
    }
    .card-hdr {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .card-hdr h3 {
        font-size: 14.5px;
        font-weight: 800;
        color: #2B1912;
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .live-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #DCFCE7;
        color: #15803D;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
    }
    .link-view-pill {
        font-size: 11.5px;
        font-weight: 700;
        color: #DC2626;
        background: #FFF1E6;
        border: 1px solid #F5DFD3;
        padding: 4px 12px;
        border-radius: 999px;
        text-decoration: none;
    }
    .link-view-pill:hover { background: #FEE2E2; }

    /* Globe container in Shipment Route Overview */
    .globe-stage {
        position: relative;
        height: 235px;
        border-radius: 14px;
        overflow: hidden;
        background: radial-gradient(ellipse at 45% 40%, #1E3A5F 0%, #0F2342 60%, #071426 100%);
        border: 1px solid #F5DFD3;
    }
    .globe-search-box {
        position: absolute;
        top: 10px; left: 10px;
        z-index: 14;
        display: flex;
        align-items: center;
        gap: 4px;
        background: rgba(255,251,247,0.94);
        border: 1px solid #F5DFD3;
        border-radius: 999px;
        padding: 3px 4px 3px 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .globe-search-box input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 11px;
        color: #2B1912;
        width: 135px;
        font-family: inherit;
    }
    .globe-search-box button {
        border: none;
        background: linear-gradient(135deg, #DC2626, #EA580C);
        color: #FFFFFF;
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        cursor: pointer;
    }
    #globeViz {
        width: 100%; height: 100%;
        cursor: grab;
        touch-action: none;
    }
    #globeViz:active { cursor: grabbing; }
    .globe-legend {
        position: absolute;
        top: 10px; right: 10px;
        z-index: 10;
        background: rgba(255,251,247,0.92);
        backdrop-filter: blur(6px);
        border: 1px solid #F5DFD3;
        border-radius: 10px;
        padding: 7px 11px;
        color: #2B1912;
        font-size: 11px;
        font-weight: 600;
        display: flex;
        flex-direction: column;
        gap: 5px;
        pointer-events: none;
    }
    .legend-item { display: flex; align-items: center; gap: 6px; }
    .legend-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
    .globe-controls {
        position: absolute;
        bottom: 10px; right: 10px;
        z-index: 12;
        display: flex;
        gap: 5px;
    }
    .globe-ctrl-btn {
        width: 30px; height: 30px;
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
    .globe-ctrl-btn:hover { background: #EA580C; border-color: #EA580C; }
    .globe-reset-btn {
        width: auto;
        padding: 0 10px;
        font-size: 10.5px;
        font-weight: 700;
    }
    #globePinPopup {
        position: absolute;
        bottom: 48px; left: 10px;
        max-width: 260px;
        z-index: 15;
        background: rgba(255,251,247,0.97);
        color: #2B1912;
        border: 1px solid #F5DFD3;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 11px;
        box-shadow: 0 8px 22px rgba(0,0,0,0.3);
        display: none;
    }

    /* Weather forecast strip inside Shipment Route Overview */
    .weather-strip {
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: linear-gradient(90deg, #FFF7ED 0%, #FFEDD5 100%);
        border: 1px solid #FED7AA;
        border-radius: 11px;
        padding: 8px 12px;
        font-size: 12px;
    }
    .weather-left {
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .weather-badge-icon {
        width: 30px; height: 30px;
        border-radius: 8px;
        background: #FFFFFF;
        border: 1px solid #FED7AA;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .weather-city {
        font-weight: 700;
        color: #2B1912;
        font-size: 12px;
    }
    .weather-cond {
        font-size: 11px;
        color: #6E5246;
    }
    .weather-temp {
        font-size: 16px;
        font-weight: 800;
        color: #DC2626;
        text-align: right;
    }
    .weather-wind {
        font-size: 10.5px;
        color: #6E5246;
        font-weight: 600;
    }

    /* Recent Shipments table */
    table { width: 100%; border-collapse: collapse; }
    th {
        text-align: left;
        font-size: 10.5px;
        font-weight: 700;
        color: #6E5246;
        padding: 8px 6px;
        border-bottom: 1px solid #F5DFD3;
        text-transform: none;
        letter-spacing: 0.1px;
    }
    td {
        padding: 9px 6px;
        font-size: 12px;
        color: #2B1912;
        border-bottom: 1px solid #FDF0E6;
    }
    tr:last-child td { border-bottom: none; }
    .badge-status {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .st-in-transit { background: #DBEAFE; color: #1D4ED8; }
    .st-delivered  { background: #DCFCE7; color: #15803D; }
    .st-pending    { background: #FFEDD5; color: #C2410C; }
    .st-failed,
    .st-exception  { background: #FEE2E2; color: #B91C1C; }

    /* ===== BOTTOM ROW: PERFORMANCE LINE CHART + DONUT ===== */
    .bottom-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr);
        gap: 16px;
    }
    .range-pills {
        display: inline-flex;
        background: #FDF0E6;
        border: 1px solid #F5DFD3;
        border-radius: 999px;
        padding: 2px;
        gap: 3px;
    }
    .range-pill {
        border: none;
        background: transparent;
        color: #6E5246;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 999px;
        cursor: pointer;
        font-family: inherit;
    }
    .range-pill.active {
        background: #DC2626;
        color: #FFFFFF;
        box-shadow: 0 2px 8px rgba(220,38,38,0.28);
    }
    .perf-hdr-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }
    .perf-legend {
        display: flex;
        gap: 14px;
        align-items: center;
    }
    .perf-legend-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 600;
        color: #2B1912;
    }
    .donut-layout {
        display: grid;
        grid-template-columns: 155px 1fr;
        align-items: center;
        gap: 16px;
        margin-top: 8px;
    }
    .donut-box {
        position: relative;
        width: 155px;
        height: 155px;
    }
    .donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }
    .donut-center strong {
        font-size: 22px;
        font-weight: 800;
        color: #2B1912;
    }
    .donut-center span {
        font-size: 11px;
        color: #6E5246;
        font-weight: 600;
    }
    .status-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .status-row {
        display: flex;
        flex-direction: column;
        gap: 2px;
        font-size: 12px;
    }
    .status-left {
        display: flex;
        align-items: center;
        gap: 7px;
        font-weight: 700;
        color: #2B1912;
    }
    .status-pct {
        font-weight: 600;
        color: #6E5246;
        padding-left: 15px;
        font-size: 11.5px;
    }

    @media (max-width: 1100px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .mid-grid, .bottom-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 900px) {
        .welcome-banner {
            flex-direction: column;
            align-items: flex-start;
            padding: 24px 22px 54px;
        }
        .banner-left { max-width: 100%; }
        .banner-globe-stage {
            position: relative;
            right: auto;
            top: auto;
            transform: none;
            margin: 26px auto 8px;
        }
    }
    @media (max-width: 768px) {
        .banner-globe-stage,
        .banner-globe-wrap,
        #bannerGlobe {
            width: 140px;
            height: 140px;
        }
        .banner-orbit {
            width: 176px;
            height: 176px;
            top: -18px;
            left: -18px;
        }
    }
    @media (max-width: 600px) {
        .stats-grid { grid-template-columns: 1fr; }
        .donut-layout { grid-template-columns: 1fr; justify-items: center; }
        .welcome-banner { padding: 20px 18px 52px; }
    }
</style>
@endpush

@section('content')
    {{-- WELCOME BANNER --}}
    <section class="welcome-banner">
        <div class="banner-left">
            <div class="banner-badges-row">
                <div class="welcome-badge">CargoTrace Logistics</div>
                @if(!empty($destinationWeather))
                    @php
                        $bwIcon = match($destinationWeather['condition']) {
                            'Clear Sky' => '☀️',
                            'Partly Cloudy' => '⛅',
                            'Foggy' => '🌫️',
                            'Rainy' => '🌧️',
                            'Snowy' => '❄️',
                            'Thunderstorm' => '⛈️',
                            default => '🌤️',
                        };
                    @endphp
                    <div class="banner-weather-pill">
                        <span>{{ $bwIcon }}</span>
                        <span>{{ $destinationWeather['city'] }}: {{ $destinationWeather['temperature'] }}&deg;C &bull; {{ $destinationWeather['condition'] }}</span>
                    </div>
                @endif
            </div>
            <h2>Welcome to <span class="title-orange">CargoTrace!</span></h2>
            @if(auth()->user()->role === 'customer')
                <p>Customer Portal: Track your active deliveries, check destination weather, and view real-time shipment milestones.</p>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('tracking.index') }}" class="banner-btn">Track My Package &rarr;</a>
                    <a href="{{ route('shipments.index') }}" class="banner-btn">My Shipments</a>
                </div>
            @elseif(auth()->user()->role === 'operator')
                <p>Operations Console: Manage active shipments, update live tracking checkpoints, resolve exceptions, and monitor carriers.</p>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('shipments.index') }}" class="banner-btn">Manage Shipments &rarr;</a>
                    <a href="{{ route('exceptions.index') }}" class="banner-btn">Handle Exceptions</a>
                </div>
            @else
                <p>Global Shipment Visibility &amp; Tracking Platform. Track, monitor, and manage your shipments around the world.</p>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('tracking.index') }}" class="banner-btn">Track Shipment &rarr;</a>
                    <a href="{{ route('users.index') }}" class="banner-btn">Manage Users</a>
                </div>
            @endif
        </div>

        {{-- Spinning 3D Globe + Orbiting Airplane Stage --}}
        <div class="banner-globe-stage" aria-hidden="true">
            <div class="banner-orbit">
                <svg class="banner-orbit-plane" width="28" height="28" viewBox="0 0 24 24" fill="#FFFFFF">
                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
            </div>
            <div class="banner-globe-wrap">
                <div id="bannerGlobe"></div>
            </div>
        </div>

        {{-- Sea & Container Ship --}}
        <div class="banner-sea" aria-hidden="true">
            <div class="banner-waves"></div>
        </div>
        <svg class="banner-ship" aria-hidden="true" width="68" height="30" viewBox="0 0 80 34" fill="none">
            <path d="M4 22H74L67 31H12L4 22Z" fill="#0F172A"/>
            <path d="M8 22H70V25H8V22Z" fill="#DC2626"/>
            <rect x="16" y="13" width="12" height="9" rx="1" fill="#F97316"/>
            <rect x="30" y="13" width="12" height="9" rx="1" fill="#2563EB"/>
            <rect x="44" y="13" width="11" height="9" rx="1" fill="#16A34A"/>
            <rect x="57" y="8" width="9" height="14" rx="1" fill="#F8FAFC"/>
            <rect x="59" y="10" width="5" height="3" fill="#38BDF8"/>
            <rect x="60" y="4" width="3" height="4" fill="#DC2626"/>
        </svg>

        {{-- Asphalt Road & Cargo Truck --}}
        <div class="banner-road" aria-hidden="true">
            <div class="banner-road-dashes"></div>
        </div>
        <svg class="banner-truck" aria-hidden="true" width="64" height="28" viewBox="0 0 76 32" fill="none">
            <rect x="4" y="6" width="42" height="17" rx="2" fill="#FFFBF7"/>
            <rect x="4" y="6" width="42" height="5" rx="1" fill="#EA580C"/>
            <path d="M46 11H62L69 17V23H46V11Z" fill="#DC2626"/>
            <path d="M50 13H60L65 17H50V13Z" fill="#BAE6FD"/>
            <circle cx="17" cy="25" r="4.5" fill="#0F172A" stroke="#E2E8F0" stroke-width="1.5"/>
            <circle cx="37" cy="25" r="4.5" fill="#0F172A" stroke="#E2E8F0" stroke-width="1.5"/>
            <circle cx="60" cy="25" r="4.5" fill="#0F172A" stroke="#E2E8F0" stroke-width="1.5"/>
        </svg>
    </section>

    {{-- 4 STAT CARDS --}}
    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon icon-red">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                </div>
                <div class="stat-info">
                    <span>Total Shipments</span>
                    <strong>{{ number_format($totalShipments) }}</strong>
                    <div class="stat-meta">&uarr; +12% from last period</div>
                </div>
            </div>
            <svg class="stat-spark" viewBox="0 0 80 40" fill="none">
                <path d="M2 34 C15 32, 22 20, 34 22 C46 24, 52 12, 64 14 C70 15, 74 8, 78 6 L78 38 L2 38 Z" fill="rgba(220,38,38,0.14)"/>
                <path d="M2 34 C15 32, 22 20, 34 22 C46 24, 52 12, 64 14 C70 15, 74 8, 78 6" stroke="#DC2626" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon icon-green">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="stat-info">
                    <span>Delivered</span>
                    <strong>{{ number_format($delivered) }}</strong>
                    <div class="stat-meta">&uarr; +15% from last period</div>
                </div>
            </div>
            <svg class="stat-spark" viewBox="0 0 80 40" fill="none">
                <path d="M2 32 C16 30, 24 24, 36 25 C48 26, 56 14, 68 12 C73 11, 76 7, 78 5 L78 38 L2 38 Z" fill="rgba(22,163,74,0.14)"/>
                <path d="M2 32 C16 30, 24 24, 36 25 C48 26, 56 14, 68 12 C73 11, 76 7, 78 5" stroke="#16A34A" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon icon-blue">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <div class="stat-info">
                    <span>In Transit</span>
                    <strong>{{ number_format($inTransit) }}</strong>
                    <div class="stat-meta">&uarr; +8% from last period</div>
                </div>
            </div>
            <svg class="stat-spark" viewBox="0 0 80 40" fill="none">
                <path d="M2 35 C14 33, 25 22, 36 26 C46 29, 55 16, 66 15 C72 14, 75 9, 78 7 L78 38 L2 38 Z" fill="rgba(37,99,235,0.14)"/>
                <path d="M2 35 C14 33, 25 22, 36 26 C46 29, 55 16, 66 15 C72 14, 75 9, 78 7" stroke="#2563EB" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon icon-orange">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                </div>
                <div class="stat-info">
                    <span>Pending</span>
                    <strong>{{ number_format($pendingCount) }}</strong>
                    <div class="stat-meta">&uarr; +5% from last period</div>
                </div>
            </div>
            <svg class="stat-spark" viewBox="0 0 80 40" fill="none">
                <path d="M2 34 C15 30, 26 24, 38 25 C50 26, 58 17, 68 15 C73 14, 76 10, 78 8 L78 38 L2 38 Z" fill="rgba(249,115,22,0.16)"/>
                <path d="M2 34 C15 30, 26 24, 38 25 C50 26, 58 17, 68 15 C73 14, 76 10, 78 8" stroke="#F97316" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
    </section>

    {{-- WEATHER FORECAST CARD (Full Width, Interactive Hub Switcher + Freight Advisory) --}}
    @php
        $dw = $destinationWeather ?? ['city' => 'Jakarta', 'country' => 'Indonesia', 'temperature' => '--', 'windspeed' => '--', 'condition' => 'Clear Sky'];
        $dwIcon = match($dw['condition']) {
            'Clear Sky'     => '☀️', 'Partly Cloudy' => '⛅',
            'Foggy'         => '🌫️', 'Rainy'         => '🌧️',
            'Snowy'         => '❄️', 'Thunderstorm'  => '⛈️',
            default         => '🌤️',
        };
        $isCaution = in_array($dw['condition'], ['Rainy', 'Thunderstorm', 'Foggy'], true) || (is_numeric($dw['windspeed']) && (float)$dw['windspeed'] >= 35);
    @endphp
    <section style="margin-bottom:16px;">
        <div style="background:linear-gradient(105deg,#FFF7ED 0%,#FFEDD5 55%,#FEF3C7 100%);border:1px solid #FED7AA;border-radius:16px;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;box-shadow:0 4px 14px rgba(234,88,12,0.07);">
            <div style="display:flex;align-items:center;gap:14px;">
                <div id="dwIconBox" style="width:52px;height:52px;border-radius:14px;background:#FFFFFF;border:1.5px solid #FED7AA;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0;box-shadow:0 2px 8px rgba(234,88,12,0.1);">
                    {{ $dwIcon }}
                </div>
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:2px;">
                        <span style="font-size:11px;font-weight:700;color:#C2410C;text-transform:uppercase;letter-spacing:0.8px;">🌍 Destination Weather Forecast</span>
                        <span id="dwAdvisory" style="font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:999px;{{ $isCaution ? 'background:#FEE2E2;color:#B91C1C;' : 'background:#DCFCE7;color:#15803D;' }}">
                            {{ $isCaution ? '⚠️ Freight Caution' : '✅ Optimal for Freight' }}
                        </span>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <span id="dwCityTitle" style="font-size:15px;font-weight:800;color:#2B1912;">{{ $dw['city'] }}, {{ $dw['country'] }}</span>
                        <select id="weatherCitySelect" style="padding:3px 8px;border:1px solid #FDBA74;border-radius:8px;background:#FFFFFF;font-size:11px;font-weight:700;color:#EA580C;cursor:pointer;">
                            @if(!empty($destinationWeather))
                                <option value="{{ $destinationWeather['city'] }}, {{ $destinationWeather['country'] }}">{{ $destinationWeather['city'] }}, {{ $destinationWeather['country'] }} (Active)</option>
                            @endif
                            <option value="-6.2088,106.8456,Jakarta,Indonesia">Jakarta, Indonesia</option>
                            <option value="35.6762,139.6503,Tokyo,Japan">Tokyo, Japan</option>
                            <option value="1.3521,103.8198,Singapore,Singapore">Singapore</option>
                            <option value="3.1390,101.6869,Kuala Lumpur,Malaysia">Kuala Lumpur, Malaysia</option>
                            <option value="13.7563,100.5018,Bangkok,Thailand">Bangkok, Thailand</option>
                            <option value="31.2304,121.4737,Shanghai,China">Shanghai, China</option>
                            <option value="51.9244,4.4777,Rotterdam,Netherlands">Rotterdam, Netherlands</option>
                            <option value="33.7405,-118.2720,Los Angeles,USA">Los Angeles, USA</option>
                        </select>
                    </div>
                    <div id="dwMeta" style="font-size:11.5px;color:#6E5246;font-weight:600;margin-top:2px;">{{ $dw['condition'] }} &bull; Live via Open-Meteo</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:22px;flex-wrap:wrap;">
                <div style="text-align:center;">
                    <div style="font-size:11px;font-weight:600;color:#9A6B56;margin-bottom:2px;">Temperature</div>
                    <div id="dwTemp" style="font-size:26px;font-weight:900;color:#DC2626;line-height:1;">{{ $dw['temperature'] }}&deg;<span style="font-size:15px;">C</span></div>
                </div>
                <div style="width:1px;height:38px;background:#FED7AA;"></div>
                <div style="text-align:center;">
                    <div style="font-size:11px;font-weight:600;color:#9A6B56;margin-bottom:2px;">Wind Speed</div>
                    <div id="dwWind" style="font-size:17px;font-weight:800;color:#EA580C;">{{ $dw['windspeed'] }}<span style="font-size:12px;font-weight:600;color:#9A6B56;"> km/h</span></div>
                </div>
                <div style="width:1px;height:38px;background:#FED7AA;"></div>
                <div style="text-align:center;">
                    <div style="font-size:11px;font-weight:600;color:#9A6B56;margin-bottom:2px;">Condition</div>
                    <div id="dwCond" style="font-size:13.5px;font-weight:800;color:#2B1912;">{{ $dw['condition'] }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ROUTE GROUP CONFIGURATION & KPI (GROUPS A, B, C) --}}
    @if(!empty($routeGroups))
    <section style="margin-bottom:16px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;gap:10px;flex-wrap:wrap;">
            <div style="font-size:14px;font-weight:800;color:#2B1912;">Route Group Configuration &amp; KPI</div>
            <div style="font-size:11.5px;color:#6E5246;font-weight:600;">Group A (Europe) &bull; Group B (North America) &bull; Group C (Australia)</div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:14px;">
            @foreach($routeGroups as $rg)
                <div style="background:#FFFFFF;border:1px solid #FDE4D2;border-left:5px solid {{ $rg['color'] }};border-radius:14px;padding:14px 16px;box-shadow:0 4px 14px rgba(154,52,18,0.05);">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <span style="font-size:14px;font-weight:800;color:#2B1912;">{{ $rg['code'] }}</span>
                        <span style="font-size:11px;font-weight:800;padding:3px 10px;border-radius:999px;background:#FFF7ED;color:{{ $rg['color'] }};border:1px solid #FED7AA;">{{ $rg['kpi_value'] }}</span>
                    </div>
                    <div style="font-size:12px;color:#4B362E;line-height:1.65;">
                        <div><strong>Route:</strong> <span>{{ $rg['route'] }}</span></div>
                        <div><strong>Delay Threshold:</strong> <span>{{ $rg['threshold'] }}</span></div>
                        <div><strong>Main Exception:</strong> <span>{{ $rg['exception'] }}</span></div>
                        <div><strong>KPI:</strong> <span>{{ $rg['kpi_label'] }}</span></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- MIDDLE: ROUTE OVERVIEW (3D GLOBE + WEATHER) + RECENT SHIPMENTS --}}
    <section class="mid-grid">
        <div class="card">
            <div class="card-hdr">
                <h3>
                    <svg width="16" height="16" fill="#DC2626" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/></svg>
                    Shipment Route Overview
                </h3>
                <span class="live-pill">&bull; Live Tracking</span>
            </div>

            <div class="globe-stage">
                <div id="globeViz"></div>
                <div class="globe-search-box">
                    <input type="text" id="globeCountrySearch" list="countrySuggestions" placeholder="Track country / city...">
                    <datalist id="countrySuggestions">
                        <option value="Indonesia"><option value="Japan"><option value="Singapore">
                        <option value="Malaysia"><option value="Thailand"><option value="China">
                        <option value="South Korea"><option value="India"><option value="Australia">
                        <option value="United States"><option value="United Kingdom"><option value="Germany">
                        <option value="France"><option value="Netherlands"><option value="UAE">
                        <option value="Saudi Arabia"><option value="Brazil"><option value="Canada">
                    </datalist>
                    <button type="button" id="btnGlobeSearch">Track</button>
                </div>
                <div class="globe-legend">
                    <div class="legend-item"><span class="legend-dot" style="background:#22C55E;"></span> Origin</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#3B82F6;"></span> Checkpoint</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#EF4444;"></span> Destination</div>
                    <div class="legend-item" style="margin-top:2px;padding-top:3px;border-top:1px solid #FDE4D2;">🚢 Ship &bull; ✈️ Plane &bull; 🚛 Truck</div>
                </div>
                <div class="globe-controls">
                    <button type="button" id="btnToggleRotate" class="globe-ctrl-btn" aria-label="Pause/Resume Rotation" title="Pause / Resume Rotation">&#10074;&#10074;</button>
                    <button type="button" id="btnZoomIn" class="globe-ctrl-btn" aria-label="Zoom In" title="Zoom In">+</button>
                    <button type="button" id="btnZoomOut" class="globe-ctrl-btn" aria-label="Zoom Out" title="Zoom Out">&minus;</button>
                    <button type="button" id="btnDeepZoom" class="globe-ctrl-btn" aria-label="Street Map" title="Open Street-Level Detail Map" style="font-size:12px;">🗺️</button>
                    <button type="button" id="btnResetGlobe" class="globe-ctrl-btn globe-reset-btn" aria-label="Reset View" title="Reset View">Reset</button>
                </div>
                <div id="globeZoomBadge" style="position:absolute;bottom:10px;left:10px;z-index:10;background:rgba(15,26,46,0.78);color:#E2E8F0;font-size:10px;font-weight:700;padding:4px 9px;border-radius:999px;pointer-events:none;border:1px solid rgba(255,255,255,0.14);">
                    🌐 Drag 360° &bull; Zoom: Global
                </div>
                <div id="globePinPopup"></div>
            </div>

            {{-- Destination Weather Forecast (Open-Meteo) --}}
            <div class="weather-strip">
                @if(!empty($destinationWeather))
                    @php
                        $wIcon = match($destinationWeather['condition']) {
                            'Clear Sky' => '☀️',
                            'Partly Cloudy' => '⛅',
                            'Foggy' => '🌫️',
                            'Rainy' => '🌧️',
                            'Snowy' => '❄️',
                            'Thunderstorm' => '⛈️',
                            default => '🌤️',
                        };
                    @endphp
                    <div class="weather-left">
                        <div class="weather-badge-icon">{{ $wIcon }}</div>
                        <div>
                            <div class="weather-city">Weather Forecast: {{ $destinationWeather['city'] }}, {{ $destinationWeather['country'] }}</div>
                            <div class="weather-cond">{{ $destinationWeather['condition'] }} &bull; Live Open-Meteo</div>
                        </div>
                    </div>
                    <div>
                        <div class="weather-temp">{{ $destinationWeather['temperature'] }}&deg;C</div>
                        <div class="weather-wind">Wind {{ $destinationWeather['windspeed'] }} km/h</div>
                    </div>
                @else
                    <div class="weather-left">
                        <div class="weather-badge-icon">🌤️</div>
                        <div>
                            <div class="weather-city">Destination Weather Forecast</div>
                            <div class="weather-cond">Live Open-Meteo weather will appear when shipment coordinates are available.</div>
                        </div>
                    </div>
                    <div class="weather-wind">Standby</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-hdr">
                <h3>
                    <svg width="16" height="16" fill="none" stroke="#DC2626" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Recent Shipments
                </h3>
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                    <a href="{{ route('shipments.export.csv') }}" class="link-view-pill" title="Export CSV / Excel">📥 Export CSV</a>
                    <button type="button" onclick="window.print()" class="link-view-pill" style="cursor:pointer;" title="Print / Save PDF">🖨️ Export PDF</button>
                    <a href="{{ route('shipments.index') }}" class="link-view-pill">View All &rarr;</a>
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Shipment Number</th>
                            <th>Customer</th>
                            <th>Carrier</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentShipments as $shipment)
                        <tr>
                            <td><a href="{{ route('shipments.show', $shipment->id) }}" style="color:#2B1912;font-weight:700;text-decoration:none;">{{ $shipment->shipment_number }}</a></td>
                            <td>{{ $shipment->customer->name ?? '-' }}</td>
                            <td style="font-weight:600;">{{ $shipment->carrier->name ?? '-' }}</td>
                            <td>{{ $shipment->origin->city ?? '-' }}, {{ $shipment->origin->country ?? '' }}</td>
                            <td>{{ $shipment->destination->city ?? '-' }}, {{ $shipment->destination->country ?? '' }}</td>
                            <td>
                                @php
                                    $st = $shipment->status;
                                    $cls = match(true) {
                                        $st === 'IN_TRANSIT' => 'st-in-transit',
                                        $st === 'DELIVERED'  => 'st-delivered',
                                        in_array($st, ['CREATED','BOOKED','PICKED_UP']) => 'st-pending',
                                        default => 'st-failed',
                                    };
                                    $lbl = match(true) {
                                        $st === 'IN_TRANSIT' => 'In Transit',
                                        $st === 'DELIVERED'  => 'Delivered',
                                        in_array($st, ['CREATED','BOOKED','PICKED_UP']) => 'Pending',
                                        default => ucfirst(strtolower(str_replace('_',' ',$st))),
                                    };
                                @endphp
                                <span class="badge-status {{ $cls }}">{{ $lbl }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="text-align:center;color:#9A6B56;">No shipments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- BOTTOM: PERFORMANCE LINE CHART + DONUT CHART --}}
    <section class="bottom-grid">
        <div class="card">
            <div class="perf-hdr-wrap">
                <h3 style="font-size:14.5px;font-weight:800;color:#2B1912;display:flex;align-items:center;gap:7px;">
                    <svg width="16" height="16" fill="#DC2626" viewBox="0 0 24 24"><path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/></svg>
                    Shipment Performance
                </h3>
                <div class="perf-legend">
                    <div class="perf-legend-item"><span class="legend-dot" style="background:#2563EB;"></span> Total Shipments</div>
                    <div class="perf-legend-item"><span class="legend-dot" style="background:#16A34A;"></span> Delivered</div>
                    <div class="perf-legend-item"><span class="legend-dot" style="background:#F97316;"></span> Pending</div>
                </div>
                <div class="range-pills">
                    <button type="button" class="range-pill" data-range="7">7D</button>
                    <button type="button" class="range-pill active" data-range="30">30D</button>
                    <button type="button" class="range-pill" data-range="90">90D</button>
                </div>
            </div>
            <canvas id="perfChart" height="118"></canvas>
        </div>

        <div class="card">
            <div class="card-hdr">
                <h3>
                    <svg width="16" height="16" fill="#DC2626" viewBox="0 0 24 24"><path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/></svg>
                    Shipment Status
                </h3>
            </div>
            <div class="donut-layout">
                <div class="donut-box">
                    <canvas id="donutChart"></canvas>
                    <div class="donut-center">
                        <strong>{{ number_format($totalShipments) }}</strong>
                        <span>Total</span>
                    </div>
                </div>
                <div class="status-list">
                    @php
                        $safe = max(1, $totalShipments);
                        $pDel = round(($delivered / $safe) * 100);
                        $pTra = round(($inTransit / $safe) * 100);
                        $pPen = round(($pendingCount / $safe) * 100);
                    @endphp
                    <div class="status-row">
                        <span class="status-left"><span class="legend-dot" style="background:#16A34A;"></span> Delivered</span>
                        <span class="status-pct">{{ $pDel }}% ({{ number_format($delivered) }})</span>
                    </div>
                    <div class="status-row">
                        <span class="status-left"><span class="legend-dot" style="background:#2563EB;"></span> In Transit</span>
                        <span class="status-pct">{{ $pTra }}% ({{ number_format($inTransit) }})</span>
                    </div>
                    <div class="status-row">
                        <span class="status-left"><span class="legend-dot" style="background:#F97316;"></span> Pending</span>
                        <span class="status-pct">{{ $pPen }}% ({{ number_format($pendingCount) }})</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
<script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js"></script>
<script src="{{ asset('js/globe3d.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
// ===== 1. INTERACTIVE 3D GLOBE (Shipment Route Overview) =====
const globeRoutes = @json($globeRoutes);
const mapPoints = @json($mapPoints);
const globeEl = document.getElementById('globeViz');
const popupEl = document.getElementById('globePinPopup');

const arcsData = globeRoutes.map(r => ({
    startLat: r.origin.lat,
    startLng: r.origin.lng,
    endLat: r.destination.lat,
    endLng: r.destination.lng,
    shipment: r.shipment_number,
    routeText: r.origin.city + ' → ' + r.destination.city,
    status: r.status,
    color: ['#22C55E','#3B82F6','#EF4444']
}));

const pointsData = mapPoints.map(p => ({
    lat: p.lat, lng: p.lng,
    shipmentId: p.id,
    shipment: p.shipment,
    label: p.label,
    city: p.city,
    country: p.country,
    status: p.status,
    carrier: p.carrier,
    type: p.type,
    color: p.type === 'origin' ? '#22C55E' : (p.type === 'destination' ? '#EF4444' : '#3B82F6'),
    size: p.type === 'tracking' ? 0.36 : 0.48
}));

const initPov = pointsData.length > 0
    ? { lat: pointsData[0].lat, lng: pointsData[0].lng, altitude: 1.9 }
    : { lat: -2, lng: 112, altitude: 2.0 };

const globeStageEl = globeEl.parentElement;
const initW = Math.max(280, globeStageEl.clientWidth || globeEl.clientWidth || 440);
const initH = Math.max(220, globeStageEl.clientHeight || globeEl.clientHeight || 235);

const dashboardLabels = [
    ...(window.CARGO_GEO_DATA?.seas || []),
    ...(window.CARGO_GEO_DATA?.regions || []),
    ...pointsData.map(p => ({
        lat: p.lat,
        lng: p.lng,
        label: p.city ? (p.city + ', ' + p.country) : p.label,
        type: p.type
    }))
];

function getScaledLabelSize(d, alt) {
    const scale = Math.max(0.22, Math.min(1.15, (alt || 1.9) * 0.55));
    if (d.type === 'sea') return 1.15 * scale;
    if (d.type === 'country') return 0.9 * scale;
    if (d.type === 'region') return 0.78 * scale;
    if (d.type === 'port') return 0.66 * scale;
    return 0.72 * scale;
}

let allDashboardLabels = [...dashboardLabels];
function updateDashboardZoomLabels(alt) {
    const curAlt = typeof alt === 'number' ? alt : (world.pointOfView()?.altitude || 1.9);
    const filtered = typeof window.filterLabelsByZoom === 'function'
        ? window.filterLabelsByZoom(allDashboardLabels, curAlt)
        : allDashboardLabels;
    world
        .labelsData(filtered)
        .labelSize(d => getScaledLabelSize(d, curAlt));
    const badge = document.getElementById('globeZoomBadge');
    if (badge) {
        const lvl = curAlt <= 1.25 ? 'Local Ports & Cities' : (curAlt <= 2.1 ? 'Regional Detail' : 'Global');
        badge.textContent = '🌐 Drag 360° • Zoom: ' + lvl;
    }
}

let hoveredPoly = null;
const world = Globe()(globeEl)
    .width(initW)
    .height(initH)
    .backgroundColor('rgba(0,0,0,0)')
    .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-day.jpg')
    .bumpImageUrl('https://unpkg.com/three-globe/example/img/earth-topology.png')
    .showGraticules(true)
    .atmosphereColor('#38BDF8')
    .atmosphereAltitude(0.16)
    .arcsData(arcsData)
    .arcColor('color')
    .arcDashLength(0.4)
    .arcDashGap(0.2)
    .arcDashAnimateTime(1800)
    .arcStroke(0.9)
    .arcLabel(d => '<div style="background:#2B1912;color:#FFF;padding:5px 9px;border-radius:7px;font-size:11px;"><strong>'+d.shipment+'</strong><br>'+d.routeText+'</div>')
    .pointsData(pointsData)
    .pointColor('color')
    .pointAltitude(0.06)
    .pointRadius('size')
    .pointLabel(d => '<div style="background:#2B1912;color:#FFF;padding:5px 9px;border-radius:7px;font-size:11px;"><strong>'+d.shipment+'</strong> ('+d.label+')<br>'+d.city+', '+d.country+'</div>')
    .labelsData(typeof window.filterLabelsByZoom === 'function' ? window.filterLabelsByZoom(allDashboardLabels, initPov.altitude) : allDashboardLabels)
    .labelLat('lat')
    .labelLng('lng')
    .labelText('label')
    .labelSize(d => getScaledLabelSize(d, initPov.altitude))
    .labelDotRadius(d => (d.type === 'sea' || d.type === 'country' || d.type === 'region') ? 0 : 0.22)
    .labelColor(d => d.type === 'sea' ? 'rgba(186,230,253,0.92)' : (d.type === 'country' ? 'rgba(254,243,199,0.94)' : (d.type === 'port' ? '#FDBA74' : '#FFFFFF')))
    .labelResolution(2)
    .onPointClick(d => {
        popupEl.innerHTML = '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;"><strong style="color:#DC2626;">'+d.shipment+'</strong><button onclick="document.getElementById(\'globePinPopup\').style.display=\'none\'" style="border:none;background:none;font-weight:800;cursor:pointer;color:#6E5246;">&times;</button></div><div><strong>'+d.label+':</strong> '+d.city+', '+d.country+'</div><div style="color:#6E5246;margin:2px 0 5px;">Carrier: '+d.carrier+' &bull; '+d.status.replace('_',' ')+'</div><a href="/shipments/'+d.shipmentId+'" style="color:#EA580C;font-weight:700;text-decoration:none;">View Detail &rarr;</a>';
        popupEl.style.display = 'block';
        world.pointOfView({ lat: d.lat, lng: d.lng, altitude: 1.15 }, 600);
    });

if (typeof window.loadWorldCountries === 'function') {
    window.loadWorldCountries().then(features => {
        if (!features.length) return;
        const countryLabels = features
            .filter(f => f.properties && f.properties.name)
            .map(f => {
                const c = window.getGeoCentroid(f);
                return { lat: c.lat, lng: c.lng, label: f.properties.name, type: 'country', tier: 1 };
            });
        allDashboardLabels = [...dashboardLabels, ...countryLabels];
        updateDashboardZoomLabels(world.pointOfView()?.altitude || initPov.altitude);
        world
            .polygonsData(features)
            .polygonCapColor(d => d === hoveredPoly ? 'rgba(251,146,60,0.35)' : 'rgba(255,255,255,0.01)')
            .polygonSideColor(() => 'rgba(255,255,255,0.04)')
            .polygonStrokeColor(() => 'rgba(255,255,255,0.3)')
            .polygonAltitude(d => d === hoveredPoly ? 0.015 : 0.005)
            .polygonLabel(({ properties: d }) => '<div style="background:#2B1912;color:#FFF;padding:4px 8px;border-radius:6px;font-size:11px;"><strong>' + (d.name || 'Region') + '</strong><br><span style="color:#FDBA74;">Click for region &amp; port info</span></div>')
            .onPolygonHover(hoverD => {
                hoveredPoly = hoverD;
                world.polygonAltitude(d => d === hoveredPoly ? 0.015 : 0.005)
                     .polygonCapColor(d => d === hoveredPoly ? 'rgba(251,146,60,0.35)' : 'rgba(255,255,255,0.01)');
            })
            .onPolygonClick((poly, event, coords) => {
                const rawName = (poly.properties && poly.properties.name) ? poly.properties.name : 'Unknown Region';
                const key = rawName.toLowerCase();
                const meta = (window.CARGO_GEO_DATA?.countries || {})[key];
                const clickLat = coords && typeof coords.lat === 'number' ? +coords.lat.toFixed(3) : (meta ? meta.lat : 0);
                const clickLng = coords && typeof coords.lng === 'number' ? +coords.lng.toFixed(3) : (meta ? meta.lng : 0);
                const capital = meta ? meta.capital : 'N/A';
                const ports = meta ? meta.ports : 'Regional Maritime / Air Hub';
                ctrl.autoRotate = false;
                world.pointOfView({ lat: clickLat, lng: clickLng, altitude: 0.9 }, 650);
                popupEl.innerHTML =
                    '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">' +
                    '<strong style="color:#DC2626;">🌍 ' + rawName + '</strong>' +
                    '<button onclick="document.getElementById(\'globePinPopup\').style.display=\'none\'" style="border:none;background:none;font-weight:800;cursor:pointer;color:#6E5246;">&times;</button>' +
                    '</div>' +
                    '<div id="geoClickedPlace" style="font-weight:700;color:#EA580C;margin-bottom:2px;">Memuat nama daerah...</div>' +
                    '<div><strong>Capital:</strong> ' + capital + '</div>' +
                    '<div><strong>Coords:</strong> ' + clickLat + ', ' + clickLng + '</div>' +
                    '<div style="margin-top:3px;color:#6E5246;"><strong>Ports:</strong> ' + ports + '</div>';
                popupEl.style.display = 'block';

                fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + clickLat + '&lon=' + clickLng + '&zoom=8')
                    .then(r => r.json())
                    .then(geo => {
                        const el = document.getElementById('geoClickedPlace');
                        if (!el) return;
                        const a = geo.address || {};
                        const place = a.city || a.town || a.county || a.state || a.region || '';
                        el.textContent = place ? ('📍 Daerah: ' + place) : ('📍 Wilayah: ' + rawName);
                    })
                    .catch(() => {
                        const el = document.getElementById('geoClickedPlace');
                        if (el) el.textContent = '📍 Wilayah: ' + rawName;
                    });
            });
    });
}

try {
    if (typeof THREE !== 'undefined') {
        world.scene().add(new THREE.AmbientLight(0xffffff, 1.45));
    }
} catch (e) {}

// Country coordinate lookup for tracking by country name on the 3D globe
const COUNTRY_COORDS = {
    'indonesia': { lat: -2.5, lng: 118.0, name: 'Indonesia' },
    'japan': { lat: 36.2, lng: 138.2, name: 'Japan' },
    'jepang': { lat: 36.2, lng: 138.2, name: 'Japan' },
    'singapore': { lat: 1.35, lng: 103.8, name: 'Singapore' },
    'singapura': { lat: 1.35, lng: 103.8, name: 'Singapore' },
    'malaysia': { lat: 4.2, lng: 101.9, name: 'Malaysia' },
    'thailand': { lat: 15.8, lng: 100.9, name: 'Thailand' },
    'vietnam': { lat: 14.0, lng: 108.2, name: 'Vietnam' },
    'philippines': { lat: 12.8, lng: 121.7, name: 'Philippines' },
    'filipina': { lat: 12.8, lng: 121.7, name: 'Philippines' },
    'china': { lat: 35.8, lng: 104.1, name: 'China' },
    'tiongkok': { lat: 35.8, lng: 104.1, name: 'China' },
    'south korea': { lat: 35.9, lng: 127.7, name: 'South Korea' },
    'korea': { lat: 35.9, lng: 127.7, name: 'South Korea' },
    'india': { lat: 20.5, lng: 78.9, name: 'India' },
    'australia': { lat: -25.2, lng: 133.7, name: 'Australia' },
    'united states': { lat: 37.0, lng: -95.7, name: 'United States' },
    'usa': { lat: 37.0, lng: -95.7, name: 'United States' },
    'amerika': { lat: 37.0, lng: -95.7, name: 'United States' },
    'united kingdom': { lat: 55.3, lng: -3.4, name: 'United Kingdom' },
    'uk': { lat: 55.3, lng: -3.4, name: 'United Kingdom' },
    'inggris': { lat: 55.3, lng: -3.4, name: 'United Kingdom' },
    'germany': { lat: 51.1, lng: 10.4, name: 'Germany' },
    'jerman': { lat: 51.1, lng: 10.4, name: 'Germany' },
    'france': { lat: 46.2, lng: 2.2, name: 'France' },
    'prancis': { lat: 46.2, lng: 2.2, name: 'France' },
    'netherlands': { lat: 52.1, lng: 5.2, name: 'Netherlands' },
    'belanda': { lat: 52.1, lng: 5.2, name: 'Netherlands' },
    'uae': { lat: 23.4, lng: 53.8, name: 'United Arab Emirates' },
    'saudi arabia': { lat: 23.8, lng: 45.0, name: 'Saudi Arabia' },
    'brazil': { lat: -14.2, lng: -51.9, name: 'Brazil' },
    'canada': { lat: 56.1, lng: -106.3, name: 'Canada' },
    'taiwan': { lat: 23.6, lng: 120.9, name: 'Taiwan' },
    'hong kong': { lat: 22.3, lng: 114.1, name: 'Hong Kong' }
};

function trackCountryOnGlobe() {
    const q = (document.getElementById('globeCountrySearch')?.value || '').trim().toLowerCase();
    if (!q) return;

    ctrl.autoRotate = false;
    const matchedPoints = pointsData.filter(p =>
        (p.country && p.country.toLowerCase().includes(q)) ||
        (p.city && p.city.toLowerCase().includes(q))
    );

    if (matchedPoints.length > 0) {
        const pt = matchedPoints[0];
        world.pointOfView({ lat: pt.lat, lng: pt.lng, altitude: 1.35 }, 750);
        popupEl.innerHTML = '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;"><strong style="color:#DC2626;">' + pt.city + ', ' + pt.country + '</strong><button onclick="document.getElementById(\'globePinPopup\').style.display=\'none\'" style="border:none;background:none;font-weight:800;cursor:pointer;color:#6E5246;">&times;</button></div><div><strong>' + pt.shipment + '</strong> (' + pt.label + ')</div><div style="color:#6E5246;margin:2px 0 5px;">Carrier: ' + pt.carrier + ' &bull; ' + pt.status.replace('_',' ') + '</div><a href="/shipments/' + pt.shipmentId + '" style="color:#EA580C;font-weight:700;text-decoration:none;">View Detail &rarr;</a>';
        popupEl.style.display = 'block';
        return;
    }

    const countryHit = COUNTRY_COORDS[q] || Object.entries(COUNTRY_COORDS).find(([k]) => k.includes(q))?.[1];
    if (countryHit) {
        world.pointOfView({ lat: countryHit.lat, lng: countryHit.lng, altitude: 1.45 }, 750);
        popupEl.innerHTML = '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;"><strong style="color:#DC2626;">📍 ' + countryHit.name + '</strong><button onclick="document.getElementById(\'globePinPopup\').style.display=\'none\'" style="border:none;background:none;font-weight:800;cursor:pointer;color:#6E5246;">&times;</button></div><div style="color:#6E5246;">Coords: ' + countryHit.lat + ', ' + countryHit.lng + '</div>';
        popupEl.style.display = 'block';
    } else {
        popupEl.innerHTML = '<div style="display:flex;justify-content:space-between;align-items:center;"><strong style="color:#DC2626;">Not found</strong><button onclick="document.getElementById(\'globePinPopup\').style.display=\'none\'" style="border:none;background:none;font-weight:800;cursor:pointer;color:#6E5246;">&times;</button></div><div style="color:#6E5246;">Try: Indonesia, Japan, Singapore, China, USA</div>';
        popupEl.style.display = 'block';
    }
}

document.getElementById('btnGlobeSearch')?.addEventListener('click', trackCountryOnGlobe);
document.getElementById('globeCountrySearch')?.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); trackCountryOnGlobe(); }
});

world.pointOfView(initPov);
const ctrl = world.controls();
ctrl.enableZoom = true;
ctrl.enableRotate = true;
ctrl.autoRotate = true;
ctrl.autoRotateSpeed = 0.55;
ctrl.minDistance = 108;
ctrl.maxDistance = 480;

let lastLabelAlt = initPov.altitude;
let labelZoomTimer = null;
ctrl.addEventListener('change', () => {
    const curAlt = world.pointOfView().altitude;
    if (Math.abs(curAlt - lastLabelAlt) > 0.12 && !labelZoomTimer) {
        labelZoomTimer = setTimeout(() => {
            lastLabelAlt = world.pointOfView().altitude;
            updateDashboardZoomLabels(lastLabelAlt);
            labelZoomTimer = null;
        }, 140);
    }
});

if (typeof window.startRouteVehicleAnimation === 'function') {
    window.startRouteVehicleAnimation(world, globeRoutes, d => {
        ctrl.autoRotate = false;
        const modeText = d.mode === 'ship' ? 'Sea Freight (Ship)' : (d.mode === 'truck' ? 'Land Freight (Truck)' : 'Air Freight (Plane)');
        popupEl.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;"><strong style="color:#DC2626;">' + d.icon + ' ' + d.shipment + '</strong><button onclick="document.getElementById(\'globePinPopup\').style.display=\'none\'" style="border:none;background:none;font-weight:800;cursor:pointer;color:#6E5246;">&times;</button></div>' +
            '<div><strong>Route:</strong> ' + d.originCity + ' &rarr; ' + d.destCity + ', ' + d.destCountry + '</div>' +
            '<div style="color:#6E5246;margin:2px 0 5px;">' + modeText + ' &bull; ' + d.carrier + '</div>' +
            '<a href="/shipments/' + d.id + '" style="color:#EA580C;font-weight:700;text-decoration:none;">View Detail &rarr;</a>';
        popupEl.style.display = 'block';
        world.pointOfView({ lat: d.lat, lng: d.lng, altitude: 1.1 }, 600);
    });
}

globeEl.addEventListener('mouseenter', () => { ctrl.autoRotate = false; });
globeEl.addEventListener('mouseleave', () => { ctrl.autoRotate = true; });
globeEl.addEventListener('touchstart', () => { ctrl.autoRotate = false; }, { passive: true });

document.getElementById('btnZoomIn').addEventListener('click', () => {
    const p = world.pointOfView();
    const nextAlt = Math.max(0.18, p.altitude * 0.72);
    world.pointOfView({ lat: p.lat, lng: p.lng, altitude: nextAlt }, 350);
    setTimeout(() => updateDashboardZoomLabels(nextAlt), 360);
});
document.getElementById('btnZoomOut').addEventListener('click', () => {
    const p = world.pointOfView();
    const nextAlt = Math.min(3.8, p.altitude * 1.35);
    world.pointOfView({ lat: p.lat, lng: p.lng, altitude: nextAlt }, 350);
    setTimeout(() => updateDashboardZoomLabels(nextAlt), 360);
});
document.getElementById('btnResetGlobe').addEventListener('click', () => {
    popupEl.style.display = 'none';
    world.pointOfView(initPov, 650);
    setTimeout(() => updateDashboardZoomLabels(initPov.altitude), 660);
});

document.getElementById('btnToggleRotate')?.addEventListener('click', (e) => {
    ctrl.autoRotate = !ctrl.autoRotate;
    e.currentTarget.innerHTML = ctrl.autoRotate ? '&#10074;&#10074;' : '&#9654;';
});

// ===== DASHBOARD HYBRID: Deep Zoom → Leaflet Detail Map =====
if (typeof L !== 'undefined' && typeof window.attachLeafletDetailMap === 'function') {
    const dashStage = globeEl.parentElement;
    const dashArcs = arcsData.map(a => ({
        startLat: a.startLat, startLng: a.startLng,
        endLat: a.endLat, endLng: a.endLng
    }));
    window.attachLeafletDetailMap(dashStage, world, pointsData, dashArcs, {});

    // Manual Deep Zoom button: open Leaflet at current globe center
    document.getElementById('btnDeepZoom')?.addEventListener('click', () => {
        const pov = world.pointOfView();
        if (dashStage._openLeafletMap) {
            dashStage._openLeafletMap(pov.lat, pov.lng);
        }
    });
}

// Interactive Hub Weather Switcher (Open-Meteo live fetch)
document.getElementById('weatherCitySelect')?.addEventListener('change', async function () {
    const parts = this.value.split(',');
    if (parts.length < 4) return;
    const [lat, lng, city, country] = parts;
    try {
        const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lng}&current_weather=true&timezone=auto`);
        const json = await res.json();
        const cw = json.current_weather;
        if (!cw) return;
        const code = Number(cw.weathercode || 0);
        const map = {
            0: ['Clear Sky', '☀️', false],
            1: ['Partly Cloudy', '⛅', false], 2: ['Partly Cloudy', '⛅', false], 3: ['Partly Cloudy', '⛅', false],
            45: ['Foggy', '🌫️', true], 48: ['Foggy', '🌫️', true],
            51: ['Rainy', '🌧️', true], 53: ['Rainy', '🌧️', true], 55: ['Rainy', '🌧️', true],
            61: ['Rainy', '🌧️', true], 63: ['Rainy', '🌧️', true], 65: ['Rainy', '🌧️', true],
            80: ['Rainy', '🌧️', true], 81: ['Rainy', '🌧️', true], 82: ['Rainy', '🌧️', true],
            71: ['Snowy', '❄️', true], 73: ['Snowy', '❄️', true], 75: ['Snowy', '❄️', true],
            95: ['Thunderstorm', '⛈️', true], 96: ['Thunderstorm', '⛈️', true], 99: ['Thunderstorm', '⛈️', true]
        };
        const [cond, icon, caution] = map[code] || ['Variable Conditions', '🌤️', false];
        const wind = Number(cw.windspeed || 0).toFixed(1);
        const temp = Number(cw.temperature || 0).toFixed(1);
        const highWind = Number(wind) >= 35;

        document.getElementById('dwIconBox').textContent = icon;
        document.getElementById('dwCityTitle').textContent = `${city}, ${country}`;
        document.getElementById('dwMeta').innerHTML = `${cond} &bull; Live via Open-Meteo`;
        document.getElementById('dwTemp').innerHTML = `${temp}&deg;<span style="font-size:15px;">C</span>`;
        document.getElementById('dwWind').innerHTML = `${wind}<span style="font-size:12px;font-weight:600;color:#9A6B56;"> km/h</span>`;
        document.getElementById('dwCond').textContent = cond;
        const adv = document.getElementById('dwAdvisory');
        if (caution || highWind) {
            adv.textContent = '⚠️ Freight Caution';
            adv.style.background = '#FEE2E2';
            adv.style.color = '#B91C1C';
        } else {
            adv.textContent = '✅ Optimal for Freight';
            adv.style.background = '#DCFCE7';
            adv.style.color = '#15803D';
        }
        world.pointOfView({ lat: parseFloat(lat), lng: parseFloat(lng), altitude: 1.25 }, 750);
    } catch (err) {}
});

if (typeof ResizeObserver !== 'undefined') {
    new ResizeObserver(() => {
        const w = globeStageEl.clientWidth;
        const h = globeStageEl.clientHeight;
        if (w > 0 && h > 0) {
            world.width(w).height(h);
        }
    }).observe(globeStageEl);
}

// ===== 2. SHIPMENT PERFORMANCE LINE CHART (7D / 30D / 90D) =====
const perfSeries = @json($performanceSeries);
const perfCtx = document.getElementById('perfChart').getContext('2d');

function buildPerfCfg(key) {
    const rows = perfSeries[key] || [];
    return {
        labels: rows.map(r => r.label),
        datasets: [
            { label: 'Total Shipments', data: rows.map(r => r.total), borderColor: '#2563EB', backgroundColor: 'rgba(37,99,235,0.08)', fill: true, tension: 0.35, borderWidth: 2.5, pointRadius: 3.5, pointBackgroundColor: '#2563EB' },
            { label: 'Delivered', data: rows.map(r => r.delivered), borderColor: '#16A34A', backgroundColor: 'rgba(22,163,74,0.06)', fill: true, tension: 0.35, borderWidth: 2.5, pointRadius: 3.5, pointBackgroundColor: '#16A34A' },
            { label: 'Pending', data: rows.map(r => r.pending), borderColor: '#F97316', backgroundColor: 'rgba(249,115,22,0.07)', fill: true, tension: 0.35, borderWidth: 2.5, pointRadius: 3.5, pointBackgroundColor: '#F97316' }
        ]
    };
}

const perfChart = new Chart(perfCtx, {
    type: 'line',
    data: buildPerfCfg('30'),
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#6E5246', font: { size: 11 } } },
            y: { beginAtZero: true, ticks: { precision: 0, color: '#6E5246', font: { size: 11 } }, grid: { color: '#F5DFD3' } }
        }
    }
});

function setRange(rangeKey) {
    document.querySelectorAll('.range-pill').forEach(b => {
        b.classList.toggle('active', b.dataset.range === rangeKey);
    });
    const topLabel = document.getElementById('topDateLabel');
    if (topLabel) topLabel.textContent = 'Last ' + rangeKey + ' Days';
    const cfg = buildPerfCfg(rangeKey);
    perfChart.data.labels = cfg.labels;
    perfChart.data.datasets.forEach((ds, i) => { ds.data = cfg.datasets[i].data; });
    perfChart.update();
}

document.querySelectorAll('.range-pill').forEach(btn => {
    btn.addEventListener('click', () => setRange(btn.dataset.range));
});

const topFilter = document.getElementById('topDateFilter');
if (topFilter) {
    const order = ['7', '30', '90'];
    let idx = 1;
    topFilter.addEventListener('click', () => {
        idx = (idx + 1) % order.length;
        setRange(order[idx]);
    });
}

// ===== 3. SHIPMENT STATUS DONUT =====
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Delivered','In Transit','Pending'],
        datasets: [{
            data: [{{ $delivered }}, {{ $inTransit }}, {{ $pendingCount }}],
            backgroundColor: ['#16A34A','#2563EB','#F97316'],
            borderColor: '#FFFBF7',
            borderWidth: 3
        }]
    },
    options: {
        cutout: '66%',
        plugins: { legend: { display: false } }
    }
});
// ===== 4. BANNER SPINNING GLOBE — sky-blue tinted, auto-rotate =====
(function() {
    const el = document.getElementById('bannerGlobe');
    if (!el || typeof Globe === 'undefined') return;
    const globeSize = window.innerWidth <= 768 ? 140 : 180;
    const g = Globe({ animateIn: false })(el)
        .width(globeSize).height(globeSize)
        .backgroundColor('rgba(0,0,0,0)')
        .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-day.jpg')
        .showGraticules(false)
        .showAtmosphere(false);
    g.pointOfView({ lat: 10, lng: 115, altitude: 1.38 });
    // Apply a sky-blue tint to the globe material via Three.js
    setTimeout(() => {
        try {
            const scene = g.scene();
            scene.traverse(obj => {
                if (obj.isMesh && obj.geometry && obj.geometry.type && obj.geometry.type.includes('Sphere')) {
                    if (obj.material && obj.material.map) {
                        // slight blue tint via color multiply
                        obj.material.color.setRGB(0.72, 0.88, 1.0);
                        obj.material.needsUpdate = true;
                    }
                }
            });
        } catch(e) {}
    }, 800);
    const ctrl = g.controls();
    ctrl.enableZoom = false;
    ctrl.enableRotate = false;
    ctrl.autoRotate = true;
    ctrl.autoRotateSpeed = 1.6;
})();
</script>
@endpush
