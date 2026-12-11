
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flood Intel Map - Apalit</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        #map {
            height: 100vh;
            width: 100%;
            z-index: 1;
        }

        .control-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 13px;
            color: #444;
        }

        .control-section input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .simulation-note {
            font-size: 12px;
            color: #666;
            line-height: 1.5;
        }

        .control-panel hr {
            border: 0;
            border-top: 1px solid #eee;
            margin: 15px 0;
        }

        .control-panel h3 {
            margin-top: 0;
            color: #333;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .control-panel h4 {
            margin: 0 0 10px;
            font-size: 15px;
            color: #333;
        }

        .slider-container {
            margin-top: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .slider-container label {
            font-weight: bold;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            gap: 8px;
            color: #444;
        }

        input[type=range] {
            width: 100%;
            margin-top: 10px;
            cursor: pointer;
        }

        .legend {
            margin-top: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            font-size: 12px;
            color: #555;
        }

        .color-box {
            width: 17px;
            height: 17px;
            margin-right: 10px;
            border: 1px solid #999;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .panel-note {
            font-size: 12px;
            color: #666;
            line-height: 1.5;
        }

        .simulation-warning {
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 5px;
            padding: 9px;
            font-size: 11px;
            line-height: 1.5;
        }

        .clear-button {
            width: 100%;
            padding: 9px;
            margin-top: 12px;
            border: 0;
            border-radius: 5px;
            background: #374151;
            color: white;
            cursor: pointer;
        }

        .clear-button:hover {
            background: #1f2937;
        }

        #loader {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2000;
            background: rgba(255, 255, 255, 0.95);
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .control-panel {
                top: 10px;
                right: 10px;
                width: min(290px, calc(100vw - 20px));
                max-height: 55vh;
                padding: 13px;
            }

            #map {
                height: 100vh;
            }
        }
    </style>
</head>

<body>

    <div id="map"></div>

    <div id="loader">Loading Map Data...</div>

