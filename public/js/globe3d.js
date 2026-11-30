/**
 * Shared 3D Earth Globe Data & Initializer (Three.js + Globe.gl + World Atlas TopoJSON).
 * Colors: Origin = Green (#22C55E), Checkpoint = Blue (#3B82F6), Destination = Red (#EF4444).
 */
window.CARGO_GEO_DATA = {
    seas: [
        { lat: 12.0, lng: 114.0, label: 'South China Sea', type: 'sea' },
        { lat: -5.5, lng: 110.5, label: 'Java Sea', type: 'sea' },
        { lat: -15.0, lng: 78.0, label: 'Indian Ocean', type: 'sea' },
        { lat: 20.0, lng: 155.0, label: 'Pacific Ocean', type: 'sea' },
        { lat: 28.0, lng: -42.0, label: 'Atlantic Ocean', type: 'sea' },
        { lat: 35.0, lng: 18.0, label: 'Mediterranean Sea', type: 'sea' },
        { lat: 15.0, lng: 65.0, label: 'Arabian Sea', type: 'sea' },
        { lat: 1.5, lng: 123.0, label: 'Celebes Sea', type: 'sea' },
        { lat: -6.0, lng: 128.0, label: 'Banda Sea', type: 'sea' }
    ],
    regions: [
        // Tier 2: Major Regions, Islands & Primary Hubs
        { lat: -6.21, lng: 106.85, label: 'Jakarta', type: 'city', tier: 2 },
        { lat: -7.25, lng: 112.75, label: 'Surabaya', type: 'city', tier: 2 },
        { lat: -0.5, lng: 101.5, label: 'Sumatra', type: 'region', tier: 2 },
        { lat: -7.3, lng: 110.0, label: 'Java', type: 'region', tier: 2 },
        { lat: 0.5, lng: 114.0, label: 'Kalimantan', type: 'region', tier: 2 },
        { lat: -2.0, lng: 120.5, label: 'Sulawesi', type: 'region', tier: 2 },
        { lat: -4.2, lng: 138.0, label: 'Papua', type: 'region', tier: 2 },
        { lat: 1.35, lng: 103.82, label: 'Singapore', type: 'city', tier: 2 },
        { lat: 3.14, lng: 101.69, label: 'Kuala Lumpur', type: 'city', tier: 2 },
        { lat: 13.75, lng: 100.50, label: 'Bangkok', type: 'city', tier: 2 },
        { lat: 10.82, lng: 106.63, label: 'Ho Chi Minh City', type: 'city', tier: 2 },
        { lat: 14.60, lng: 120.98, label: 'Manila', type: 'city', tier: 2 },
        { lat: 35.68, lng: 139.69, label: 'Tokyo', type: 'city', tier: 2 },
        { lat: 37.57, lng: 126.98, label: 'Seoul', type: 'city', tier: 2 },
        { lat: 31.23, lng: 121.47, label: 'Shanghai', type: 'city', tier: 2 },
        { lat: 22.32, lng: 114.17, label: 'Hong Kong', type: 'city', tier: 2 },
        { lat: -33.87, lng: 151.21, label: 'Sydney', type: 'city', tier: 2 },
        { lat: -37.81, lng: 144.96, label: 'Melbourne', type: 'city', tier: 2 },
        { lat: 19.08, lng: 72.88, label: 'Mumbai', type: 'city', tier: 2 },
        { lat: 25.20, lng: 55.27, label: 'Dubai', type: 'city', tier: 2 },
        { lat: 51.92, lng: 4.48, label: 'Rotterdam', type: 'city', tier: 2 },
        { lat: 53.55, lng: 9.99, label: 'Hamburg', type: 'city', tier: 2 },
        { lat: 51.51, lng: -0.13, label: 'London', type: 'city', tier: 2 },
        { lat: 48.86, lng: 2.35, label: 'Paris', type: 'city', tier: 2 },
        { lat: 40.71, lng: -74.01, label: 'New York', type: 'city', tier: 2 },
        { lat: 33.74, lng: -118.27, label: 'Los Angeles', type: 'city', tier: 2 },
        { lat: -23.96, lng: -46.33, label: 'Santos', type: 'city', tier: 2 },
        // Tier 3: Detailed Local Districts, Ports & Regional Hubs (appear when zoomed in)
        { lat: -6.10, lng: 106.88, label: 'Tanjung Priok Port', type: 'port', tier: 3 },
        { lat: -7.20, lng: 112.73, label: 'Tanjung Perak Port', type: 'port', tier: 3 },
        { lat: -6.91, lng: 107.61, label: 'Bandung', type: 'city', tier: 3 },
        { lat: -6.97, lng: 110.42, label: 'Semarang', type: 'city', tier: 3 },
        { lat: -7.80, lng: 110.36, label: 'Yogyakarta', type: 'city', tier: 3 },
        { lat: -8.65, lng: 115.22, label: 'Denpasar, Bali', type: 'city', tier: 3 },
        { lat: 3.59, lng: 98.67, label: 'Medan (Belawan)', type: 'port', tier: 3 },
        { lat: -2.99, lng: 104.76, label: 'Palembang', type: 'city', tier: 3 },
        { lat: 1.13, lng: 104.05, label: 'Batam', type: 'port', tier: 3 },
        { lat: -0.02, lng: 109.34, label: 'Pontianak', type: 'city', tier: 3 },
        { lat: -1.24, lng: 116.85, label: 'Balikpapan', type: 'city', tier: 3 },
        { lat: -3.32, lng: 114.59, label: 'Banjarmasin', type: 'city', tier: 3 },
        { lat: -5.14, lng: 119.43, label: 'Makassar', type: 'port', tier: 3 },
        { lat: 1.48, lng: 124.84, label: 'Manado', type: 'city', tier: 3 },
        { lat: -2.54, lng: 140.72, label: 'Jayapura', type: 'city', tier: 3 },
        { lat: 2.99, lng: 101.39, label: 'Port Klang', type: 'port', tier: 3 },
        { lat: 5.41, lng: 100.33, label: 'Penang', type: 'city', tier: 3 },
        { lat: 21.03, lng: 105.85, label: 'Hanoi', type: 'city', tier: 3 },
        { lat: 34.69, lng: 135.50, label: 'Osaka', type: 'city', tier: 3 },
        { lat: 35.44, lng: 139.64, label: 'Port of Yokohama', type: 'port', tier: 3 },
        { lat: 35.18, lng: 129.08, label: 'Busan Port', type: 'port', tier: 3 },
        { lat: 25.03, lng: 121.57, label: 'Taipei', type: 'city', tier: 3 },
        { lat: 29.97, lng: 32.55, label: 'Suez Canal', type: 'port', tier: 3 },
        { lat: 21.49, lng: 39.19, label: 'Jeddah Port', type: 'port', tier: 3 },
        { lat: 30.04, lng: 31.24, label: 'Cairo', type: 'city', tier: 3 },
        { lat: 51.95, lng: 4.14, label: 'Europoort Rotterdam', type: 'port', tier: 3 },
        { lat: 51.96, lng: 1.35, label: 'Felixstowe', type: 'port', tier: 3 },
        { lat: 49.49, lng: 0.10, label: 'Le Havre', type: 'port', tier: 3 },
        { lat: 33.75, lng: -118.21, label: 'Port of Long Beach', type: 'port', tier: 3 },
        { lat: 37.77, lng: -122.41, label: 'San Francisco', type: 'city', tier: 3 },
        { lat: -33.97, lng: 151.22, label: 'Port Botany', type: 'port', tier: 3 },
        { lat: -27.47, lng: 153.02, label: 'Brisbane', type: 'city', tier: 3 }
    ],
    countries: {
        'indonesia': { name: 'Indonesia', capital: 'Jakarta', lat: -2.5, lng: 118.0, ports: 'Tanjung Priok (Jakarta), Tanjung Perak (Surabaya), Belawan (Medan)' },
        'japan': { name: 'Japan', capital: 'Tokyo', lat: 36.2, lng: 138.2, ports: 'Port of Tokyo, Port of Yokohama, Port of Kobe' },
        'jepang': { name: 'Japan', capital: 'Tokyo', lat: 36.2, lng: 138.2, ports: 'Port of Tokyo, Port of Yokohama, Port of Kobe' },
        'singapore': { name: 'Singapore', capital: 'Singapore', lat: 1.35, lng: 103.8, ports: 'Port of Singapore (PSA Tuas & Pasir Panjang)' },
        'singapura': { name: 'Singapore', capital: 'Singapore', lat: 1.35, lng: 103.8, ports: 'Port of Singapore (PSA Tuas & Pasir Panjang)' },
        'malaysia': { name: 'Malaysia', capital: 'Kuala Lumpur', lat: 4.2, lng: 101.9, ports: 'Port Klang, Port of Tanjung Pelepas' },
        'thailand': { name: 'Thailand', capital: 'Bangkok', lat: 15.8, lng: 100.9, ports: 'Laem Chabang Port, Bangkok Port' },
        'vietnam': { name: 'Vietnam', capital: 'Hanoi', lat: 14.0, lng: 108.2, ports: 'Cat Lai Port (Ho Chi Minh), Hai Phong Port' },
        'philippines': { name: 'Philippines', capital: 'Manila', lat: 12.8, lng: 121.7, ports: 'Port of Manila, Port of Cebu' },
        'china': { name: 'China', capital: 'Beijing', lat: 35.8, lng: 104.1, ports: 'Port of Shanghai, Ningbo-Zhoushan, Shenzhen' },
        'south korea': { name: 'South Korea', capital: 'Seoul', lat: 35.9, lng: 127.7, ports: 'Port of Busan, Incheon Port' },
        'india': { name: 'India', capital: 'New Delhi', lat: 20.5, lng: 78.9, ports: 'Jawaharlal Nehru Port (Mumbai), Chennai Port' },
        'australia': { name: 'Australia', capital: 'Canberra', lat: -25.2, lng: 133.7, ports: 'Port of Melbourne, Port Botany (Sydney)' },
        'united states of america': { name: 'United States', capital: 'Washington, D.C.', lat: 37.0, lng: -95.7, ports: 'Port of Los Angeles, Port of Long Beach, Port of New York' },
        'united states': { name: 'United States', capital: 'Washington, D.C.', lat: 37.0, lng: -95.7, ports: 'Port of Los Angeles, Port of Long Beach, Port of New York' },
        'usa': { name: 'United States', capital: 'Washington, D.C.', lat: 37.0, lng: -95.7, ports: 'Port of Los Angeles, Port of Long Beach, Port of New York' },
        'united kingdom': { name: 'United Kingdom', capital: 'London', lat: 55.3, lng: -3.4, ports: 'Port of Felixstowe, Port of Southampton' },
        'germany': { name: 'Germany', capital: 'Berlin', lat: 51.1, lng: 10.4, ports: 'Port of Hamburg, Port of Bremerhaven' },
        'france': { name: 'France', capital: 'Paris', lat: 46.2, lng: 2.2, ports: 'Port of Marseille, Port of Le Havre' },
        'netherlands': { name: 'Netherlands', capital: 'Amsterdam', lat: 52.1, lng: 5.2, ports: 'Port of Rotterdam, Port of Amsterdam' },
        'united arab emirates': { name: 'United Arab Emirates', capital: 'Abu Dhabi', lat: 23.4, lng: 53.8, ports: 'Jebel Ali Port (Dubai), Khalifa Port' },
        'uae': { name: 'United Arab Emirates', capital: 'Abu Dhabi', lat: 23.4, lng: 53.8, ports: 'Jebel Ali Port (Dubai), Khalifa Port' },
        'saudi arabia': { name: 'Saudi Arabia', capital: 'Riyadh', lat: 23.8, lng: 45.0, ports: 'Jeddah Islamic Port, King Abdulaziz Port' },
        'brazil': { name: 'Brazil', capital: 'Brasilia', lat: -14.2, lng: -51.9, ports: 'Port of Santos, Port of Paranagua' },
        'canada': { name: 'Canada', capital: 'Ottawa', lat: 56.1, lng: -106.3, ports: 'Port of Vancouver, Port of Montreal' },
        'taiwan': { name: 'Taiwan', capital: 'Taipei', lat: 23.6, lng: 120.9, ports: 'Port of Kaohsiung, Port of Taipei' },
        'south africa': { name: 'South Africa', capital: 'Pretoria', lat: -30.5, lng: 22.9, ports: 'Port of Durban, Port of Cape Town' },
        'egypt': { name: 'Egypt', capital: 'Cairo', lat: 26.8, lng: 30.8, ports: 'Port of Alexandria, Port Said (Suez)' }
    }
};

