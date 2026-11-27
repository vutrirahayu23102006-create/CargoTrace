<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CargoTrace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #10243e;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 20px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .logo span {
            color: #22c7b8;
        }

        .menu-title {
            color: #8fa4bd;
            font-size: 11px;
            margin: 25px 10px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 8px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #1e4265;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .user-info {
            text-align: right;
            font-size: 14px;
        }

        .user-info strong {
            display: block;
            margin-bottom: 5px;
        }

        .welcome {
            background: linear-gradient(120deg, #173c60, #176b78);
            padding: 28px;
            border-radius: 14px;
            color: white;
            margin-bottom: 28px;
        }

        .welcome h2 {
            margin-bottom: 10px;
            font-size: 22px;
        }

        .welcome p {
            color: #d5e8ee;
            font-size: 14px;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            font-size: 29px;
            color: #173c60;
        }

        .section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        .section h3 {
            margin-bottom: 22px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 11px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 25px;
        }

        .logout button {
            width: 100%;
            margin-top: 30px;
            padding: 12px;
            background: #dc5555;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout button:hover {
            background: #bd3e3e;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-info {
                text-align: left;
            }
        }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body>

    <aside class="sidebar">
        <div class="logo">Cargo<span>Trace</span></div>

        <div class="menu-title">MAIN MENU</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="active">
                ▦ &nbsp; Dashboard
            </a>

            <a href="{{ route('shipments.index') }}">
                ▤ &nbsp; Shipments
            </a>

            <a href="{{ route('shipments.index') }}">
                ⌖ &nbsp; Tracking
            </a>

            <a href="{{ route('shipments.index') }}">
                ⚠ &nbsp; Exceptions
            </a>
        </nav>

        @if (Auth::user()->role === 'admin')
            <div class="menu-title">MANAGEMENT</div>

            <nav class="menu">
                <a href="{{ route('settings.delay-rules') }}">
                    ⚙ &nbsp; Delay Rules Settings
                </a>
            </nav>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p style="color:#64748b; margin-top:7px; font-size:13px;">
                    Global Shipment Visibility &amp; Tracking Platform
                </p>
            </div>

            <div class="user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <span style="color:#64748b;">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>
        </header>

        <section class="welcome">
            <h2>Welcome to CargoTrace!</h2>
            <p>
                Hello, {{ Auth::user()->name }}.
                Monitor and manage your shipments from one place.
            </p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <p>Total Shipments</p>
                <h2>{{ $totalShipments }}</h2>
            </div>

            <div class="stat-card">
                <p>In Transit</p>
                <h2>{{ $inTransit }}</h2>
            </div>

            <div class="stat-card">
                <p>Delivered</p>
                <h2>{{ $delivered }}</h2>
            </div>

            <div class="stat-card">
                <p>Open Exceptions</p>
                <h2>{{ $openExceptions }}</h2>
            </div>

        </section>

        
        {{-- DASHBOARD SHIPMENT MAP --}}
        <section class="section" style="margin-bottom:30px;">
            <h3>Shipment Route Overview</h3>

            <p style="color:#64748b; font-size:13px; margin-bottom:18px;">
                Overview of shipment origins, tracking locations, and destinations.
            </p>

            <div id="dashboard-shipment-map"
                 style="width:100%; height:520px; border-radius:12px; overflow:hidden; background:#071526;">
            </div>
        </section>

