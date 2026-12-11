<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Field Report - FloodIntel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            margin: 0;
            padding: 24px;
            color: #1f2937;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input,
        select,
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 6px;
            background: #1769aa;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-secondary {
            background: #475569;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }

        .section {
            margin-top: 28px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }

        .location-status {
            margin-top: 8px;
            font-size: 14px;
        }

        .required {
            color: #dc2626;
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('field-reports.index') }}">← Back to Report Types</a>

        <h1>{{ $reportType->name }}</h1>
        <p>{{ $reportType->description }}</p>

        @if ($errors->any())
            <div class="error">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('field-reports.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="client_uuid" id="client_uuid">

            <input type="hidden" name="report_type_id" value="{{ $reportType->id }}">

            <div class="section">
                <h2>Report Information</h2>

                <div class="form-group">
                    <label for="barangay">
                        Barangay <span class="required">*</span>
                    </label>

                    <select name="barangay" id="barangay" required>
                        <option value="">-- Select Barangay --</option>

                        @foreach ($locations as $location)
                            <option value="{{ $location->barangay }}"
                                @selected(old('barangay') == $location->barangay)>
                                {{ $location->barangay }}
                            </option>
                        @endforeach
                    </select>

                    <small>Select one of the 12 official barangays of Apalit.</small>

                    <p id="barangayStatus" class="location-status"></p>
                </div>


                <div class="form-group">
                    <label for="location_name">Location Name</label>

                    <input type="text" id="location_name" name="location_name" value="{{ old('location_name') }}"
                        placeholder="Example: Near the barangay hall">
                </div>

                <div class="form-group">
                    <label for="location_description">Location Description</label>

                    <textarea id="location_description"
                        name="location_description">{{ old('location_description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="observed_at">
                        Observation Date and Time <span class="required">*</span>
                    </label>

                    <input type="datetime-local" id="observed_at" name="observed_at" value="{{ old('observed_at') }}"
                        required>
                </div>
            </div>

            <div class="section">
                <h2>Dynamic Report Fields</h2>

                @foreach ($reportType->fields as $field)

                    @php
    $fieldName = 'field_values[' . $field->field_key . ']';

    $options = $field->options;

    if (is_string($options)) {
        $options = json_decode($options, true);
    }

    $options = is_array($options) ? $options : [];
                    @endphp

                    <div class="form-group">

                        <label for="field_{{ $field->field_key }}">
                            {{ $field->label }}

                            @if ($field->is_required)
                                <span class="required">*</span>
                            @endif

                            @if ($field->unit)
                                ({{ $field->unit }})
                            @endif
                        </label>

                        @if ($field->input_type === 'textarea')

                            <textarea id="field_{{ $field->field_key }}" name="{{ $fieldName }}"
                                @required($field->is_required)>{{ old('field_values.' . $field->field_key) }}</textarea>

                        @elseif ($field->input_type === 'select')

                            <select id="field_{{ $field->field_key }}" name="{{ $fieldName }}" @required($field->is_required)
                                >
                                <option value="">Select an option</option>

                                @foreach ($options as $option)
                                    <option value="{{ $option }}" @selected(old('field_values.' . $field->field_key) == $option)>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>

                        @elseif ($field->input_type === 'number')

                            <input type="number" step="any" id="field_{{ $field->field_key }}" name="{{ $fieldName }}"
                                value="{{ old('field_values.' . $field->field_key) }}" @required($field->is_required)>

                        @else

                            <input type="text" id="field_{{ $field->field_key }}" name="{{ $fieldName }}"
                                value="{{ old('field_values.' . $field->field_key) }}" @required($field->is_required)>

                        @endif

                    </div>

                @endforeach
            </div>

            <div class="section">
                <h2>GPS Location</h2>

                <p>
                    Capture the current location of the field reporter.
                    Allow location access when your browser asks for permission.
                </p>

                <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude') }}" required>
                </div>

                <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude') }}" required>
                </div>

                <input
                    type="hidden"
                    name="gps_accuracy_m"
                    id="gps_accuracy_m"
                    value="{{ old('gps_accuracy_m') }}"
                >

                <button type="button" class="btn btn-secondary" id="captureGpsButton" onclick="captureLocation()">
                    Capture My GPS Location
                </button>

                <p id="locationStatus" class="location-status"></p>

                <div id="detectedLocation" style="display:none; margin-top:15px;">
                    <strong>Detected Address</strong>
                    <p id="detectedAddress"></p>

                    <button type="button" class="btn" onclick="useDetectedBarangay()">
                        Use Detected Barangay
                    </button>
                </div>
            </div>


            <div class="section">
                <h2>Photographic Evidence</h2>

                <div class="form-group">
                    <label for="photos">Upload Photos</label>

                    <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
                    <small>Maximum 10 images, 10 MB each.</small>
                </div>
            </div>

            <div class="section">
                <h2>Additional Remarks</h2>

                <div class="form-group">
                    <label for="remarks">Remarks</label>

                    <textarea id="remarks" name="remarks">{{ old('remarks') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn">
                Submit Field Report
            </button>

        </form>
    </div>

    <script>

        // Generate a unique ID for this report submission.
        document.getElementById('client_uuid').value =
            (window.crypto && crypto.randomUUID)
                ? crypto.randomUUID()
                : 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
                    const r = Math.random() * 16 | 0;
                    const v = c === 'x' ? r : (r & 0x3 | 0x8);
                    return v.toString(16);
                });

        // Set observation time to current local time.
        const observedAt = document.getElementById('observed_at');

        if (!observedAt.value) {
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            observedAt.value = now.toISOString().slice(0, 16);
        }

        // Barangay dropdown handling
        const barangayInput = document.getElementById('barangay');
        const barangayStatus = document.getElementById('barangayStatus');

        let detectedBarangay = null;

        barangayInput.addEventListener('change', function () {
            if (this.value) {
                barangayStatus.textContent = 'Barangay selected.';
                barangayStatus.style.color = 'green';
            } else {
                barangayStatus.textContent = '';
            }
        });

        // Capture GPS coordinates.
        function captureLocation() {
            const status = document.getElementById('locationStatus');
            const button = document.getElementById('captureGpsButton');

            if (!navigator.geolocation) {
                status.textContent = 'GPS is not supported by this browser.';
                return;
            }

            status.textContent = 'Getting your GPS location...';
            button.disabled = true;

            navigator.geolocation.getCurrentPosition(
                async function (position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    const accuracy = position.coords.accuracy;

                    document.getElementById('latitude').value = latitude;
                    document.getElementById('longitude').value = longitude;
                    document.getElementById('gps_accuracy_m').value = accuracy;

                    status.textContent =
                        'GPS captured. Accuracy: approximately ' +
                        Math.round(position.coords.accuracy) + ' meters.';

                    button.disabled = false;

                    await reverseGeocode(latitude, longitude);
                },
                function (error) {
                    status.textContent = 'Unable to capture GPS: ' + error.message;
                    button.disabled = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        }

        // Ask the Laravel server to reverse-geocode the coordinates.
        async function reverseGeocode(latitude, longitude) {
            const status = document.getElementById('locationStatus');
            const detectedBox = document.getElementById('detectedLocation');

            status.textContent = 'Identifying your barangay...';
            detectedBox.style.display = 'none';
            detectedBarangay = null;

            try {
                const response = await fetch(
                    `{{ route('locations.reverse') }}?lat=${encodeURIComponent(latitude)}&lon=${encodeURIComponent(longitude)}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Reverse geocoding failed.');
                }

                document.getElementById('detectedAddress').textContent =
                    result.display_name || 'Address unavailable';

                detectedBox.style.display = 'block';

                if (result.location) {
                    detectedBarangay = result.location.barangay;

                    status.textContent =
                        'Matching Apalit barangay found: ' + detectedBarangay;
                } else {
                    status.textContent =
                        'Address detected, but no matching Apalit barangay was found. Please select manually.';
                }
            } catch (error) {
                status.textContent =
                    'GPS was captured, but address lookup failed: ' + error.message;
            }
        }

        // Apply the suggested barangay only after user confirmation.
        function useDetectedBarangay() {
            if (!detectedBarangay) {
                return;
            }

            const matchingOption = Array.from(barangayInput.options)
                .find(option =>
                    option.value.toLowerCase() === detectedBarangay.toLowerCase()
                );

            if (matchingOption) {
                barangayInput.value = matchingOption.value;

                barangayStatus.textContent =
                    'GPS-suggested barangay selected: ' + matchingOption.value;

                barangayStatus.style.color = 'green';
            } else {
                barangayStatus.textContent =
                    'Detected barangay is not in the official Apalit list. Please select manually.';

                barangayStatus.style.color = '#dc2626';
            }
        }

        document.querySelector('form').addEventListener('submit', function (event) {

            if (!barangayInput.value) {
                event.preventDefault();

                barangayStatus.textContent =
                    'Please select a barangay from the prepared Apalit list.';

                barangayStatus.style.color = '#dc2626';

                barangayInput.focus();
            }

        });

    </script>
</body>

</html>