window.loadWorldCountries = (function () {
    let cachedPromise = null;
    return function () {
        if (cachedPromise) return cachedPromise;
        if (typeof topojson === 'undefined') return Promise.resolve([]);
        cachedPromise = fetch('https://cdn.jsdelivr.net/npm/world-atlas@2/countries-110m.json')
            .then(r => r.json())
            .then(worldData => {
                const features = topojson.feature(worldData, worldData.objects.countries).features;
                return features;
            })
            .catch(() => []);
        return cachedPromise;
    };
})();

window.getGeoCentroid = function (feature) {
    try {
        const geom = feature.geometry;
        let coords = [];
        if (geom.type === 'Polygon') coords = geom.coordinates[0];
        else if (geom.type === 'MultiPolygon') {
            let best = [];
            geom.coordinates.forEach(poly => {
                if (poly[0] && poly[0].length > best.length) best = poly[0];
            });
            coords = best;
        }
        if (!coords.length) return { lat: 0, lng: 0 };
        let sumLng = 0, sumLat = 0;
        coords.forEach(c => { sumLng += c[0]; sumLat += c[1]; });
        return { lat: +(sumLat / coords.length).toFixed(2), lng: +(sumLng / coords.length).toFixed(2) };
    } catch (e) {
        return { lat: 0, lng: 0 };
    }
};

