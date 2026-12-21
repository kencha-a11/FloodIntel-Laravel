<div class="section">
    <h2>GPS Location (Optional)</h2>

    <p>
        Capture the current location of the field reporter.
        GPS coordinates help BDRRMO identify and verify
        the exact location of the reported incident.
        You can still submit your report without GPS access.
    </p>

    {{-- Latitude --}}
    <div class="form-group">
        <label for="latitude">Latitude</label>

        <input type="number" step="any" min="-90" max="90" id="latitude" name="latitude" value="{{ old('latitude') }}"
            placeholder="Automatically captured using GPS">

        @error('latitude')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Longitude --}}
    <div class="form-group">
        <label for="longitude">Longitude</label>

        <input type="number" step="any" min="-180" max="180" id="longitude" name="longitude"
            value="{{ old('longitude') }}" placeholder="Automatically captured using GPS">

        @error('longitude')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    {{-- GPS Accuracy --}}
    <input type="hidden" name="gps_accuracy_m" id="gps_accuracy_m" value="{{ old('gps_accuracy_m') }}">

    <p id="gpsAccuracyStatus" class="help-text">
        GPS accuracy will appear here after capturing your location.
    </p>

    {{-- Capture GPS --}}
    <button type="button" class="btn btn-secondary" id="captureGpsButton">
        Capture My GPS Location
    </button>

    <p id="locationStatus" class="location-status" aria-live="polite"></p>

    {{-- Reverse Geocoding Result --}}
    <div id="detectedLocation" class="detected-location" hidden>
        <strong>Detected Address</strong>

        <p id="detectedAddress"></p>

        <button type="button" class="btn" id="useDetectedBarangayButton">
            Use Detected Barangay
        </button>

        <small class="help-text">
            Verify the detected barangay before using it.
            Selecting this option will replace your current barangay selection.
        </small>
    </div>
</div>
