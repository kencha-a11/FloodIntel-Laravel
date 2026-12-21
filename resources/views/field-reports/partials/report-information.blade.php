<div class="section">
    <h2>Report Information</h2>

    {{-- General Area --}}
    <div class="form-group">
        <label for="general_area">
            General Area <span class="required">*</span>
        </label>

        <input type="text" id="general_area" name="general_area" value="{{ old('general_area') }}"
            placeholder="Example: Flood-affected area near Apalit Public Market" maxlength="255" required>

        @error('general_area')
            <small class="error">{{ $message }}</small>
        @enderror

        <small class="help-text">
            Identify the general area where the incident or monitoring activity occurred.
        </small>
    </div>

    {{-- Barangay --}}
    <div class="form-group">
        <label for="barangay">
            Barangay <span class="required">*</span>
        </label>

        <select name="barangay" id="barangay" required>
            <option value="">-- Select Barangay --</option>

            @foreach ($locations as $location)
                <option value="{{ $location->barangay }}" @selected(old('barangay') == $location->barangay)>
                    {{ $location->barangay }}
                </option>
            @endforeach
        </select>

        @error('barangay')
            <small class="error">{{ $message }}</small>
        @enderror

        <small class="help-text">
            Select the barangay where the incident or monitoring activity occurred.
            GPS identification may assist in determining the barangay.
        </small>

        <p id="barangayStatus" class="location-status"></p>
    </div>

    {{-- Specific Location --}}
    <div class="form-group">
        <label for="location_name">
            Location Name / Landmark
        </label>

        <input type="text" id="location_name" name="location_name" value="{{ old('location_name') }}"
            placeholder="Example: Near the Barangay Hall" maxlength="255">

        @error('location_name')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Location Description --}}
    <div class="form-group">
        <label for="location_description">
            Sitio / Purok / Location Description
        </label>

        <textarea id="location_description" name="location_description"
            placeholder="Enter sitio, purok, street, or additional location details..."
            maxlength="1000">{{ old('location_description') }}</textarea>

        @error('location_description')
            <small class="error">{{ $message }}</small>
        @enderror

        <small class="help-text">
            Provide additional location details to help responders identify the exact area.
        </small>
    </div>

    {{-- Observation Date and Time --}}
    <div class="form-group">
        <label for="observed_at">
            Observation Date and Time <span class="required">*</span>
        </label>

        <input type="datetime-local" id="observed_at" name="observed_at" value="{{ old('observed_at') }}" required>

        @error('observed_at')
            <small class="error">{{ $message }}</small>
        @enderror

        <small class="help-text">
            Record the actual date and time when the incident was observed
            or the monitoring activity was conducted.
        </small>
    </div>
</div>