<div class="control-panel">

    <h3>Flood Intel System</h3>
    <p class="panel-note">Apalit, Pampanga</p>

    <hr>

    <!-- MAP LAYER CONTROLS -->
    <h4>Map Layers</h4>

    <div class="control-section">
        <label for="elevation-toggle">Terrain Elevation</label>
        <input type="checkbox" id="elevation-toggle" checked>
    </div>

    <div class="control-section">
        <label for="water-toggle">Waterways</label>
        <input type="checkbox" id="water-toggle" checked>
    </div>

    <div class="control-section">
        <label for="flood-toggle">Flood Zone Boundaries</label>
        <input type="checkbox" id="flood-toggle" checked>
    </div>

    <div class="control-section">
        <label for="reports-toggle">Verified Field Reports</label>
        <input type="checkbox" id="reports-toggle" checked>
    </div>

    <hr>

    <div id="map-update-status" class="panel-note" style="margin-top:12px;">
        Map data updated: <span id="map-updated-at">Loading…</span><br>
        <span id="map-refresh-note">Checking for new observations every 60 seconds.</span>
    </div>

    <hr>

    <!-- TERRAIN ELEVATION INSPECTION -->
    <div class="slider-container">
        <h4>Terrain Elevation Inspection</h4>

        <p class="panel-note">
            Click anywhere within the DEM coverage to inspect ground elevation.
        </p>

        <div id="elevation-info"
             style="padding:12px;background:#f3f4f6;border-radius:6px;font-size:13px;">
            Select a location on the map.
        </div>
    </div>

    <!-- ELEVATION LEGEND -->
    <div class="legend">
        <h4>Elevation Legend</h4>

        <div class="legend-item">
            <div class="color-box" style="background:#8b0000;"></div>
            Below 0 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#e53935;"></div>
            0–1 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#fb8c00;"></div>
            1–2 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#fdd835;"></div>
            2–3 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#dce775;"></div>
            3–5 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#9ccc65;"></div>
            5–10 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#43a047;"></div>
            10–16 m
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#80cbc4;"></div>
            16+ m
        </div>

        <div class="legend-item">
            <div class="color-box"
                 style="background:#9c27b0;border-radius:50%;"></div>
            Verified Report — No Depth Recorded
        </div>
    </div>

    <hr>

    <!-- OBSERVED FLOOD DEPTH LEGEND -->
    <div class="legend">
        <h4>Observed Flood Depth</h4>

        <div class="legend-item">
            <div class="color-box" style="background:#facc15;border-radius:50%;"></div>
            0.01–0.30 m — Shallow
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#f97316;border-radius:50%;"></div>
            0.31–0.60 m — Moderate
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#ef4444;border-radius:50%;"></div>
            0.61–1.00 m — Deep
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#991b1b;border-radius:50%;"></div>
            Above 1.00 m — Very Deep
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#9ca3af;border-radius:50%;"></div>
            0.00 m — No Standing Floodwater
        </div>

        <p class="panel-note">
            Marker colors represent reported flood depths from approved field
            reports. These are visualization categories, not official warning
            thresholds.
        </p>
    </div>

    <hr>

    <!-- BARANGAY CONDITION LEGEND -->
    <div class="legend">
        <h4>Barangay Condition</h4>

        <div class="legend-item">
            <div class="color-box" style="background:#f3e8ff;border-color:#9c27b0;"></div>
            No Depth Recorded
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#d1d5db;border-color:#9ca3af;"></div>
            0.00 m — No Standing Floodwater
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#fef9c3;border-color:#facc15;"></div>
            0.01–0.30 m — Shallow Flooding
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#ffedd5;border-color:#f97316;"></div>
            0.31–0.60 m — Moderate Flooding
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#fee2e2;border-color:#ef4444;"></div>
            0.61–1.00 m — Deep Flooding
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#fecaca;border-color:#991b1b;"></div>
            Above 1.00 m — Very Deep Flooding
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#f3f4f6;border-color:#6b7280;"></div>
            No verified reports in the last 24 hours
        </div>

        <p class="panel-note">
            Flood-zone polygons use the maximum observed depth from verified
            flood-incident reports in the rolling 24-hour window.
        </p>
    </div>

    <hr>

    <!-- FLOOD SIMULATION -->
    <div class="slider-container">

        <h4>Hypothetical Flood Simulation</h4>

        <div class="simulation-warning">
            Illustrative terrain-based scenario only. This is not a live
            flood forecast or an official flood-depth measurement.
        </div>

        <label for="simulation-slider" style="margin-top:12px;">
            <span>Water-surface elevation:</span>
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

        <div id="simulation-info"
             class="panel-note"
             style="margin-top:10px;">
            Adjust the slider to simulate rising water.
        </div>

        <button
            type="button"
            id="clear-simulation"
            class="clear-button">
            Clear Simulation
        </button>

    </div>

