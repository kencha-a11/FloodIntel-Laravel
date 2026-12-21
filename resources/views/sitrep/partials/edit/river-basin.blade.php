{{-- II. EFFECTS — RIVER BASIN ASSESSMENT --}}
<section class="fi-card sitrep-edit-card">
    <h3>II. Effects — River Basin Assessment</h3>

    <input type="hidden" name="stations_present" value="1">

    <div class="sitrep-edit-field full-width">
        <label for="station_source">Station Information Source</label>
        <input type="text" id="station_source" name="station_source" class="fi-input" maxlength="255" required
            value="{{ old('station_source', $sitrep->station_source ?? 'Barangay DRRM Sulipan') }}">
    </div>

    @php
        $stationRows = old('stations_present')
            ? (array) old('stations', [])
            : $sitrep->stations->map(fn($station) => [
                'id' => $station->id,
                'station' => $station->station,
                'water_level' => $station->water_level,
                'alert_level' => $station->alert_level,
                'alarm_level' => $station->alarm_level,
                'critical_level' => $station->critical_level,
            ])->values()->all();
        $stationNext = count($stationRows) ? max(array_map('intval', array_keys($stationRows))) + 1 : 0;
    @endphp

    <div id="station-rows" data-next-index="{{ $stationNext }}">
        @foreach ($stationRows as $index => $station)
            <div class="fi-card station-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="stations[{{ $index }}][id]" value="{{ $station['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field full-width">
                        <label>Station Name</label>
                        <input type="text" name="stations[{{ $index }}][station]" class="fi-input" required
                            value="{{ $station['station'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Water Level (m)</label>
                        <input type="number" name="stations[{{ $index }}][water_level]" class="fi-input"
                            step="0.01" min="0" max="999.99" required value="{{ $station['water_level'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Alert Level (m)</label>
                        <input type="number" name="stations[{{ $index }}][alert_level]" class="fi-input"
                            step="0.01" min="0" max="999.99" value="{{ $station['alert_level'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Alarm Level (m)</label>
                        <input type="number" name="stations[{{ $index }}][alarm_level]" class="fi-input"
                            step="0.01" min="0" max="999.99" value="{{ $station['alarm_level'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Critical Level (m)</label>
                        <input type="number" name="stations[{{ $index }}][critical_level]" class="fi-input"
                            step="0.01" min="0" max="999.99" value="{{ $station['critical_level'] ?? '' }}">
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.station-row').remove()">Remove Station</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addStationRow()">
        + Add Monitoring Station
    </button>
</section>
