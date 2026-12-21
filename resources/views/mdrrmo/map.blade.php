@extends('layouts.app')

@section('title', 'Municipal Flood Map - FloodIntel')

@section('page-title', 'Municipal Flood Map')

@section('page-description', 'Flood monitoring and reported locations')

@section('content-class', 'fi-content-full')

@push('styles')
    <link href="https://api.mapbox.com/mapbox-gl-js/v3.37.0/mapbox-gl.css" rel="stylesheet" />
@endpush

@section('content')

    <div class="fi-map-page">

        <div class="fi-map-toolbar">

            <div>
                <label for="barangay-filter">Barangay</label>

                <select id="barangay-filter">
                    <option value="">All Barangays</option>

                    @foreach($barangays as $barangay)
                        <option value="{{ $barangay }}">
                            {{ $barangay }}
                        </option>
                    @endforeach

                    @if($mapPoints->contains(fn($point) => blank($point['barangay'])))
                        <option value="__unspecified">
                            Unspecified Barangay
                        </option>
                    @endif
                </select>
            </div>

            <div class="fi-map-count">
                <span id="mapped-report-count">
                    {{ $mapPoints->count() }}
                </span>
                mapped locations
            </div>

        </div>

        <section class="fi-map-container">

            {{-- Map Intelligence Controls --}}
            <aside class="fi-map-controls" id="fi-map-controls">

                <div class="fi-map-controls-header">
                    <h2>Flood Intelligence Layers</h2>
                    <button type="button" id="toggle-map-controls">
                        Hide Controls
                    </button>
                </div>

                <div class="fi-map-controls-body" id="fi-map-controls-body">

                    <div class="fi-map-layer-group">
                        <h3>Map Layers</h3>

                        <label>
                            <input type="checkbox" id="layer-elevation" checked>
                            Terrain Elevation
                        </label>

                        <label>
                            <input type="checkbox" id="layer-waterways" checked>
                            Mapped Waterways
                        </label>

                        <label>
                            <input type="checkbox" id="layer-flood-zones" checked>
                            Barangay Flood Zones
                        </label>

                        <label>
                            <input type="checkbox" id="layer-barangay-boundaries" checked>
                            Barangay Boundaries
                        </label>
                        <label>
                            <input type="checkbox" id="layer-simulation" checked>
                            Hypothetical Flood Simulation
                        </label>
                    </div>

                    <hr>

                    <div class="fi-map-layer-group">
                        <h3>Terrain Inspection</h3>

                        <p id="elevation-info">
                            Click the map to inspect ground elevation.
                        </p>
                    </div>

                    <hr>

                    <div class="fi-map-layer-group">
                        <h3>Flood Simulation</h3>

                        <div class="fi-map-simulation-warning">
                            Illustrative terrain-based scenario only.
                            Not a live flood forecast or official
                            flood-depth measurement.
                        </div>

                        <label for="simulation-slider">
                            Water Surface Elevation:
                            <strong id="simulation-value">1.0 m</strong>
                        </label>

                        <input
                            type="range"
                            id="simulation-slider"
                            min="-1"
                            max="10"
                            step="0.1"
                            value="1"
                        >

                        <div id="simulation-info">
                            Adjust the slider to simulate rising water.
                        </div>

                        <button
                            type="button"
                            id="clear-simulation"
                            class="fi-map-clear-simulation">
                            Clear Simulation
                        </button>
                    </div>

                </div>
            </aside>

            <div id="flood-map"></div>

            <aside id="map-report-panel" class="fi-map-report-panel" aria-hidden="true">
                <div class="fi-map-panel-header">
                    <div>
                        <span class="fi-map-panel-eyebrow">FIELD REPORT DETAILS</span>
                        <h2 id="panel-report-title">Field Report</h2>
                    </div>

                    <button type="button" id="close-map-report-panel"
                        class="fi-map-panel-close" aria-label="Close report details">
                        &times;
                    </button>
                </div>

                <div class="fi-map-panel-content">
                    <div class="fi-map-panel-status" id="panel-report-status">
                        Review Status
                    </div>

                    <div class="fi-map-panel-section">
                        <h3>Report Information</h3>

                        <div class="fi-map-detail-row">
                            <span>Report Type</span>
                            <strong id="panel-report-type">—</strong>
                        </div>

                        <div class="fi-map-detail-row">
                            <span>Reporter</span>
                            <strong id="panel-reporter">—</strong>
                        </div>

                        <div class="fi-map-detail-row">
                            <span>Submitted</span>
                            <strong id="panel-report-date">—</strong>
                        </div>
                    </div>

                    <div class="fi-map-panel-section">
                        <h3>Location</h3>

                        <div class="fi-map-detail-row">
                            <span>Barangay</span>
                            <strong id="panel-barangay">—</strong>
                        </div>

                        <div class="fi-map-detail-row">
                            <span>Area</span>
                            <strong id="panel-location">—</strong>
                        </div>

                        <div class="fi-map-detail-row">
                            <span>Landmark / Description</span>
                            <strong id="panel-landmark">—</strong>
                        </div>

                        <div class="fi-map-detail-row">
                            <span>Latitude</span>
                            <strong id="panel-latitude">—</strong>
                        </div>

                        <div class="fi-map-detail-row">
                            <span>Longitude</span>
                            <strong id="panel-longitude">—</strong>
                        </div>
                    </div>

                    <div class="fi-map-panel-section">
                        <h3>Flood Assessment</h3>

                        <div class="fi-map-depth-value" id="panel-flood-depth">
                            — cm
                        </div>

                        <span class="fi-map-depth-label">Reported Flood Depth</span>

                        <div class="fi-map-detail-row">
                            <span>Water Level</span>
                            <strong id="panel-water-level">—</strong>
                        </div>
                    </div>

                    <div class="fi-map-panel-section">
                        <h3>Report Photos</h3>
                        <div id="panel-report-photos" class="fi-map-report-photos">
                            <p class="fi-map-no-photos">No photos uploaded.</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="fi-map-legend">

                <h3>Reported Flood Depth</h3>

                <div class="fi-legend-item">
                    <span class="fi-legend-color" style="background:#16a34a"></span>
                    0–29 cm
                </div>

                <div class="fi-legend-item">
                    <span class="fi-legend-color" style="background:#eab308"></span>
                    30–59 cm
                </div>

                <div class="fi-legend-item">
                    <span class="fi-legend-color" style="background:#f97316"></span>
                    60–99 cm
                </div>

                <div class="fi-legend-item">
                    <span class="fi-legend-color" style="background:#dc2626"></span>
                    100+ cm
                </div>

            </div>

        </section>

    </div>

