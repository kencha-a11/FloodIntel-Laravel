<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Field Report - FloodIntel</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #263445;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1,
        h2,
        h3 {
            margin-top: 0;
        }

        .subtitle {
            color: #64748b;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .panel {
            background: white;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail label {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .detail strong {
            display: block;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 13px;
            font-weight: bold;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }

        .photo-grid img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .review-form textarea {
            width: 100%;
            min-height: 110px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-family: inherit;
            resize: vertical;
        }

        .review-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .approve {
            background: #15803d;
        }

        .approve:hover {
            background: #166534;
        }

        .reject {
            background: #dc2626;
        }

        .reject:hover {
            background: #b91c1c;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .history-item {
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .muted {
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>Review Field Report #{{ $fieldReport->id }}</h1>
                <p class="subtitle">Inspect submitted information before making a decision.</p>
            </div>

            <a href="{{ route('command-center.index') }}" class="button">
                Back to Command Center
            </a>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Basic Information -->
        <div class="panel">
            <h2>Report Information</h2>

            <div class="details">
                <div class="detail">
                    <label>Report ID</label>
                    <strong>#{{ $fieldReport->id }}</strong>
                </div>

                <div class="detail">
                    <label>Report Type</label>
                    <strong>{{ $fieldReport->reportType->name ?? 'N/A' }}</strong>
                </div>

                <div class="detail">
                    <label>Reporter</label>
                    <strong>{{ $fieldReport->reporter->name ?? 'Unknown' }}</strong>
                </div>

                <div class="detail">
                    <label>Status</label>
                    <strong>
                        <span class="status">
                            {{ ucfirst($fieldReport->status) }}
                        </span>
                    </strong>
                </div>

                <div class="detail">
                    <label>Submitted At</label>
                    <strong>
                        {{ $fieldReport->submitted_at?->format('M d, Y h:i A') ?? 'N/A' }}
                    </strong>
                </div>

                <div class="detail">
                    <label>Observed At</label>
                    <strong>
                        {{ $fieldReport->observed_at?->format('M d, Y h:i A') ?? 'N/A' }}
                    </strong>
                </div>

                <div class="detail">
                    <label>Submission Type</label>
                    <strong>
                        {{ $fieldReport->is_offline_submission ? 'Offline' : 'Online' }}
                    </strong>
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="panel">
            <h2>Location Information</h2>

            <div class="details">
                <div class="detail">
                    <label>Barangay</label>
                    <strong>{{ $fieldReport->barangay }}</strong>
                </div>

                <div class="detail">
                    <label>Location Name</label>
                    <strong>{{ $fieldReport->location_name ?? 'N/A' }}</strong>
                </div>

                <div class="detail">
                    <label>Location Description</label>
                    <strong>{{ $fieldReport->location_description ?? 'N/A' }}</strong>
                </div>

                <div class="detail">
                    <label>GPS Coordinates</label>
                    <strong>
                        @if($fieldReport->latitude && $fieldReport->longitude)
                            {{ $fieldReport->latitude }},
                            {{ $fieldReport->longitude }}
                        @else
                            Not available
                        @endif
                    </strong>
                </div>
            </div>

            @if($fieldReport->latitude !== null && $fieldReport->longitude !== null)
                <p style="margin-top:20px;">
                    <a href="https://www.google.com/maps?q={{ $fieldReport->latitude }},{{ $fieldReport->longitude }}"
                        target="_blank" rel="noopener noreferrer">
                        Open location in Google Maps
                    </a>
                </p>
            @endif
        </div>

        <!-- Flood Observations -->
        <div class="panel">
            <h2>Flood Observation Details</h2>

            <div class="details">
                <div class="detail">
                    <label>Water Depth</label>
                    <strong>
                        {{ $fieldReport->water_depth_m !== null
    ? $fieldReport->water_depth_m . ' meters'
    : 'N/A' }}
                    </strong>
                </div>

                <div class="detail">
                    <label>Alert Level</label>
                    <strong>{{ $fieldReport->alert_level ?? 'N/A' }}</strong>
                </div>

                <div class="detail">
                    <label>Affected Families</label>
                    <strong>{{ $fieldReport->affected_families }}</strong>
                </div>

                <div class="detail">
                    <label>Affected Individuals</label>
                    <strong>{{ $fieldReport->affected_individuals }}</strong>
                </div>

                <div class="detail">
                    <label>Water Condition</label>
                    <strong>{{ $fieldReport->water_condition ?? 'N/A' }}</strong>
                </div>

                <div class="detail">
                    <label>Remarks</label>
                    <strong>{{ $fieldReport->remarks ?? 'None' }}</strong>
                </div>
            </div>
        </div>

        <!-- Dynamic Fields -->
        <div class="panel">
            <h2>Additional Report Fields</h2>

            @forelse($fieldReport->values as $value)
                <div class="history-item">
                    <strong>
                        {{ $value->reportField->label
                    ?? $value->reportField->name
                    ?? 'Additional Field' }}
                    </strong>

                    <p>
                        @if(is_array($value->value))
                            {{ json_encode($value->value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                        @else
                            {{ $value->value ?? 'N/A' }}
                        @endif
                    </p>
                </div>
            @empty
                <p class="muted">No additional fields submitted.</p>
            @endforelse
        </div>


        <!-- Photos -->
<div class="panel">
    <h2>Uploaded Photos</h2>

    @if($fieldReport->photos->isNotEmpty())

        <div class="photo-grid">

            @foreach($fieldReport->photos as $photo)

                @if($photo->photo_url)

                    <div class="photo-item">

                        <a href="{{ $photo->photo_url }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            <img
                                src="{{ $photo->photo_url }}"
                                alt="Field report photo"
                                loading="lazy"
                            >

                        </a>

                    </div>

                @else

                    <div class="photo-item">
                        <p class="muted">
                            Image unavailable:
                            {{ $photo->original_filename ?? $photo->file_path }}
                        </p>
                    </div>

                @endif

            @endforeach

        </div>

    @else

        <p class="muted">No photos uploaded.</p>

    @endif
</div>

            @forelse($fieldReport->reviews->sortByDesc('reviewed_at') as $review)
                <div class="history-item">
                    <strong>{{ ucfirst($review->decision) }}</strong>

                    <p>{{ $review->remarks ?? 'No remarks provided.' }}</p>

                    <span class="muted">
                        {{ $review->reviewed_at?->format('M d, Y h:i A') ?? 'N/A' }}
                    </span>
                </div>
            @empty
                <p class="muted">This report has not been reviewed.</p>
            @endforelse
        </div>

        <!-- Approval Actions -->
        @if($fieldReport->status === 'pending')

            <div class="panel">
                <h2>Review Decision</h2>

                <form action="{{ route('command-center.review', $fieldReport) }}" method="POST" class="review-form">

                    @csrf

                    <label for="remarks">
                        Review Remarks
                    </label>

                    <textarea name="remarks" id="remarks"
                        placeholder="Enter your review remarks. A reason is required when rejecting a report.">{{ old('remarks') }}</textarea>

                    <div class="review-actions">

                        <button type="submit" name="decision" value="verified" class="button approve"
                            onclick="return confirm('Are you sure you want to approve this report?')">
                            Approve Report
                        </button>

                        <button type="submit" name="decision" value="rejected" class="button reject"
                            onclick="return confirm('Are you sure you want to reject this report?')">
                            Reject Report
                        </button>

                    </div>
                </form>
            </div>

        @else

            <div class="panel">
                <h2>Review Completed</h2>
                <p>
                    This report has already been marked as
                    <strong>{{ ucfirst($fieldReport->status) }}</strong>.
                </p>
            </div>

        @endif

    </div>
</body>

</html>
