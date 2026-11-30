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
        // Indonesia: Islands, Cities & Ports
        { lat: -6.21, lng: 106.85, label: 'Jakarta (Tanjung Priok)', type: 'city' },
        { lat: -6.91, lng: 107.61, label: 'Bandung', type: 'city' },
        { lat: -6.97, lng: 110.42, label: 'Semarang', type: 'city' },
        { lat: -7.80, lng: 110.36, label: 'Yogyakarta', type: 'city' },
        { lat: -7.25, lng: 112.75, label: 'Surabaya (Tanjung Perak)', type: 'city' },
        { lat: -8.65, lng: 115.22, label: 'Denpasar, Bali', type: 'city' },
        { lat: 3.59, lng: 98.67, label: 'Medan (Belawan)', type: 'city' },
        { lat: -2.99, lng: 104.76, label: 'Palembang', type: 'city' },
        { lat: 1.13, lng: 104.05, label: 'Batam', type: 'city' },
        { lat: -0.02, lng: 109.34, label: 'Pontianak', type: 'city' },
        { lat: -1.24, lng: 116.85, label: 'Balikpapan', type: 'city' },
        { lat: -3.32, lng: 114.59, label: 'Banjarmasin', type: 'city' },
        { lat: -5.14, lng: 119.43, label: 'Makassar', type: 'city' },
        { lat: 1.48, lng: 124.84, label: 'Manado', type: 'city' },
        { lat: -2.54, lng: 140.72, label: 'Jayapura', type: 'city' },
        { lat: -0.5, lng: 101.5, label: 'Sumatra', type: 'region' },
        { lat: -7.3, lng: 110.0, label: 'Java', type: 'region' },
        { lat: 0.5, lng: 114.0, label: 'Kalimantan', type: 'region' },
        { lat: -2.0, lng: 120.5, label: 'Sulawesi', type: 'region' },
        { lat: -4.2, lng: 138.0, label: 'Papua', type: 'region' },
        // Asia-Pacific Cities & Ports
        { lat: 1.35, lng: 103.82, label: 'Singapore', type: 'city' },
        { lat: 3.14, lng: 101.69, label: 'Kuala Lumpur', type: 'city' },
        { lat: 5.41, lng: 100.33, label: 'Penang', type: 'city' },
        { lat: 13.75, lng: 100.50, label: 'Bangkok', type: 'city' },
        { lat: 10.82, lng: 106.63, label: 'Ho Chi Minh City', type: 'city' },
        { lat: 21.03, lng: 105.85, label: 'Hanoi', type: 'city' },
        { lat: 14.60, lng: 120.98, label: 'Manila', type: 'city' },
        { lat: 35.68, lng: 139.69, label: 'Tokyo', type: 'city' },
        { lat: 34.69, lng: 135.50, label: 'Osaka', type: 'city' },
        { lat: 35.44, lng: 139.64, label: 'Yokohama', type: 'city' },
        { lat: 37.57, lng: 126.98, label: 'Seoul', type: 'city' },
        { lat: 35.18, lng: 129.08, label: 'Busan', type: 'city' },
        { lat: 31.23, lng: 121.47, label: 'Shanghai', type: 'city' },
        { lat: 22.32, lng: 114.17, label: 'Hong Kong', type: 'city' },
        { lat: 25.03, lng: 121.57, label: 'Taipei', type: 'city' },
        { lat: -33.87, lng: 151.21, label: 'Sydney', type: 'city' },
        { lat: -37.81, lng: 144.96, label: 'Melbourne', type: 'city' },
        { lat: 19.08, lng: 72.88, label: 'Mumbai', type: 'city' },
        // Middle East, Europe & Americas
        { lat: 25.20, lng: 55.27, label: 'Dubai', type: 'city' },
        { lat: 21.49, lng: 39.19, label: 'Jeddah', type: 'city' },
        { lat: 30.04, lng: 31.24, label: 'Cairo', type: 'city' },
        { lat: 51.92, lng: 4.48, label: 'Rotterdam', type: 'city' },
        { lat: 53.55, lng: 9.99, label: 'Hamburg', type: 'city' },
        { lat: 51.51, lng: -0.13, label: 'London', type: 'city' },
        { lat: 48.86, lng: 2.35, label: 'Paris', type: 'city' },
        { lat: 40.71, lng: -74.01, label: 'New York', type: 'city' },
        { lat: 33.74, lng: -118.27, label: 'Los Angeles', type: 'city' },
        { lat: -23.96, lng: -46.33, label: 'Santos', type: 'city' }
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
        .labelsData(baseLabels)
        .labelLat('lat')
        .labelLng('lng')
        .labelText('label')
        .labelSize(d => d.type === 'sea' ? 1.15 : (d.type === 'country' ? 0.85 : (d.type === 'region' ? 0.72 : 0.65)))
        .labelDotRadius(d => (d.type === 'sea' || d.type === 'country' || d.type === 'region') ? 0 : 0.25)
        .labelColor(d => d.type === 'sea' ? 'rgba(186,230,253,0.9)' : (d.type === 'country' ? 'rgba(254,243,199,0.92)' : '#FFFFFF'))
        .labelResolution(2);

    window.loadWorldCountries().then(features => {
        if (!features.length) return;
        const countryLabels = features
            .filter(f => f.properties && f.properties.name)
            .map(f => {
                const c = window.getGeoCentroid(f);
                return { lat: c.lat, lng: c.lng, label: f.properties.name, type: 'country' };
            });
        world
            .labelsData([...baseLabels, ...countryLabels])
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

    return world;
};