@endsection

@push('scripts')

    <script src="https://api.mapbox.com/mapbox-gl-js/v3.37.0/mapbox-gl.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const reports = @json($mapPoints->values());

console.log('[FloodIntel Map Debug] Report data:', reports);
console.log('[FloodIntel Map Debug] Report count:', reports.length);

            const mapboxToken = @json(config('services.mapbox.public_token'));

            const mapContainer = document.getElementById('flood-map');

            const barangayFilter = document.getElementById('barangay-filter');

            const reportCount = document.getElementById('mapped-report-count');

            if (!mapboxToken) {
                mapContainer.innerHTML =
                    '<p style="padding:20px">Mapbox token is not configured.</p>';

                console.error('Mapbox public access token is missing.');

                return;
            }

            const map = new mapboxgl.Map({
                accessToken: mapboxToken,
                container: 'flood-map',
                style: 'mapbox://styles/mapbox/standard',

                center: [120.75, 14.95],
                zoom: 12,
                pitch: 35,
                bearing: -20,
                maxPitch: 85,
                antialias: true
            });

            map.addControl(
                new mapboxgl.NavigationControl({
                    visualizePitch: true
                }),
                'top-right'
            );

            map.addControl(
                new mapboxgl.FullscreenControl(),
                'top-right'
            );

            // Enable 3D terrain.
            map.on('style.load', function () {

                if (!map.getSource('mapbox-dem')) {
                    map.addSource('mapbox-dem', {
                        type: 'raster-dem',
                        url: 'mapbox://mapbox.mapbox-terrain-dem-v1',
                        tileSize: 512,
                        maxzoom: 14
                    });
                }

                map.setTerrain({
                    source: 'mapbox-dem',
                    exaggeration: 1.2
                });

            });

            let markers = [];

            const reportPanel = document.getElementById('map-report-panel');

            function closeReportDetails() {
    if (reportPanel.contains(document.activeElement)) {
        document.activeElement.blur();
    }

    reportPanel.classList.remove('is-open');
    reportPanel.setAttribute('aria-hidden', 'true');
}

            function showReportDetails(report) {
                const statusLabels = {
                    awaiting_review: 'Pending BDRRMO Review',
                    accepted: 'Accepted by BDRRMO',
                    in_sitrep: 'Included in BDRRMO SitRep'
                };

                const setDetail = (id, value) => {
                    document.getElementById(id).textContent =
                        value === null || value === undefined || value === ''
                            ? 'Not specified'
                            : value;
                };

                setDetail('panel-report-title', `Field Report #${report.id}`);
                setDetail('panel-report-status',
                    statusLabels[report.bdrrmoStatus] || 'Unknown Status');
                setDetail('panel-report-type', report.reportType);
                setDetail('panel-reporter', report.reporter);
                setDetail('panel-report-date', report.dateLabel);
                setDetail('panel-barangay', report.barangay);
                setDetail('panel-location', report.location);
                setDetail('panel-landmark', report.landmark);
                setDetail('panel-latitude', Number(report.latitude).toFixed(7));
                setDetail('panel-longitude', Number(report.longitude).toFixed(7));
                setDetail('panel-flood-depth', `${report.waterLevelCm} cm`);
                setDetail('panel-water-level', report.waterLevel);

                const photoContainer = document.getElementById('panel-report-photos');
                photoContainer.replaceChildren();

                const photos = Array.isArray(report.photos) ? report.photos : [];

                if (photos.length === 0) {
                    const emptyMessage = document.createElement('p');
                    emptyMessage.className = 'fi-map-no-photos';
                    emptyMessage.textContent = 'No photos uploaded.';
                    photoContainer.appendChild(emptyMessage);
                } else {
                    photos.forEach((photoUrl) => {
                        try {
                            const parsedUrl = new URL(photoUrl);

                            if (!['https:', 'http:'].includes(parsedUrl.protocol)) {
                                return;
                            }

                            const link = document.createElement('a');
                            link.href = parsedUrl.href;
                            link.target = '_blank';
                            link.rel = 'noopener noreferrer';
                            link.className = 'fi-map-report-photo';

                            const image = document.createElement('img');
                            image.src = parsedUrl.href;
                            image.alt = `Field report #${report.id} photo`;
                            image.loading = 'lazy';

                            image.addEventListener('error', () => {
                                link.remove();
                            });

                            link.appendChild(image);
                            photoContainer.appendChild(link);
                        } catch (error) {
                            console.warn('Invalid report photo URL:', error);
                        }
                    });

                    if (!photoContainer.children.length) {
                        const emptyMessage = document.createElement('p');
                        emptyMessage.className = 'fi-map-no-photos';
                        emptyMessage.textContent = 'No accessible photos available.';
                        photoContainer.appendChild(emptyMessage);
                    }
                }

                reportPanel.classList.add('is-open');
                reportPanel.setAttribute('aria-hidden', 'false');
            }

            document.getElementById('close-map-report-panel')
                .addEventListener('click', closeReportDetails);

            function getDepthColor(depth) {

                if (depth === null || depth === undefined || !Number.isFinite(depth)) {
                    return '#64748b';
                }

                if (depth < 30) return '#16a34a';

                if (depth < 60) return '#eab308';

                if (depth < 100) return '#f97316';

                return '#dc2626';
            }

            let reportMarkerOverlay = null;
            let reportMarkerGroups = [];
            let activeReportListPopup = null;
            let reportMarkerShowList = null;
            let reportMarkerEventsBound = false;

            function updateReportDomMarkers() {
                if (!reportMarkerOverlay) return;

                reportMarkerOverlay.replaceChildren();

                const clusters = [];
                const radius = 55;

                reportMarkerGroups.forEach(group => {
                    const point = map.project([
                        group.longitude,
                        group.latitude
                    ]);

                    if (
                        point.x < -50 ||
                        point.y < -50 ||
                        point.x > map.getContainer().clientWidth + 50 ||
                        point.y > map.getContainer().clientHeight + 50
                    ) return;

                    let cluster = clusters.find(item => {
                        const dx = item.x - point.x;
                        const dy = item.y - point.y;
                        return Math.sqrt(dx * dx + dy * dy) <= radius;
                    });

                    if (!cluster) {
                        cluster = {
                            x: point.x,
                            y: point.y,
                            groups: []
                        };
                        clusters.push(cluster);
                    }

                    cluster.groups.push(group);

                    const total = cluster.groups.length;
                    cluster.x = cluster.groups.reduce(
                        (sum, item) => sum + map.project([
                            item.longitude, item.latitude
                        ]).x, 0
                    ) / total;

                    cluster.y = cluster.groups.reduce(
                        (sum, item) => sum + map.project([
                            item.longitude, item.latitude
                        ]).y, 0
                    ) / total;
                });

                clusters.forEach(cluster => {
                    const reportIds = cluster.groups.flatMap(group =>
                        group.reports.map(report => String(report.id))
                    );

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent = reportIds.length;
                    button.title = `${reportIds.length} Field Reports`;
                    button.setAttribute(
                        'aria-label',
                        `${reportIds.length} field reports at this location`
                    );

                    Object.assign(button.style, {
                        position: 'absolute',
                        left: `${cluster.x}px`,
                        top: `${cluster.y}px`,
                        transform: 'translate(-50%, -50%)',
                        width: reportIds.length > 1 ? '38px' : '30px',
                        height: reportIds.length > 1 ? '38px' : '30px',
                        borderRadius: '50%',
                        border: '2px solid #ffffff',
                        background: reportIds.length > 1 ? '#2563eb' : '#64748b',
                        color: '#ffffff',
                        fontSize: '12px',
                        fontWeight: '700',
                        cursor: 'pointer',
                        boxShadow: '0 2px 8px rgba(0,0,0,0.4)',
                        pointerEvents: 'auto',
                        zIndex: '20',
                        padding: '0'
                    });

                    button.addEventListener('click', function (event) {
                        event.stopPropagation();

                        const coordinates = map.unproject([
                            cluster.x,
                            cluster.y
                        ]);

                        if (reportMarkerShowList) {
                            reportMarkerShowList(reportIds, coordinates);
                        }
                    });

                    reportMarkerOverlay.appendChild(button);
                });
            }

            function renderMarkers() {

                const selectedBarangay = barangayFilter.value;

                const filteredReports = reports.filter(report => {
                    const latitude = Number(report.latitude);
                    const longitude = Number(report.longitude);

                    return (
                        (!selectedBarangay ||
                            (report.barangay || '__unspecified') === selectedBarangay) &&
                        report.latitude !== null &&
                        report.latitude !== undefined &&
                        Number.isFinite(latitude) &&
                        latitude >= -90 && latitude <= 90 &&
                        report.longitude !== null &&
                        report.longitude !== undefined &&
                        Number.isFinite(longitude) &&
                        longitude >= -180 && longitude <= 180
                    );
                });

                reportCount.textContent = filteredReports.length;

                const locationGroups = new Map();

                filteredReports.forEach(report => {
                    const latitude = Number(report.latitude);
                    const longitude = Number(report.longitude);
                    const key = `${longitude},${latitude}`;

                    if (!locationGroups.has(key)) {
                        locationGroups.set(key, {
                            latitude,
                            longitude,
                            reports: []
                        });
                    }

                    locationGroups.get(key).reports.push(report);
                });

                reportMarkerGroups = Array.from(locationGroups.values());

                reportMarkerShowList = function (reportIds, coordinates) {

                    if (activeReportListPopup) {
                        activeReportListPopup.remove();
                        activeReportListPopup = null;
                    }

                    const locationReports = reportIds
                        .map(id => reports.find(
                            report => String(report.id) === String(id)
                        ))
                        .filter(report =>
                            report &&
                            (!selectedBarangay ||
                                (report.barangay || '__unspecified') === selectedBarangay)
                        );

                    if (locationReports.length === 1) {
                        showReportDetails(locationReports[0]);
                        return;
                    }

                    if (locationReports.length === 0) return;

                    const container = document.createElement('div');
                    container.style.maxHeight = '300px';
                    container.style.overflowY = 'auto';
                    container.style.minWidth = '240px';

                    const heading = document.createElement('strong');
                    heading.textContent = `${locationReports.length} Field Reports`;
                    heading.style.display = 'block';
                    heading.style.marginBottom = '10px';
                    container.appendChild(heading);

                    locationReports.forEach(report => {
                        const item = document.createElement('button');
                        item.type = 'button';

                        Object.assign(item.style, {
                            display: 'block',
                            width: '100%',
                            textAlign: 'left',
                            padding: '9px',
                            marginBottom: '5px',
                            border: '1px solid #e2e8f0',
                            borderRadius: '7px',
                            background: '#ffffff',
                            color: '#1e293b',
                            cursor: 'pointer'
                        });

                        const title = document.createElement('strong');
                        title.textContent = `Field Report #${report.id}`;
                        title.style.display = 'block';

                        const description = document.createElement('small');
                        description.textContent =
                            `${report.reportType || 'Field Report'} · ${report.barangay || 'Unspecified barangay'}`;

                        item.appendChild(title);
                        item.appendChild(description);

                        item.addEventListener('click', function () {
                            if (activeReportListPopup) {
                                activeReportListPopup.remove();
                                activeReportListPopup = null;
                            }

                            showReportDetails(report);
                        });

                        container.appendChild(item);
                    });

                    const popup = activeReportListPopup = new mapboxgl.Popup({
                        closeButton: true,
                        closeOnClick: false,
                        maxWidth: '320px'
                    })
                        .setLngLat(coordinates)
                        .setDOMContent(container)
                        .addTo(map);

                    popup.on('close', function () {
                        if (activeReportListPopup === popup) {
                            activeReportListPopup = null;
                        }
                    });
                };

                if (!reportMarkerOverlay) {
                    reportMarkerOverlay = document.createElement('div');
                    reportMarkerOverlay.id = 'fi-report-dom-markers';

                    Object.assign(reportMarkerOverlay.style, {
                        position: 'absolute',
                        inset: '0',
                        width: '100%',
                        height: '100%',
                        pointerEvents: 'none',
                        zIndex: '10'
                    });

                    map.getContainer().appendChild(reportMarkerOverlay);
                }

                if (!reportMarkerEventsBound) {
                    map.on('move', updateReportDomMarkers);
                    map.on('resize', updateReportDomMarkers);
                    map.on('pitch', updateReportDomMarkers);

                    reportMarkerEventsBound = true;
                }

                updateReportDomMarkers();

                const bounds = new mapboxgl.LngLatBounds();

                reportMarkerGroups.forEach(group => {
                    bounds.extend([
                        group.longitude,
                        group.latitude
                    ]);
                });

                if (!bounds.isEmpty()) {
                    map.fitBounds(bounds, {
                        padding: 80,
                        maxZoom: 16,
                        duration: 1000,
                        pitch: 35
                    });
                }
            }
            async function loadLocalMapLayers() {

                try {
                    const elevationResponse = await fetch(
                        "{{ asset('storage/maps/apalit-elevation.json') }}"
                    );

                    if (!elevationResponse.ok) {
                        throw new Error('Unable to load terrain elevation GeoJSON.');
                    }

                    const elevationData = await elevationResponse.json();

                    map.addSource('fi-local-elevation', {
                        type: 'geojson',
                        data: elevationData
                    });

                    map.addLayer({
                        id: 'fi-local-elevation-fill',
                        type: 'fill',
                        source: 'fi-local-elevation',
                        paint: {
                            'fill-color': ['coalesce', ['get', 'color'], '#64748b'],
                            'fill-opacity': 0.55
                        }
                    });

                    const waterResponse = await fetch(
                        "{{ asset('storage/maps/apalit-water.geojson') }}"
                    );

                    if (!waterResponse.ok) {
                        throw new Error('Unable to load waterways GeoJSON.');
                    }

                    const waterData = await waterResponse.json();

                    map.addSource('fi-local-waterways', {
                        type: 'geojson',
                        data: waterData
                    });

                    map.addLayer({
                        id: 'fi-local-waterways-line',
                        type: 'line',
                        source: 'fi-local-waterways',
                        paint: {
                            'line-color': '#0284c7',
                            'line-width': 2,
                            'line-opacity': 0.9
                        }
                    });

                    const floodZoneResponse = await fetch(
                        "{{ asset('storage/maps/apalit_flood_zones.geojson') }}"
                    );

                    if (!floodZoneResponse.ok) {
                        throw new Error('Unable to load flood-zone GeoJSON.');
                    }

                    const floodZoneData = await floodZoneResponse.json();

                    map.addSource('fi-local-flood-zones', {
                        type: 'geojson',
                        data: floodZoneData
                    });

                    map.addLayer({
                        id: 'fi-local-flood-zones-fill',
                        type: 'fill',
                        source: 'fi-local-flood-zones',
                        paint: {
                            'fill-color': '#2563eb',
                            'fill-opacity': 0.12
                        }
                    });

                    map.addLayer({
                        id: 'fi-local-flood-zones-outline',
                        type: 'line',
                        source: 'fi-local-flood-zones',
                        paint: {
                            'line-color': '#2563eb',
                            'line-width': 1.5,
                            'line-opacity': 0.7
                        }
                    });
                    const barangayBoundaryResponse = await fetch(
                        "{{ asset('storage/maps/apalit_barangay_boundaries.geojson') }}"
                    );

                    if (!barangayBoundaryResponse.ok) {
                        throw new Error('Unable to load administrative barangay boundaries.');
                    }

                    const barangayBoundaryData = await barangayBoundaryResponse.json();

                    if (!Array.isArray(barangayBoundaryData.features) ||
                        barangayBoundaryData.features.length !== 12) {
                        throw new Error('Expected exactly 12 administrative barangay polygons.');
                    }

                    map.addSource('fi-admin-barangay-boundaries', {
                        type: 'geojson',
                        data: barangayBoundaryData
                    });

                    map.addLayer({
                        id: 'fi-admin-barangay-boundary-lines',
                        type: 'line',
                        source: 'fi-admin-barangay-boundaries',
                        paint: {
                            'line-color': '#172554',
                            'line-width': [
                                'interpolate', ['linear'], ['zoom'],
                                9, 1.5,
                                13, 2.5,
                                16, 3.5
                            ],
                            'line-opacity': 0.95
                        }
                    });

                    map.addLayer({
                        id: 'fi-admin-barangay-boundary-labels',
                        type: 'symbol',
                        source: 'fi-admin-barangay-boundaries',
                        layout: {
                            'text-field': ['get', 'brgy_name'],
                            'text-font': ['Open Sans Semibold', 'Arial Unicode MS Regular'],
                            'text-size': [
                                'interpolate', ['linear'], ['zoom'],
                                9, 10,
                                13, 12,
                                16, 14
                            ],
                            'text-anchor': 'center',
                            'text-allow-overlap': false,
                            'text-ignore-placement': false
                        },
                        paint: {
                            'text-color': '#172554',
                            'text-halo-color': '#ffffff',
                            'text-halo-width': 2
                        }
                    });

                    console.info('Apalit administrative barangay boundaries loaded:', 12);
                    console.info('FloodIntel local map layers loaded.');

                } catch (error) {
                    console.error('Local map layer loading failed:', error);
                }
            }

            function setMapLayerVisibility(layerIds, visible) {

                layerIds.forEach(layerId => {
                    if (map.getLayer(layerId)) {
                        map.setLayoutProperty(
                            layerId,
                            'visibility',
                            visible ? 'visible' : 'none'
                        );
                    }
                });
            }

            document.getElementById('toggle-map-controls')
                .addEventListener('click', function () {

                    const body = document.getElementById('fi-map-controls-body');
                    const isHidden = body.style.display === 'none';

                    body.style.display = isHidden ? '' : 'none';
                    this.textContent = isHidden ? 'Hide Controls' : 'Show Controls';
                });

            document.getElementById('layer-elevation')
                .addEventListener('change', function () {
                    setMapLayerVisibility(
                        ['fi-local-elevation-fill'],
                        this.checked
                    );
                });

            document.getElementById('layer-waterways')
                .addEventListener('change', function () {
                    setMapLayerVisibility(
                        ['fi-local-waterways-line'],
                        this.checked
                    );
                });

            document.getElementById('layer-flood-zones')
                .addEventListener('change', function () {
                    setMapLayerVisibility(
                        [
                            'fi-local-flood-zones-fill',
                            'fi-local-flood-zones-outline'
                        ],
                        this.checked
                    );
                });

            document.getElementById('layer-barangay-boundaries')
                .addEventListener('change', function () {
                    setMapLayerVisibility(
                        [
                            'fi-admin-barangay-boundary-lines',
                            'fi-admin-barangay-boundary-labels'
                        ],
                        this.checked
                    );
                });
            let demGrid = null;

            async function loadLocalDEM() {

                const response = await fetch(
                    "{{ asset('storage/maps/apalit-dem.bin') }}"
                );

                if (!response.ok) {
                    throw new Error('Unable to load local DEM binary.');
                }

                const buffer = await response.arrayBuffer();

                if (buffer.byteLength < 40) {
                    throw new Error('DEM binary header is incomplete.');
                }

                const view = new DataView(buffer);

                const width = view.getUint32(0, true);
                const height = view.getUint32(4, true);

                const originLon = view.getFloat64(8, true);
                const originLat = view.getFloat64(16, true);

                const lonResolution = view.getFloat64(24, true);
                const latResolution = view.getFloat64(32, true);

                const headerSize = 40;
                const expectedSize = headerSize + (width * height * 2);

                if (
                    !width ||
                    !height ||
                    buffer.byteLength !== expectedSize
                ) {
                    throw new Error(
                        'DEM binary size does not match its grid header.'
                    );
                }

                demGrid = {
                    width,
                    height,
                    originLon,
                    originLat,
                    lonResolution,
                    latResolution,
                    view,
                    headerSize
                };

                console.info('Local DEM loaded:', {
                    width,
                    height,
                    originLon,
                    originLat,
                    lonResolution,
                    latResolution
                });
            }

            function getLocalElevationAt(lat, lon) {

                if (!demGrid) {
                    return null;
                }

                const {
                    width,
                    height,
                    originLon,
                    originLat,
                    lonResolution,
                    latResolution,
                    view,
                    headerSize
                } = demGrid;

                const col = Math.floor(
                    (lon - originLon) / lonResolution
                );

                const row = Math.floor(
                    (lat - originLat) / latResolution
                );

                if (
                    col < 0 || col >= width ||
                    row < 0 || row >= height
                ) {
                    return null;
                }

                const index = row * width + col;
                const offset = headerSize + (index * 2);

                const elevationCm = view.getInt16(offset, true);

                if (elevationCm === -32768) {
                    return null;
                }

                return elevationCm / 100;
            }

            // ---------------------------------------------------------
            // LOCAL FLOOD SIMULATION
            // ---------------------------------------------------------

            let waterGrid = null;
            let simulationCanvas = null;

            async function loadWaterGrid() {

                const response = await fetch(
                    "{{ asset('storage/maps/apalit-water.bin') }}"
                );

                if (!response.ok) {
                    throw new Error('Unable to load local water mask binary.');
                }

                const buffer = await response.arrayBuffer();

                if (buffer.byteLength < 40) {
                    throw new Error('Water mask binary header is incomplete.');
                }

                const view = new DataView(buffer);

                const width = view.getUint32(0, true);
                const height = view.getUint32(4, true);
                const originLon = view.getFloat64(8, true);
                const originLat = view.getFloat64(16, true);
                const lonResolution = view.getFloat64(24, true);
                const latResolution = view.getFloat64(32, true);

                const headerSize = 40;
                const cellCount = width * height;

                if (!width || !height || buffer.byteLength !== headerSize + cellCount) {
                    throw new Error('Water mask binary size does not match its grid header.');
                }

                if (
                    !demGrid ||
                    width !== demGrid.width ||
                    height !== demGrid.height ||
                    Math.abs(originLon - demGrid.originLon) > 0.000000001 ||
                    Math.abs(originLat - demGrid.originLat) > 0.000000001 ||
                    Math.abs(lonResolution - demGrid.lonResolution) > 0.000000000001 ||
                    Math.abs(latResolution - demGrid.latResolution) > 0.000000000001
                ) {
                    throw new Error('Water mask grid does not match the loaded DEM grid.');
                }

                waterGrid = {
                    width,
                    height,
                    originLon,
                    originLat,
                    lonResolution,
                    latResolution,
                    values: new Uint8Array(buffer, headerSize)
                };

                console.info('Local water mask loaded:', {
                    width,
                    height,
                    waterCells: waterGrid.values.reduce(
                        (total, value) => total + (value === 1 ? 1 : 0),
                        0
                    )
                });
            }

            function simulateFlood(waterSurfaceElevation) {

                if (!demGrid || !waterGrid) {
                    console.warn('Flood simulation skipped: DEM or water mask is unavailable.');
                    return;
                }

                const width = demGrid.width;
                const height = demGrid.height;
                const total = width * height;
                const demView = demGrid.view;
                const headerSize = demGrid.headerSize;
                const mask = waterGrid.values;

                const visited = new Uint8Array(total);
                const queue = new Int32Array(total);

                let head = 0;
                let tail = 0;
                let floodedCount = 0;

                function elevationAtIndex(index) {
                    return demView.getInt16(headerSize + (index * 2), true);
                }

                // Seed the flood from water-mask cells.
                for (let i = 0; i < total; i++) {

                    if (mask[i] !== 1) {
                        continue;
                    }

                    const elevation = elevationAtIndex(i);

                    if (elevation === -32768 || elevation / 100 > waterSurfaceElevation) {
                        continue;
                    }

                    visited[i] = 1;
                    queue[tail++] = i;
                }

                // Flood-fill through adjacent terrain cells below the water surface.
                while (head < tail) {

                    const index = queue[head++];
                    const row = Math.floor(index / width);
                    const col = index % width;

                    const neighbors = [
                        row > 0 ? index - width : -1,
                        row < height - 1 ? index + width : -1,
                        col > 0 ? index - 1 : -1,
                        col < width - 1 ? index + 1 : -1
                    ];

                    for (const neighbor of neighbors) {

                        if (neighbor < 0 || visited[neighbor]) {
                            continue;
                        }

                        const elevation = elevationAtIndex(neighbor);

                        if (
                            elevation === -32768 ||
                            elevation / 100 > waterSurfaceElevation
                        ) {
                            continue;
                        }

                        visited[neighbor] = 1;
                        queue[tail++] = neighbor;
                    }
                }

                if (!simulationCanvas) {
                    simulationCanvas = document.createElement('canvas');
                    simulationCanvas.width = width;
                    simulationCanvas.height = height;
                }

                const context = simulationCanvas.getContext('2d');
                const imageData = context.createImageData(width, height);
                const pixels = imageData.data;

                for (let i = 0; i < total; i++) {

                    if (!visited[i]) {
                        continue;
                    }

                    const elevation = elevationAtIndex(i) / 100;
                    const depth = Math.max(0, waterSurfaceElevation - elevation);
                    const offset = i * 4;

                    pixels[offset] = 0;
                    pixels[offset + 1] = 100;
                    pixels[offset + 2] = 255;
                    pixels[offset + 3] = Math.min(210, 90 + depth * 35);

                    floodedCount++;
                }

                context.putImageData(imageData, 0, 0);

                const west = demGrid.originLon;
                const north = demGrid.originLat;
                const east = west + (width * demGrid.lonResolution);
                const south = north + (height * demGrid.latResolution);

                const coordinates = [
                    [west, north],
                    [east, north],
                    [east, south],
                    [west, south]
                ];

                const imageUrl = simulationCanvas.toDataURL('image/png');

                if (!map.getSource('fi-flood-simulation-source')) {

                    map.addSource('fi-flood-simulation-source', {
                        type: 'image',
                        url: imageUrl,
                        coordinates: coordinates
                    });

                    map.addLayer({
                        id: 'fi-flood-simulation-layer',
                        type: 'raster',
                        source: 'fi-flood-simulation-source',
                        paint: {
                            'raster-opacity': 0.78,
                            'raster-resampling': 'nearest'
                        },
                        layout: {
                            visibility: 'visible'
                        }
                    });

                } else {

                    map.getSource('fi-flood-simulation-source').updateImage({
                        url: imageUrl,
                        coordinates: coordinates
                    });
                }

                const cellWidth = 111320 * Math.cos(
                    demGrid.originLat * Math.PI / 180
                ) * Math.abs(demGrid.lonResolution);

                const cellHeight = 111320 * Math.abs(demGrid.latResolution);
                const floodedAreaHa = (floodedCount * cellWidth * cellHeight) / 10000;

                document.getElementById('simulation-info').textContent =
                    `Water surface: ${waterSurfaceElevation.toFixed(1)} m | ` +
                    `Flooded cells: ${floodedCount.toLocaleString()} | ` +
                    `Estimated flooded area: ${floodedAreaHa.toFixed(2)} ha`;

                console.info('Flood simulation rendered:', {
                    waterSurfaceElevation,
                    floodedCells: floodedCount,
                    estimatedAreaHa: floodedAreaHa
                });
            }

            const simulationSlider = document.getElementById('simulation-slider');
            const simulationValue = document.getElementById('simulation-value');
            const simulationToggle = document.getElementById('layer-simulation');
            const clearSimulationButton = document.getElementById('clear-simulation');

            simulationSlider.addEventListener('input', function () {

                const level = Number(this.value);

                simulationValue.textContent = `${level.toFixed(1)} m`;

                if (simulationToggle.checked) {
                    simulateFlood(level);
                }
            });

            simulationToggle.addEventListener('change', function () {

                const layer = 'fi-flood-simulation-layer';

                if (map.getLayer(layer)) {
                    map.setLayoutProperty(
                        layer,
                        'visibility',
                        this.checked ? 'visible' : 'none'
                    );
                }

                if (this.checked && waterGrid) {
                    simulateFlood(Number(simulationSlider.value));
                }
            });

            clearSimulationButton.addEventListener('click', function () {

                simulationSlider.value = '1';
                simulationValue.textContent = '1.0 m';

                if (map.getLayer('fi-flood-simulation-layer')) {
                    map.setLayoutProperty(
                        'fi-flood-simulation-layer',
                        'visibility',
                        'none'
                    );
                }

                simulationToggle.checked = false;
                document.getElementById('simulation-info').textContent =
                    'Simulation cleared. Enable the simulation layer to display flooding.';
            });
            map.on('click', function (event) {

                
                if (activeReportListPopup) {
                    activeReportListPopup.remove();
                    activeReportListPopup = null;
                }

                closeReportDetails();
const lat = event.lngLat.lat;
                const lon = event.lngLat.lng;

                const elevation = getLocalElevationAt(lat, lon);
                const info = document.getElementById('elevation-info');

                if (elevation === null) {

                    info.textContent =
                        `Coordinates: ${lat.toFixed(6)}, ${lon.toFixed(6)} — ` +
                        'No local elevation data available at this point.';

                    return;
                }

                info.textContent =
                    `Ground elevation: ${elevation.toFixed(2)} m | ` +
                    `Latitude: ${lat.toFixed(6)} | ` +
                    `Longitude: ${lon.toFixed(6)}`;
            });

            map.on('load', async function () {

                await loadLocalMapLayers();

                try {
                    await loadLocalDEM();
                } catch (error) {
                    console.error('Local DEM loading failed:', error);

                    document.getElementById('elevation-info').textContent =
                        'Local DEM could not be loaded. Check the browser console.';
                }

                if (demGrid) {
                    try {
                        await loadWaterGrid();

                        if (document.getElementById('layer-simulation').checked) {
                            simulateFlood(Number(document.getElementById('simulation-slider').value));
                        }
                    } catch (error) {
                        console.error('Flood simulation initialization failed:', error);
                        document.getElementById('simulation-info').textContent =
                            'Simulation initialization failed: ' + error.message;
                    }
                }

                renderMarkers();

                ['fi-report-cluster-circles', 'fi-report-individual-points', 'fi-report-cluster-count'].forEach(layerId => {
                    if (map.getLayer(layerId)) map.moveLayer(layerId);
                });

            });

            barangayFilter.addEventListener('change', function () {

                renderMarkers();

            });

        });
    </script>

@endpush