window.filterLabelsByZoom = function (allLabels, altitude) {
    const alt = typeof altitude === 'number' ? altitude : 1.9;
    return allLabels.filter(d => {
        const tier = d.tier || (d.type === 'sea' || d.type === 'country' ? 1 : (d.type === 'origin' || d.type === 'destination' || d.type === 'tracking' ? 1 : 2));
        if (tier <= 1) return true;
        if (tier === 2) return alt <= 2.1;
        return alt <= 1.25;
    });
};

window.startRouteVehicleAnimation = function (world, routes, onVehicleClick) {
    if (!world || !Array.isArray(routes) || !routes.length) return;
    if (typeof world.htmlElementsData !== 'function') return;

    function toRad(deg) { return (deg * Math.PI) / 180; }
    function toDeg(rad) { return (rad * 180) / Math.PI; }

    function slerpCoords(lat1, lng1, lat2, lng2, t) {
        const phi1 = toRad(lat1), lam1 = toRad(lng1);
        const phi2 = toRad(lat2), lam2 = toRad(lng2);
        const x1 = Math.cos(phi1) * Math.cos(lam1), y1 = Math.cos(phi1) * Math.sin(lam1), z1 = Math.sin(phi1);
        const x2 = Math.cos(phi2) * Math.cos(lam2), y2 = Math.cos(phi2) * Math.sin(lam2), z2 = Math.sin(phi2);
        const dot = Math.max(-1, Math.min(1, x1 * x2 + y1 * y2 + z1 * z2));
        const omega = Math.acos(dot);
        if (omega < 0.0001) return { lat: lat1, lng: lng1 };
        const sinO = Math.sin(omega);
        const a = Math.sin((1 - t) * omega) / sinO;
        const b = Math.sin(t * omega) / sinO;
        const x = a * x1 + b * x2, y = a * y1 + b * y2, z = a * z1 + b * z2;
        return { lat: toDeg(Math.atan2(z, Math.sqrt(x * x + y * y))), lng: toDeg(Math.atan2(y, x)) };
    }

    const activeRoutes = routes.map((r, idx) => {
        const waypoints = [r.origin, ...(r.checkpoints || []), r.destination].filter(w => w && typeof w.lat === 'number' && typeof w.lng === 'number');
        const mode = r.transport_mode || 'plane';
        const icon = mode === 'ship' ? '🚢' : (mode === 'truck' ? '🚛' : '✈️');
        const bg = mode === 'ship' ? '#1E3A8A' : (mode === 'truck' ? '#15803D' : '#DC2626');
        const speed = mode === 'plane' ? 0.0042 : (mode === 'truck' ? 0.0030 : 0.0020);
        const st = (r.status || '').toUpperCase();
        // Move ONLY when actually in transit / out for delivery (CREATED, BOOKED, PICKED_UP stay at Origin)
        const isMoving = ['IN_TRANSIT', 'OUT_FOR_DELIVERY'].includes(st);
        const isDelivered = st === 'DELIVERED';
        const cpCount = (r.checkpoints || []).length;
        const minProg = Math.min(0.85, cpCount / Math.max(1, waypoints.length - 1));
        const startProg = isDelivered ? 1 : (isMoving ? Math.min(0.92, minProg + ((idx * 0.12) % 0.22)) : 0);
        return {
            route: r,
            waypoints,
            mode,
            icon,
            bg,
            speed,
            isMoving,
            isDelivered,
            minProg,
            progress: startProg
        };
    }).filter(x => x.waypoints.length >= 2);

    function samplePosition(item) {
        const segs = item.waypoints.length - 1;
        const clamped = Math.max(0, Math.min(0.9999, item.progress));
        const scaled = clamped * segs;
        const segIdx = Math.min(segs - 1, Math.floor(scaled));
        const segT = item.isDelivered ? 1 : (item.isMoving ? (scaled - segIdx) : 0);
        const p1 = item.waypoints[segIdx];
        const p2 = item.waypoints[segIdx + 1];
        const pos = slerpCoords(p1.lat, p1.lng, p2.lat, p2.lng, segT);
        const arcAlt = (item.isMoving && item.mode === 'plane') ? (0.04 + Math.sin(item.progress * Math.PI) * 0.14) : 0.03;
        const stateLabel = item.isDelivered
            ? '✅ Arrived at ' + item.route.destination.city
            : (item.isMoving
                ? '🟢 Live: ' + (p1.city || item.route.origin.city) + ' → ' + (p2.city || item.route.destination.city)
                : '⏸ Standby at ' + item.route.origin.city);
        return {
            id: item.route.id,
            shipment: item.route.shipment_number,
            carrier: item.route.carrier,
            status: item.route.status,
            mode: item.mode,
            icon: item.icon,
            bg: item.isMoving ? item.bg : (item.isDelivered ? '#0F766E' : '#475569'),
            isMoving: item.isMoving,
            stateLabel,
            originCity: item.route.origin.city,
            destCity: item.route.destination.city,
            destCountry: item.route.destination.country,
            lat: pos.lat,
            lng: pos.lng,
            alt: arcAlt
        };
    }

    world
        .htmlLat('lat')
        .htmlLng('lng')
        .htmlAltitude('alt')
        .htmlElement(d => {
            const el = document.createElement('div');
            el.style.cssText = 'pointer-events:auto;cursor:pointer;display:inline-flex;align-items:center;gap:4px;padding:2px 7px;border-radius:999px;background:' + d.bg + ';color:#FFF;font-size:10.5px;font-weight:800;white-space:nowrap;border:1.5px solid rgba(255,255,255,0.88);box-shadow:0 3px 10px rgba(0,0,0,0.45);transform:translate(-50%,-50%);';
            el.innerHTML = '<span>' + d.icon + '</span><span>' + (d.isMoving ? '→ ' + d.destCity : (d.status === 'DELIVERED' ? '✓ ' + d.destCity : '⏸ ' + d.originCity)) + '</span>';
            el.title = d.shipment + ' | ' + d.stateLabel + ' (' + d.lat.toFixed(2) + ', ' + d.lng.toFixed(2) + ')';
            el.addEventListener('click', ev => {
                ev.stopPropagation();
                if (typeof onVehicleClick === 'function') onVehicleClick(d);
            });
            return el;
        });

    function tick() {
        activeRoutes.forEach(item => {
            if (item.isMoving) {
                item.progress += item.speed;
                if (item.progress >= 0.98) item.progress = item.minProg;
            }
        });
        world.htmlElementsData(activeRoutes.map(samplePosition));
    }

    tick();
    return setInterval(tick, 90);
};