<section class="section">
            <h3>Recent Shipments</h3>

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
                    @forelse ($recentShipments as $shipment)
                        <tr>
                            <td>
                                <strong>{{ $shipment->shipment_number }}</strong>
                            </td>
                            <td>{{ $shipment->customer->name }}</td>
                            <td>{{ $shipment->carrier->name }}</td>
                            <td>
                                {{ $shipment->origin->city }},
                                {{ $shipment->origin->country }}
                            </td>
                            <td>
                                {{ $shipment->destination->city }},
                                {{ $shipment->destination->country }}
                            </td>
                            <td>
                                <span class="status">
                                    {{ str_replace('_', ' ', $shipment->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                No shipments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </main>




    <script src="https://cdn.jsdelivr.net/npm/d3-geo@3"></script>
    <script src="https://unpkg.com/globe.gl"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapPoints = @json($mapPoints);
            const globeElement = document.getElementById('dashboard-shipment-map');

            if (!globeElement) return;

            if (!mapPoints.length) {
                globeElement.innerHTML =
                    '<p style="padding:20px;color:white;">No shipment coordinates available.</p>';
                return;
            }

            const globeHeight = globeElement.clientHeight || 520;

            const globe = Globe()(globeElement)
                .width(globeElement.clientWidth)
                .height(globeHeight)
                .backgroundColor('#071526')
                .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
                .bumpImageUrl('https://unpkg.com/three-globe/example/img/earth-topology.png')
                .showAtmosphere(true)
                .atmosphereColor('#22c7b8')
                .atmosphereAltitude(0.18)
                .pointsData(mapPoints)
                .pointLat('lat')
                .pointLng('lng')
                .pointLabel(function (point) {
                    return point.shipment + ' | ' +
                        (point.city || '') + ', ' +
                        (point.country || '') + '<br>' +
                        point.label;
                })
                .pointColor(function (point) {
                    if (point.type === 'origin') return '#22c7b8';
                    if (point.type === 'destination') return '#f59e0b';
                    return '#60a5fa';
                })
                .pointRadius(0.42)
                .pointAltitude(0.025)
                .pointsMerge(false)
                .labelsData([])
                .labelLat('lat')
                .labelLng('lng')
                .labelText('text')
                .labelSize('size')
                .labelColor('color')
                .labelAltitude(0.012)
                .labelIncludeDot(false)
                .labelResolution(2)
                .arcsData([])
                .arcStartLat('startLat')
                .arcStartLng('startLng')
                .arcEndLat('endLat')
                .arcEndLng('endLng')
                .arcColor(function () {
                    return '#22c7b8';
                })
                .arcAltitude(0.25)
                .arcStroke(0.6)
                .arcDashLength(0.45)
                .arcDashGap(2)
                .arcDashAnimateTime(1800);

            // Ambil label negara, kota, dan nama laut dari data geografis dunia
            async function loadGeographicLabels() {
                try {
                    const urls = [
                        'https://raw.githubusercontent.com/nvkelso/natural-earth-vector/master/geojson/ne_110m_admin_0_countries.geojson',
                        'https://unpkg.com/globe.gl/example/datasets/ne_110m_populated_places_simple.geojson',
                        'https://raw.githubusercontent.com/nvkelso/natural-earth-vector/master/geojson/ne_110m_geography_marine_polys.geojson'
                    ];

                    const responses = await Promise.all(urls.map(url => fetch(url)));

                    if (responses.some(response => !response.ok)) {
                        throw new Error('Geographic label data could not be loaded.');
                    }

                    const [countries, cities, marine] = await Promise.all(
                        responses.map(response => response.json())
                    );

                    const labels = [];

                    // Nama negara
                    countries.features.forEach(function (feature) {
                        const properties = feature.properties || {};
                        const name = properties.ADMIN || properties.NAME || properties.NAME_EN;

                        if (!name || !feature.geometry) return;

                        const center = d3.geoCentroid(feature);

                        labels.push({
                            lat: center[1],
                            lng: center[0],
                            text: name.toUpperCase(),
                            size: 0.42,
                            color: 'rgba(255,255,255,0.88)',
                            category: 'country'
                        });
                    });

                    // Nama kota dunia
                    cities.features.forEach(function (feature) {
                        const properties = feature.properties || {};
                        const name = properties.name;

                        if (!name) return;

                        const population = Number(properties.pop_max || 50000);
                        const size = Math.max(
                            0.15,
                            Math.min(0.55, Math.sqrt(population) * 0.00018)
                        );

                        labels.push({
                            lat: Number(properties.latitude),
                            lng: Number(properties.longitude),
                            text: name,
                            size: size,
                            color: 'rgba(190,220,255,0.88)',
                            category: 'city'
                        });
                    });

                    // Nama laut dan wilayah perairan
                    marine.features.forEach(function (feature) {
                        const properties = feature.properties || {};
                        const name = properties.name || properties.NAME || properties.name_en;

                        if (!name || !feature.geometry) return;

                        const center = d3.geoCentroid(feature);

                        labels.push({
                            lat: center[1],
                            lng: center[0],
                            text: name,
                            size: 0.30,
                            color: 'rgba(96,165,250,0.85)',
                            category: 'water'
                        });
                    });

                    globe.labelsData(labels);
                    console.log('Geographic labels loaded:', labels.length);
                } catch (error) {
                    console.error('Could not load geographic labels:', error);
                }
            }

            loadGeographicLabels();

            // Susun rute berdasarkan urutan titik yang dikirim Controller:
            // Origin -> Tracking Events -> Destination
            const shipmentGroups = {};

            mapPoints.forEach(function (point) {
                if (!shipmentGroups[point.shipment]) {
                    shipmentGroups[point.shipment] = [];
                }

                shipmentGroups[point.shipment].push(point);
            });

            const routeArcs = [];

            Object.keys(shipmentGroups).forEach(function (shipment) {
                const route = shipmentGroups[shipment];

                for (let i = 0; i < route.length - 1; i++) {
                    routeArcs.push({
                        startLat: route[i].lat,
                        startLng: route[i].lng,
                        endLat: route[i + 1].lat,
                        endLng: route[i + 1].lng
                    });
                }
            });

            globe.arcsData(routeArcs);

            globe.pointOfView({
                lat: 20,
                lng: 115,
                altitude: 2.2
            }, 1000);

            const controls = globe.controls();
            controls.autoRotate = true;
            controls.autoRotateSpeed = 0.35;
            controls.enableDamping = true;

            window.addEventListener('resize', function () {
                globe.width(globeElement.clientWidth);
                globe.height(globeElement.clientHeight || 520);
            });
        });
    </script>
</body>
</html>