</div>


    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>

        // ==================================================
        // 1. MAP INITIALIZATION
        // ==================================================

        const map = L.map('map', {
            zoomControl: false
        }).setView([14.9500, 120.7600], 13);

        L.control.zoom({
            position: 'bottomright'
        }).addTo(map);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);


        // Actual Copernicus DEM bounds.
        const elevationBounds = [
            [14.9241666667, 120.7272222222],
            [14.9847222222, 120.8730555556]
        ];

        const mapLayers = {};

        const MAP_REFRESH_INTERVAL_MS = 60_000;

        let fieldReports = @json($fieldReports);
        let barangaySummaries = @json($barangaySummaries);
        let lastSuccessfulUpdateAt = @json($lastUpdatedAt);

        let reportMarkers = new Map();

        let refreshTimer = null;
        let isRefreshing = false;

        let demGrid = null;
        let waterGrid = null;

        let inspectionMarker = null;
        let simulationLayer = null;
        let layerControl = null;


        // ==================================================
        // 2. HELPER FUNCTIONS
        // ==================================================

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }


        async function loadGeoJSON(url) {

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error(
                    `Unable to load ${url}: ${response.status}`
                );
            }

            return await response.json();
        }


        function normalizeBarangayName(name) {
            return String(name ?? '')
                .trim()
                .toLowerCase()
                .replace(/\s*\([^)]*\)\s*$/, '');
        }

        function getBarangaySummary(properties) {
            const p = properties || {};
            const key = normalizeBarangayName(p.BRGY_NAME);

            return key ? (barangaySummaries[key] ?? null) : null;
        }

        function getFloodZoneStyle(summary) {
            const condition = summary ? summary.condition : null;

            if (condition) {
                return {
                    color: condition.color,
                    weight: 1.5,
                    opacity: 0.85,
                    fillColor: condition.fill_color,
                    fillOpacity: 0.18
                };
            }

            return {
                color: '#6b7280',
                weight: 1.5,
                opacity: 0.7,
                fillColor: '#f3f4f6',
                fillOpacity: 0.08
            };
        }

        function formatDepth(value) {
            return value !== null && value !== undefined
                ? Number(value).toFixed(2) + ' m'
                : 'No depth recorded';
        }

        function formatUpdateTime(value) {
            if (!value) {
                return 'Not available';
            }

            const date = new Date(value);

            return Number.isNaN(date.getTime())
                ? 'Not available'
                : date.toLocaleString();
        }

        function updateMapUpdateStatus(isoTime, note) {
            const updatedAt = document.getElementById('map-updated-at');
            const refreshNote = document.getElementById('map-refresh-note');

            if (updatedAt) {
                updatedAt.textContent = formatUpdateTime(isoTime);
            }

            if (refreshNote && note) {
                refreshNote.textContent = note;
            }
        }

        function buildFloodZonePopup(properties) {
            const p = properties || {};

            const barangayName = p.BRGY_NAME ?? 'Not specified';

            const summary = getBarangaySummary(p);

            const condition = summary ? summary.condition : null;

            const conditionLabel = escapeHtml(
                condition ? condition.label : 'No Verified Reports'
            );

            const conditionColor = escapeHtml(
                condition ? condition.color : '#6b7280'
            );

            const conditionFill = escapeHtml(
                condition ? condition.fill_color : '#f3f4f6'
            );

            const barangay = escapeHtml(barangayName);

            const area = p.Area_ha != null
                ? Number(p.Area_ha).toFixed(2) + ' ha'
                : 'Not specified';

            let summaryHtml = `
                <hr>
                <b>Barangay Condition (Last 24 Hours)</b><br><br>

                <span style="
                    display:inline-block;
                    width:12px;
                    height:12px;
                    margin-right:7px;
                    border:1px solid ${conditionColor};
                    border-radius:2px;
                    background:${conditionFill};
                "></span>

                <b>${conditionLabel}</b><br><br>
            `;

            if (summary) {
                const reportCount = Number(
                    summary.verified_report_count ?? 0
                );

                const latestDepth = formatDepth(
                    summary.latest_observed_depth_m
                );

                const maximumDepth = formatDepth(
                    summary.maximum_observed_depth_m
                );

                const lastObserved = summary.last_observed_at
                    ? escapeHtml(
                        new Date(summary.last_observed_at).toLocaleString()
                    )
                    : 'Not specified';

                summaryHtml += `
                    <b>Verified Flood Incident Summary</b><br>

                    Verified reports: <b>${reportCount}</b><br>

                    Latest observed depth: <b>${latestDepth}</b><br>

                    Maximum observed depth: <b>${maximumDepth}</b><br>

                    Last observation: ${lastObserved}
                `;
            } else {
                summaryHtml += `
                    <b>Verified Flood Incident Summary</b><br>
                    No verified flood-incident reports recorded
                    for this barangay in the last 24 hours.
                `;
            }

            return `
                <div style="min-width:220px;">
                    <b>Barangay Flood Intelligence</b><br><br>

                    Barangay: ${barangay}<br>
                    Mapped area: ${escapeHtml(area)}

                    ${summaryHtml}

                    <hr>

                    <small>
                        Summary is based on verified flood-incident reports
                        with valid mapped coordinates. Reported depths are
                        field observations, not measurements covering the
                        entire barangay. These values are not official
                        warning thresholds.
                    </small>
                </div>
            `;
        }

        function applyFloodZoneSummaries() {
            if (!mapLayers.floodZones) {
                return;
            }

            mapLayers.floodZones.eachLayer(function (layer) {
                const p = layer.feature && layer.feature.properties
                    ? layer.feature.properties
                    : {};

                layer.setStyle(
                    getFloodZoneStyle(getBarangaySummary(p))
                );

                layer.bindPopup(buildFloodZonePopup(p));
            });
        }


        // ==================================================
        // 3. LOAD ELEVATION GEOJSON
        // ==================================================

        async function loadElevationLayer() {

            const data = await loadGeoJSON(
                "{{ asset('storage/maps/apalit-elevation.json') }}"
            );

            const elevationLayer = L.geoJSON(data, {

                style: function (feature) {

                    const properties = feature.properties || {};

                    const color = properties.color || '#999999';

                    return {
                        color: color,
                        fillColor: color,
                        weight: 0,
                        opacity: 0,
                        fillOpacity: 0.75
                    };
                },

                onEachFeature: function (feature, layer) {

                    const p = feature.properties || {};

                    layer.bindPopup(`
                        <b>Terrain Elevation</b><br>
                        Range: ${escapeHtml(p.label ?? 'Not specified')}<br>
                        <small>Copernicus DEM-derived elevation.</small>
                    `);
                }

            });

            mapLayers.elevation = elevationLayer;

            elevationLayer.addTo(map);

            console.log(
                'Elevation features loaded:',
                data.features.length
            );

            console.log(
                'Elevation properties:',
                data.features.slice(0, 5).map(f => f.properties)
            );
        }


        // ==================================================
        // 4. LOAD WATERWAYS
        // ==================================================

        async function loadWaterLayer() {

            const data = await loadGeoJSON(
                "{{ asset('storage/maps/apalit-water.geojson') }}"
            );

            const waterLayer = L.geoJSON(data, {

                style: {
                    color: '#0284c7',
                    weight: 2,
                    opacity: 0.9,
                    fillColor: '#38bdf8',
                    fillOpacity: 0.35
                },

                onEachFeature: function (feature, layer) {

                    layer.bindPopup('<b>Mapped Waterway</b>');
                }

            });

            mapLayers.water = waterLayer;

            waterLayer.addTo(map);
        }


        // ==================================================
        // 5. LOAD FLOOD ZONE BOUNDARIES
        // ==================================================

        async function loadFloodZones() {

            const data = await loadGeoJSON(
                "{{ asset('storage/maps/apalit_flood_zones.geojson') }}"
            );

            const floodLayer = L.geoJSON(data, {

                style: function (feature) {
                    return getFloodZoneStyle(
                        getBarangaySummary(feature.properties)
                    );
                },

                onEachFeature: function (feature, layer) {
                    layer.bindPopup(
                        buildFloodZonePopup(feature.properties)
                    );
                }

            });

            mapLayers.floodZones = floodLayer;

            floodLayer.addTo(map);
        }


        // ==================================================
        // 6. LOAD DEM BINARY
        // ==================================================

        async function loadDEM() {

            const response = await fetch(
                "{{ asset('storage/maps/apalit-dem.bin') }}"
            );

            if (!response.ok) {
                throw new Error('Unable to load DEM binary.');
            }

            const buffer = await response.arrayBuffer();

            const view = new DataView(buffer);

            const width = view.getUint32(0, true);
            const height = view.getUint32(4, true);

            const originLon = view.getFloat64(8, true);
            const originLat = view.getFloat64(16, true);

            const lonResolution = view.getFloat64(24, true);
            const latResolution = view.getFloat64(32, true);

            const headerSize = 40;

            const expectedSize =
                headerSize + width * height * 2;

            if (buffer.byteLength !== expectedSize) {
                throw new Error(
                    'DEM binary size does not match its header.'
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

            console.log('DEM loaded:', {
                width,
                height,
                originLon,
                originLat,
                lonResolution,
                latResolution
            });
        }


        // ==================================================
        // 7. LOAD WATER BINARY
        // ==================================================

        async function loadWaterGrid() {

            const response = await fetch(
                "{{ asset('storage/maps/apalit-water.bin') }}"
            );

            if (!response.ok) {
                throw new Error('Unable to load water binary.');
            }

            const buffer = await response.arrayBuffer();

            const view = new DataView(buffer);

            const width = view.getUint32(0, true);
            const height = view.getUint32(4, true);

            const originLon = view.getFloat64(8, true);
            const originLat = view.getFloat64(16, true);

            const lonResolution = view.getFloat64(24, true);
            const latResolution = view.getFloat64(32, true);

            const headerSize = 40;

            const expectedSize =
                headerSize + width * height;

            if (buffer.byteLength !== expectedSize) {
                throw new Error(
                    'Water binary size does not match its header.'
                );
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

            // Ensure the water grid matches the DEM grid.
            if (
                !demGrid ||
                demGrid.width !== width ||
                demGrid.height !== height ||
                demGrid.originLon !== originLon ||
                demGrid.originLat !== originLat ||
                demGrid.lonResolution !== lonResolution ||
                demGrid.latResolution !== latResolution
            ) {
                throw new Error(
                    'Water grid does not match the DEM grid.'
                );
            }

            console.log('Water grid loaded.');
        }


        // ==================================================
        // 8. GET ELEVATION AT COORDINATES
        // ==================================================

        function getElevationAt(lat, lon) {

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

            const byteOffset =
                headerSize + index * 2;

            const elevationCm = view.getInt16(
                byteOffset,
                true
            );

            if (elevationCm === -32768) {
                return null;
            }

            return elevationCm / 100;
        }


        // ==================================================
        // 9. MAP CLICK: ELEVATION INSPECTION
        // ==================================================

        map.on('click', function (event) {

            const { lat, lng } = event.latlng;

            const elevation = getElevationAt(lat, lng);

            const info = document.getElementById(
                'elevation-info'
            );

            if (inspectionMarker) {
                map.removeLayer(inspectionMarker);
            }

            inspectionMarker = L.marker([lat, lng]).addTo(map);

            if (elevation === null) {

                info.innerHTML = `
                    <b>Elevation unavailable</b><br>
                    No valid DEM value exists at this location.
                `;

                inspectionMarker.bindPopup(`
                    <b>Elevation unavailable</b><br>
                    No valid DEM value exists at this location.<br>
                    Latitude: ${lat.toFixed(6)}<br>
                    Longitude: ${lng.toFixed(6)}
                `).openPopup();

                return;
            }

            info.innerHTML = `
                <b>Ground Elevation</b>

                <div style="
                    font-size:24px;
                    font-weight:bold;
                    color:#166534;
                    margin:5px 0;
                ">
                    ${elevation.toFixed(2)} m
                </div>

                <hr>

                Latitude: ${lat.toFixed(6)}<br>
                Longitude: ${lng.toFixed(6)}
            `;

            inspectionMarker.bindPopup(`
                <b>Terrain Elevation</b><br>
                Elevation: ${elevation.toFixed(2)} meters<br>
                Latitude: ${lat.toFixed(6)}<br>
                Longitude: ${lng.toFixed(6)}
            `).openPopup();

        });


        // ==================================================
        // 10. VERIFIED FIELD REPORTS WITH OBSERVED DEPTH
        // ==================================================

        function getFloodDepthColor(depth) {

            if (depth === null || !Number.isFinite(depth) || depth < 0) {
                return '#9c27b0'; // No depth recorded
            }

            if (depth === 0) {
                return '#9ca3af'; // No standing floodwater
            }

            if (depth <= 0.30) {
                return '#facc15'; // Shallow
            }

            if (depth <= 0.60) {
                return '#f97316'; // Moderate
            }

            if (depth <= 1.00) {
                return '#ef4444'; // Deep
            }

            return '#991b1b'; // Very deep
        }


        function reportCoordinates(report) {
            if (
                report.latitude == null ||
                report.longitude == null
            ) {
                return null;
            }

            const lat = Number(report.latitude);
            const lon = Number(report.longitude);

            if (
                !Number.isFinite(lat) ||
                !Number.isFinite(lon) ||
                lat < -90 || lat > 90 ||
                lon < -180 || lon > 180
            ) {
                return null;
            }

            return { lat, lon };
        }

        function reportDepth(report) {
            const rawDepth = report.water_depth_m;

            if (
                rawDepth === null ||
                rawDepth === undefined ||
                rawDepth === '' ||
                !Number.isFinite(Number(rawDepth)) ||
                Number(rawDepth) < 0
            ) {
                return null;
            }

            return Number(rawDepth);
        }

        function getReportMarkerStyle(depth) {
            return {
                radius: 9,
                fillColor: getFloodDepthColor(depth),
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.95
            };
        }

        function buildFieldReportPopup(report, markerColor) {
            const depth = reportDepth(report);

            const barangay = escapeHtml(
                report.barangay ?? 'Not specified'
            );

            const location = escapeHtml(
                report.location_name ?? 'Not specified'
            );

            const depthText = depth !== null
                ? depth.toFixed(2) + ' m'
                : 'Not recorded';

            const observedAt = report.observed_at
                ? escapeHtml(
                    new Date(report.observed_at).toLocaleString()
                )
                : 'Not specified';

            const gpsAccuracy = (
                report.gps_accuracy_m !== null &&
                report.gps_accuracy_m !== undefined &&
                Number.isFinite(Number(report.gps_accuracy_m))
            )
                ? Number(report.gps_accuracy_m).toFixed(2) + ' meters'
                : 'Not available';

            const reportId = encodeURIComponent(report.id);

            return `
                <div style="min-width:190px;">

                    <b>Verified Flood Report</b>

                    <hr>

                    Barangay: ${barangay}<br>

                    Location: ${location}<br>

                    <b>Observed Flood Depth:</b>

                    <span style="
                        color:${markerColor};
                        font-weight:bold;
                    ">
                        ${depthText}
                    </span>

                    <br>

                    Observed at: ${observedAt}<br>

                    GPS accuracy: ${gpsAccuracy}

                    <br><br>

                    <a href="/field-reports/${reportId}">
                        View Full Report
                    </a>

                </div>
            `;
        }

        function updateFieldReports(reports) {
            const activeReportIds = new Set();

            reports.forEach(function (report) {
                const coordinates = reportCoordinates(report);

                if (!coordinates) {
                    return;
                }

                const reportId = String(report.id);
                activeReportIds.add(reportId);

                const depth = reportDepth(report);
                const style = getReportMarkerStyle(depth);
                const popupContent = buildFieldReportPopup(
                    report,
                    style.fillColor
                );

                const existingMarker = reportMarkers.get(reportId);

                if (existingMarker) {
                    existingMarker.setLatLng([
                        coordinates.lat,
                        coordinates.lon
                    ]);

                    existingMarker.setStyle(style);
                    existingMarker.bindPopup(popupContent);

                    return;
                }

                const marker = L.circleMarker(
                    [coordinates.lat, coordinates.lon],
                    style
                );

                marker.bindPopup(popupContent);

                reportMarkers.set(reportId, marker);
                mapLayers.reports.addLayer(marker);
            });

            reportMarkers.forEach(function (marker, reportId) {
                if (activeReportIds.has(reportId)) {
                    return;
                }

                mapLayers.reports.removeLayer(marker);
                reportMarkers.delete(reportId);
            });
        }

        function loadFieldReports() {
            mapLayers.reports = L.featureGroup();

            updateFieldReports(fieldReports);

            mapLayers.reports.addTo(map);

            console.log(
                'Verified field reports loaded:',
                fieldReports.length
            );
        }


        // ==================================================
        // 11. HYPOTHETICAL FLOOD SIMULATION
        // ==================================================

        function simulateFlood(waterSurfaceElevation) {

            if (!demGrid || !waterGrid) {
                return;
            }

            const {
                width,
                height,
                view,
                headerSize
            } = demGrid;

            const waterMask = waterGrid.values;

            const total = width * height;

            const visited = new Uint8Array(total);

            // Maximum queue size is the number of grid cells.
            const queue = new Int32Array(total);

            let head = 0;
            let tail = 0;

            // ------------------------------------------
            // Find starting cells along mapped waterways.
            // ------------------------------------------

            for (let i = 0; i < total; i++) {

                if (waterMask[i] !== 1) {
                    continue;
                }

                const elevationCm = view.getInt16(
                    headerSize + i * 2,
                    true
                );

                if (elevationCm === -32768) {
                    continue;
                }

                const elevation = elevationCm / 100;

                if (elevation <= waterSurfaceElevation) {

                    visited[i] = 1;

                    queue[tail++] = i;
                }
            }

            // ------------------------------------------
            // Flood propagation using four neighbors.
            // ------------------------------------------

            while (head < tail) {

                const current = queue[head++];

                const row = Math.floor(current / width);

                const col = current % width;

                const neighbors = [

                    row > 0
                        ? current - width
                        : -1,

                    row < height - 1
                        ? current + width
                        : -1,

                    col > 0
                        ? current - 1
                        : -1,

                    col < width - 1
                        ? current + 1
                        : -1

                ];

                for (const next of neighbors) {

                    if (next < 0 || visited[next]) {
                        continue;
                    }

                    const elevationCm = view.getInt16(
                        headerSize + next * 2,
                        true
                    );

                    if (elevationCm === -32768) {
                        continue;
                    }

                    const elevation = elevationCm / 100;

                    if (elevation <= waterSurfaceElevation) {

                        visited[next] = 1;

                        queue[tail++] = next;
                    }
                }
            }

            // ------------------------------------------
            // Render the simulated inundation.
            // ------------------------------------------

            const canvas = document.createElement('canvas');

            canvas.width = width;
            canvas.height = height;

            const context = canvas.getContext('2d');

            const image = context.createImageData(
                width,
                height
            );

            let floodedCells = 0;

            for (let i = 0; i < total; i++) {

                if (!visited[i]) {
                    continue;
                }

                const elevationCm = view.getInt16(
                    headerSize + i * 2,
                    true
                );

                const elevation = elevationCm / 100;

                const simulatedDepth = Math.max(
                    0,
                    waterSurfaceElevation - elevation
                );

                const offset = i * 4;

                // Blue simulated inundation.
                image.data[offset] = 0;
                image.data[offset + 1] = 100;
                image.data[offset + 2] = 255;

                image.data[offset + 3] = Math.min(
                    190,
                    75 + simulatedDepth * 45
                );

                floodedCells++;
            }

            context.putImageData(image, 0, 0);

            // Remove previous simulation overlay.
            if (simulationLayer) {

                map.removeLayer(simulationLayer);

                if (layerControl) {
                    layerControl.removeLayer(simulationLayer);
                }
            }

            // Add new simulation overlay.
            simulationLayer = L.imageOverlay(
                canvas.toDataURL('image/png'),
                elevationBounds,
                {
                    opacity: 0.85,
                    interactive: false
                }
            ).addTo(map);

            if (layerControl) {

                layerControl.addOverlay(
                    simulationLayer,
                    'Hypothetical Flood Simulation'
                );
            }

            // ------------------------------------------
            // Approximate raster area.
            // ------------------------------------------

            const centerLat =
                demGrid.originLat +
                (demGrid.height * demGrid.latResolution / 2);

            const cellWidthMeters =
                Math.abs(demGrid.lonResolution) *
                111320 *
                Math.cos(centerLat * Math.PI / 180);

            const cellHeightMeters =
                Math.abs(demGrid.latResolution) *
                111320;

            const cellAreaSquareMeters =
                cellWidthMeters * cellHeightMeters;

            const estimatedAreaHectares =
                (floodedCells * cellAreaSquareMeters) / 10000;

            // ------------------------------------------
            // Update simulation information.
            // ------------------------------------------

            document.getElementById(
                'simulation-info'
            ).innerHTML = `

                <b>Illustrative simulation results</b><br><br>

                Connected raster cells:
                ${floodedCells.toLocaleString()}<br>

                Approximate simulated raster area:
                ${estimatedAreaHectares.toFixed(2)} ha

                <br><br>

                <small>
                    Area includes connected mapped waterway cells.
                    It is not a verified affected-area measurement.
                </small>
            `;
        }


        // ==================================================
        // 12. LAYER CONTROL
        // ==================================================

        function addLayerControl() {

            layerControl = L.control.layers(null, {

                'Terrain Elevation': mapLayers.elevation,

                'Waterways': mapLayers.water,

                'Flood Zone Boundaries': mapLayers.floodZones,

                'Verified Field Reports': mapLayers.reports

            }, {

                collapsed: false

            }).addTo(map);
        }


        // ==================================================
        // 13. SIMULATION SLIDER
        // ==================================================

        document.getElementById(
            'simulation-slider'
        ).addEventListener('input', function (event) {

            const level = parseFloat(event.target.value);

            document.getElementById(
                'simulation-value'
            ).textContent = level.toFixed(1) + ' m';

            simulateFlood(level);

        });


        // ==================================================
        // 14. CLEAR SIMULATION
        // ==================================================

        document.getElementById(
            'clear-simulation'
        ).addEventListener('click', function () {

            if (simulationLayer) {

                map.removeLayer(simulationLayer);

                if (layerControl) {
                    layerControl.removeLayer(simulationLayer);
                }

                simulationLayer = null;
            }

            document.getElementById(
                'simulation-info'
            ).textContent = 'Simulation cleared.';

            document.getElementById(
                'simulation-slider'
            ).value = 1;

            document.getElementById(
                'simulation-value'
            ).textContent = '1.0 m';

        });


        // ==================================================
        // 15. MAP CONTROL CHECKBOXES
        // ==================================================

        function setupMapControls() {

            const controls = [
                {
                    id: 'elevation-toggle',
                    layer: 'elevation'
                },
                {
                    id: 'water-toggle',
                    layer: 'water'
                },
                {
                    id: 'flood-toggle',
                    layer: 'floodZones'
                },
                {
                    id: 'reports-toggle',
                    layer: 'reports'
                }
            ];

            controls.forEach(function (control) {

                const checkbox = document.getElementById(control.id);
                const layer = mapLayers[control.layer];

                if (!checkbox || !layer) {
                    return;
                }

                checkbox.addEventListener('change', function () {

                    if (checkbox.checked) {
                        map.addLayer(layer);
                    } else {
                        map.removeLayer(layer);
                    }

                });

            });
        }


        // ==================================================
        // 16. PERIODIC OBSERVATION REFRESH
        // ==================================================

        async function refreshMapData() {
            if (isRefreshing) {
                return;
            }

            isRefreshing = true;

            try {
                const response = await fetch("{{ route('map.data') }}", {
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(
                        `Unable to refresh map data: ${response.status}`
                    );
                }

                const data = await response.json();

                fieldReports = Array.isArray(data.fieldReports)
                    ? data.fieldReports
                    : [];

                barangaySummaries = data.barangaySummaries ?? {};

                lastSuccessfulUpdateAt = data.lastUpdatedAt ?? null;

                updateFieldReports(fieldReports);
                applyFloodZoneSummaries();

                updateMapUpdateStatus(
                    lastSuccessfulUpdateAt,
                    'Updated automatically. Checking again every 60 seconds.'
                );
            } catch (error) {
                console.error('Map refresh failed:', error);

                updateMapUpdateStatus(
                    lastSuccessfulUpdateAt,
                    'Refresh failed. Showing the last successful update.'
                );
            } finally {
                isRefreshing = false;
            }
        }


        // ==================================================
        // 17. INITIALIZE MAP
        // ==================================================

        async function initMap() {

            try {

                // Load DEM first because the water grid depends on it.
                await loadDEM();

                // Load remaining map data.
                await Promise.all([
                    loadWaterGrid(),
                    loadElevationLayer(),
                    loadWaterLayer(),
                    loadFloodZones()
                ]);

                // Load verified field reports.
                loadFieldReports();

                // Create Leaflet layer control.
                addLayerControl();

                // Connect control-panel checkboxes.
                setupMapControls();

                // Fit map to DEM coverage.
                map.fitBounds(
                    L.latLngBounds(elevationBounds)
                );

                // Initial illustrative simulation.
                simulateFlood(1.0);

                updateMapUpdateStatus(
                    lastSuccessfulUpdateAt,
                    'Checking for new observations every 60 seconds.'
                );

                refreshTimer = setInterval(
                    refreshMapData,
                    MAP_REFRESH_INTERVAL_MS
                );

            } catch (error) {

                console.error(
                    'Map initialization error:',
                    error
                );

                document.getElementById(
                    'loader'
                ).textContent =
                    'Map data could not be loaded. Check the browser console.';

                return;
            }

            document.getElementById(
                'loader'
            ).style.display = 'none';
        }


        // Start the map.
        initMap();

    </script>

</body>
</html>