window.initCargoGlobe3D = function (opts) {
    const container = document.getElementById(opts.containerId);
    if (!container || typeof Globe === 'undefined') return null;

    const stage = container.parentElement;
    const w = Math.max(260, stage.clientWidth || container.clientWidth || 500);
    const h = Math.max(220, stage.clientHeight || container.clientHeight || 300);

    // Point 4 colors: Origin = Green (#22C55E), Checkpoint = Blue (#3B82F6), Destination = Red (#EF4444)
    const points = (opts.points || []).map(p => ({
        lat: parseFloat(p.lat),
        lng: parseFloat(p.lng),
        label: p.label || p.city || 'Location',
        city: p.city || '',
        country: p.country || '',
        type: p.type || 'origin',
        color: p.type === 'origin' ? '#22C55E' : (p.type === 'destination' ? '#EF4444' : '#3B82F6'),
        size: p.type === 'tracking' ? 0.36 : 0.48
    })).filter(p => !Number.isNaN(p.lat) && !Number.isNaN(p.lng));

    const arcs = [];
    if (opts.connectSequential && points.length > 1) {
        for (let i = 0; i < points.length - 1; i++) {
            arcs.push({
                startLat: points[i].lat,
                startLng: points[i].lng,
                endLat: points[i + 1].lat,
                endLng: points[i + 1].lng,
                color: ['#22C55E', '#3B82F6', '#EF4444']
            });
        }
    }

    const baseLabels = [
        ...window.CARGO_GEO_DATA.seas,
        ...(window.CARGO_GEO_DATA.regions || []),
        ...points.map(p => ({
            lat: p.lat,
            lng: p.lng,
            label: p.city ? (p.city + (p.country ? ', ' + p.country : '')) : p.label,
            type: p.type
        }))
    ];

    const initPov = points.length > 0
        ? { lat: points[0].lat, lng: points[0].lng, altitude: opts.altitude || 1.85 }
        : { lat: -2, lng: 112, altitude: opts.altitude || 2.0 };

    let allLabels = [...baseLabels];
    function refreshZoomLabels() {
        const p = world.pointOfView();
        const alt = (p && typeof p.altitude === 'number') ? p.altitude : (opts.altitude || 1.9);
        const scale = Math.max(0.24, Math.min(1.15, alt * 0.55));
        world
            .labelsData(window.filterLabelsByZoom(allLabels, alt))
            .labelSize(d => (d.type === 'sea' ? 1.15 : (d.type === 'country' ? 0.85 : (d.type === 'port' ? 0.62 : (d.type === 'region' ? 0.72 : 0.65)))) * scale);
    }

    const world = Globe()(container)
        .width(w)
        .height(h)
        .backgroundColor('rgba(0,0,0,0)')
        .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-day.jpg')
        .bumpImageUrl('https://unpkg.com/three-globe/example/img/earth-topology.png')
        .showGraticules(true)
        .atmosphereColor('#38BDF8')
        .atmosphereAltitude(0.16)
        .arcsData(arcs)
        .arcColor('color')
        .arcDashLength(0.4)
        .arcDashGap(0.2)
        .arcDashAnimateTime(1800)
        .arcStroke(0.85)
        .pointsData(points)
        .pointColor('color')
        .pointAltitude(0.06)
        .pointRadius('size')
        .pointLabel(d => '<div style="background:#2B1912;color:#FFF;padding:5px 9px;border-radius:7px;font-size:11px;"><strong>' + d.label + '</strong>' + (d.city ? '<br>' + d.city + (d.country ? ', ' + d.country : '') : '') + '</div>')
        .labelsData(window.filterLabelsByZoom(allLabels, initPov.altitude))
        .labelLat('lat')
        .labelLng('lng')
        .labelText('label')
        .labelSize(d => d.type === 'sea' ? 1.15 : (d.type === 'country' ? 0.85 : (d.type === 'region' ? 0.72 : 0.65)))
        .labelDotRadius(d => (d.type === 'sea' || d.type === 'country' || d.type === 'region') ? 0 : 0.25)
        .labelColor(d => d.type === 'sea' ? 'rgba(186,230,253,0.9)' : (d.type === 'country' ? 'rgba(254,243,199,0.92)' : (d.type === 'port' ? '#FDBA74' : '#FFFFFF')))
        .labelResolution(2);

    window.loadWorldCountries().then(features => {
        if (!features.length) return;
        const countryLabels = features
            .filter(f => f.properties && f.properties.name)
            .map(f => {
                const c = window.getGeoCentroid(f);
                return { lat: c.lat, lng: c.lng, label: f.properties.name, type: 'country', tier: 1 };
            });
        allLabels = [...baseLabels, ...countryLabels];
        refreshZoomLabels();
        world
            .polygonsData(features)
            .polygonCapColor(() => 'rgba(255,255,255,0.01)')
            .polygonSideColor(() => 'rgba(255,255,255,0.03)')
            .polygonStrokeColor(() => 'rgba(255,255,255,0.28)')
            .polygonAltitude(0.005)
            .polygonLabel(({ properties: d }) => '<div style="background:#2B1912;color:#FFF;padding:4px 8px;border-radius:6px;font-size:11px;"><strong>' + (d.name || 'Region') + '</strong></div>');
    });

    try {
        if (typeof THREE !== 'undefined') {
            world.scene().add(new THREE.AmbientLight(0xffffff, 1.45));
        }
    } catch (e) {}

    if (typeof opts.onGlobeClick === 'function') {
        world.onGlobeClick(({ lat, lng }) => {
            opts.onGlobeClick(lat, lng, world);
        });
    }

    world.pointOfView(initPov);
    const ctrl = world.controls();
    ctrl.enableZoom = true;
    ctrl.enableRotate = true;
    ctrl.autoRotate = opts.autoRotate !== false;
    ctrl.autoRotateSpeed = 0.5;
    ctrl.minDistance = 108;
    ctrl.maxDistance = 480;

    let zoomTimer = null;
    ctrl.addEventListener('change', () => {
        clearTimeout(zoomTimer);
        zoomTimer = setTimeout(refreshZoomLabels, 150);
    });

    container.addEventListener('mouseenter', () => { ctrl.autoRotate = false; });
    container.addEventListener('mouseleave', () => { if (opts.autoRotate !== false) ctrl.autoRotate = true; });
    container.addEventListener('touchstart', () => { ctrl.autoRotate = false; }, { passive: true });

    const btnIn = document.getElementById(opts.zoomInId);
    const btnOut = document.getElementById(opts.zoomOutId);
    const btnReset = document.getElementById(opts.resetId);

    if (btnIn) {
        btnIn.addEventListener('click', () => {
            const p = world.pointOfView();
            world.pointOfView({ lat: p.lat, lng: p.lng, altitude: Math.max(0.18, p.altitude * 0.72) }, 350);
        });
    }
    if (btnOut) {
        btnOut.addEventListener('click', () => {
            const p = world.pointOfView();
            world.pointOfView({ lat: p.lat, lng: p.lng, altitude: Math.min(3.8, p.altitude * 1.35) }, 350);
        });
    }
    if (btnReset) {
        btnReset.addEventListener('click', () => {
            world.pointOfView(initPov, 650);
        });
    }

    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(() => {
            if (stage.clientWidth > 0 && stage.clientHeight > 0) {
                world.width(stage.clientWidth).height(stage.clientHeight);
            }
        }).observe(stage);
    }

    // Attach Leaflet detail map to this globe instance
    if (typeof L !== 'undefined') {
        window.attachLeafletDetailMap(stage, world, points, arcs, opts);
    }

    return world;
};

