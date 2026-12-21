<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Report Details - FloodIntel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            padding: 24px;
            color: #1f2937;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .section {
            border-top: 1px solid #ddd;
            padding: 18px 0;
        }

        .item {
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 5px;
        }

        .photo {
            width: 180px;
            height: 150px;
            object-fit: cover;
            border-radius: 7px;
            margin: 5px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #1769aa;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .muted {
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('field-reports.index') }}">← Back to Reports</a>

        <h1>Field Report Details</h1>

        <h2>{{ $fieldReport->reportType->name }}</h2>

        <p>
            Status:
            <span class="status">
                {{ ucfirst($fieldReport->status) }}
            </span>
        </p>

        <div class="section">
            <h3>General Information</h3>

            <div class="item">
                <span class="label">Report ID</span>
                {{ $fieldReport->id }}
            </div>

            <div class="item">
                <span class="label">General Area</span>
                {{ $fieldReport->general_area ?? 'Not provided' }}
            </div>

            <div class="item">
                <span class="label">Barangay</span>
                {{ $fieldReport->barangay ?? 'Not identified / Not provided' }}
            </div>

            <div class="item">
                <span class="label">Location Name / Landmark</span>
                {{ $fieldReport->location_name ?? 'Not provided' }}
            </div>

            <div class="item">
                <span class="label">Location Description</span>
                {{ $fieldReport->location_description ?? 'Not provided' }}
            </div>

            <div class="item">
                <span class="label">Observation Date and Time</span>
                {{ $fieldReport->observed_at ?? 'Not provided' }}
            </div>

            <div class="item">
                <span class="label">Submitted At</span>
                {{ $fieldReport->submitted_at ?? 'Not provided' }}
            </div>
        </div>

        <div class="section">
            <h3>GPS Coordinates</h3>

            @if ($fieldReport->latitude !== null && $fieldReport->longitude !== null)

                <div class="item">
                    <span class="label">Latitude</span>
                    {{ $fieldReport->latitude }}
                </div>

                <div class="item">
                    <span class="label">Longitude</span>
                    {{ $fieldReport->longitude }}
                </div>

                @if ($fieldReport->gps_accuracy_m !== null)
                    <div class="item">
                        <span class="label">GPS Accuracy</span>
                        {{ $fieldReport->gps_accuracy_m }} meters
                    </div>
                @endif

                <a class="btn" target="_blank" rel="noopener"
                    href="https://www.google.com/maps?q={{ $fieldReport->latitude }},{{ $fieldReport->longitude }}">
                    View Location on Map
                </a>

            @else
                <p class="muted">GPS coordinates were not provided for this report.</p>
            @endif
        </div>

        <div class="section">
            <h3>Report Details</h3>

            @forelse ($fieldReport->values as $value)

                <div class="item">
                    <span class="label">
                        {{ $value->reportField->label ?? 'Report Field' }}
                    </span>

                    @php
                        $displayValue = $value->value;

                        if (is_array($displayValue) || is_object($displayValue)) {
                            $displayValue = json_encode($displayValue);
                        }
                    @endphp

                    {{ $displayValue ?? 'Not provided' }}
                </div>

            @empty
                <p>No dynamic field values found.</p>
            @endforelse
        </div>

        <div class="section">
            <h3>Photographic Evidence</h3>

            @forelse ($fieldReport->photos as $photo)

                <a href="{{ $photo->photo_url }}" target="_blank" rel="noopener noreferrer">

                    <img class="photo" src="{{ $photo->photo_url }}" alt="Field report evidence" loading="lazy">
                </a>

            @empty
                <p>No photos uploaded.</p>
            @endforelse
        </div>

        @if (
            auth()->user()->role === 'field_reporter' &&
            $fieldReport->reporter_id === auth()->id() &&
            ! in_array(
                $fieldReport->bdrrmo_status,
                ['accepted', 'approved', 'in_sitrep'],
                true
            )
        )
            <a href="{{ route('field-reports.edit', $fieldReport->id) }}"
               class="btn btn-warning">
                Edit Report
            </a>

            <form action="{{ route('field-reports.destroy', $fieldReport->id) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this field report?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Delete Report
                </button>
            </form>
        @endif

        <div class="section">
            <h3>Additional Remarks</h3>
            {{ $fieldReport->remarks ?? 'No additional remarks.' }}
        </div>

    </div>
</body>
</html>

        <div class="section">
            <h3>Additional Remarks</h3>

            {{ $fieldReport->remarks ?? 'No additional remarks.' }}
        </div>

    </div>
</body>

</html>