/**
 * Hybrid 3D Globe → 2D Leaflet Detail Map.
 * When user zooms deep into the globe (altitude ≤ 0.55), a full-featured OpenStreetMap
 * Leaflet map opens showing streets, kampung, kecamatan, villages, and all names.
 * "Back to 3D Globe" button returns to the 3D view.
 */
window.attachLeafletDetailMap = function (stage, globeInstance, points, arcs, opts) {
    if (!stage || typeof L === 'undefined') return;

    // Create overlay wrapper
    let wrap = stage.querySelector('.leaflet-detail-wrap');
    if (!wrap) {
        wrap = document.createElement('div');
        wrap.className = 'leaflet-detail-wrap';
        wrap.innerHTML =
            '<button class="leaflet-back-btn" type="button">🌐 Back to 3D Globe</button>' +
            '<div class="leaflet-detail-map"></div>' +
            '<div class="leaflet-zoom-hint">🗺️ OpenStreetMap — zoom for streets, villages, kecamatan & more</div>';
        stage.appendChild(wrap);
    }

    const mapDiv = wrap.querySelector('.leaflet-detail-map');
    const backBtn = wrap.querySelector('.leaflet-back-btn');
    let leafletMap = null;
    let isLeafletActive = false;

    function openLeafletMap(lat, lng) {
        if (isLeafletActive) return;
        isLeafletActive = true;
        wrap.classList.add('active');

        if (!leafletMap) {
            leafletMap = L.map(mapDiv, {
                center: [lat, lng],
                zoom: 10,
                zoomControl: true,
                attributionControl: true,
            });

            // OpenStreetMap tile layer — has streets, kampung, kecamatan, villages, etc.
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(leafletMap);

            // Add shipment points as markers
            if (Array.isArray(points)) {
                points.forEach(p => {
                    if (!p.lat || !p.lng) return;
                    const iconColor = p.type === 'origin' ? '#22C55E' : (p.type === 'destination' ? '#EF4444' : '#3B82F6');
                    const iconSvg = '<svg width="24" height="34" viewBox="0 0 24 34"><path d="M12 0C5.4 0 0 5.4 0 12c0 9 12 22 12 22s12-13 12-22C24 5.4 18.6 0 12 0z" fill="' + iconColor + '"/><circle cx="12" cy="12" r="5" fill="white"/></svg>';
                    const icon = L.divIcon({
                        html: iconSvg,
                        iconSize: [24, 34],
                        iconAnchor: [12, 34],
                        popupAnchor: [0, -34],
                        className: ''
                    });
                    const marker = L.marker([p.lat, p.lng], { icon }).addTo(leafletMap);
                    const label = p.city ? (p.city + (p.country ? ', ' + p.country : '')) : (p.label || 'Location');
                    marker.bindPopup(
                        '<div style="font-family:Inter,sans-serif;font-size:12px;">' +
                        '<strong style="color:' + iconColor + ';">' + (p.type === 'origin' ? '🟢 Origin' : (p.type === 'destination' ? '🔴 Destination' : '🔵 Checkpoint')) + '</strong><br>' +
                        '<strong>' + label + '</strong>' +
                        '</div>'
                    );
                });
            }

            // Draw route lines (arcs → polylines)
            if (Array.isArray(arcs)) {
                arcs.forEach(a => {
                    if (a.startLat == null || a.endLat == null) return;
                    L.polyline([[a.startLat, a.startLng], [a.endLat, a.endLng]], {
                        color: '#EA580C',
                        weight: 3,
                        dashArray: '8, 6',
                        opacity: 0.75
                    }).addTo(leafletMap);
                });
            }
        } else {
            leafletMap.setView([lat, lng], 10);
        }

        setTimeout(() => leafletMap.invalidateSize(), 100);
    }

    function closeLeafletMap() {
        isLeafletActive = false;
        wrap.classList.remove('active');
    }

    backBtn.addEventListener('click', () => {
        closeLeafletMap();
        if (globeInstance) {
            const p = globeInstance.pointOfView();
            globeInstance.pointOfView({ lat: p.lat, lng: p.lng, altitude: 1.5 }, 500);
        }
    });

    // Auto-trigger: when globe zoom is very deep, switch to Leaflet
    if (globeInstance && typeof globeInstance.controls === 'function') {
        const ctrl = globeInstance.controls();
        let deepZoomTimer = null;
        ctrl.addEventListener('change', () => {
            if (isLeafletActive) return;
            clearTimeout(deepZoomTimer);
            deepZoomTimer = setTimeout(() => {
                const pov = globeInstance.pointOfView();
                if (pov.altitude <= 0.55) {
                    openLeafletMap(pov.lat, pov.lng);
                }
            }, 300);
        });
    }

    // Manual open from deep-zoom button
    stage._openLeafletMap = openLeafletMap;
    stage._closeLeafletMap = closeLeafletMap;
};
