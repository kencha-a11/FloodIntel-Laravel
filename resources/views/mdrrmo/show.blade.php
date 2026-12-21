@extends('layouts.app')

@section('title', 'Field Report Details - FloodIntel')

@section('page-title', 'Field Report Details')

@section('page-description', 'Inspect submitted field report information and BDRRMO review history.')

@section('content')

    <div class="fi-dashboard">

        {{-- Navigation --}}
        <div class="fi-dashboard-actions">
            <a href="{{ route('mdrrmo.index') }}" class="fi-button fi-button-secondary">
                Back to MDRRMO Dashboard
            </a>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="fi-panel">
                <span class="fi-badge fi-badge-green">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="fi-panel">
                <span class="fi-badge fi-badge-red">{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="fi-panel">
                <strong>Please check the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Report Information --}}
        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Report Information</h2>
                    <p>Basic information about the submitted field report.</p>
                </div>

                <strong>#{{ $fieldReport->id }}</strong>
            </div>

            <div class="fi-report-details-grid">

                <div>
                    <label class="fi-label">Report Type</label>
                    <strong>{{ $fieldReport->reportType?->name ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Reporter</label>
                    <strong>{{ $fieldReport->reporter?->name ?? 'Unknown' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Field Report Status</label>
                    <span class="fi-badge fi-badge-gray">
                        {{ ucfirst($fieldReport->status ?? 'Unknown') }}
                    </span>
                </div>

                <div>
                    <label class="fi-label">BDRRMO Review Status</label>

                    @if($fieldReport->bdrrmo_status === 'accepted')
                        <span class="fi-badge fi-badge-green">Accepted</span>
                    @elseif($fieldReport->bdrrmo_status === 'needs_correction')
                        <span class="fi-badge fi-badge-yellow">Needs Correction</span>
                    @elseif($fieldReport->bdrrmo_status === 'in_sitrep')
                        <span class="fi-badge fi-badge-blue">Included in SitRep</span>
                    @elseif($fieldReport->bdrrmo_status === 'awaiting_review')
                        <span class="fi-badge fi-badge-yellow">Awaiting Review</span>
                    @else
                        <span class="fi-badge fi-badge-gray">
                            {{ $fieldReport->bdrrmo_status ?? 'Not assigned' }}
                        </span>
                    @endif
                </div>

                <div>
                    <label class="fi-label">Submitted At</label>
                    <strong>
                        {{ $fieldReport->submitted_at?->format('M d, Y h:i A') ?? 'N/A' }}
                    </strong>
                </div>

                <div>
                    <label class="fi-label">Observed At</label>
                    <strong>
                        {{ $fieldReport->observed_at?->format('M d, Y h:i A') ?? 'N/A' }}
                    </strong>
                </div>

                <div>
                    <label class="fi-label">Submission Type</label>
                    <strong>
                        {{ $fieldReport->is_offline_submission ? 'Offline' : 'Online' }}
                    </strong>
                </div>

            </div>
        </div>

        {{-- Location Information --}}
        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Location Information</h2>
                    <p>Reported incident location and GPS coordinates.</p>
                </div>
            </div>

            <div class="fi-report-details-grid">

                <div>
                    <label class="fi-label">Incident Barangay</label>
                    <strong>{{ $fieldReport->barangay ?? 'Not specified' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Location Name</label>
                    <strong>{{ $fieldReport->location_name ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Location Description</label>
                    <strong>{{ $fieldReport->location_description ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">GPS Coordinates</label>

                    <strong>
                        @if($fieldReport->latitude !== null && $fieldReport->longitude !== null)
                            {{ $fieldReport->latitude }}, {{ $fieldReport->longitude }}
                        @else
                            Not available
                        @endif
                    </strong>
                </div>

            </div>

            @if($fieldReport->latitude !== null && $fieldReport->longitude !== null)
                <div style="margin-top: 20px;">
                    <a href="https://www.google.com/maps?q={{ $fieldReport->latitude }},{{ $fieldReport->longitude }}"
                        target="_blank" rel="noopener noreferrer" class="fi-button fi-button-secondary">
                        Open Location in Google Maps
                    </a>
                </div>
            @endif

        </div>

        {{-- Flood Observations --}}
        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Flood Observation Details</h2>
                    <p>Recorded flood conditions and affected population information.</p>
                </div>
            </div>

            <div class="fi-report-details-grid">

                <div>
                    <label class="fi-label">Water Depth</label>
                    <strong>
                        {{ $fieldReport->water_depth_m !== null
        ? $fieldReport->water_depth_m . ' meters'
        : 'N/A' }}
                    </strong>
                </div>

                <div>
                    <label class="fi-label">Alert Level</label>
                    <strong>{{ $fieldReport->alert_level ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Affected Families</label>
                    <strong>{{ $fieldReport->affected_families ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Affected Individuals</label>
                    <strong>{{ $fieldReport->affected_individuals ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Water Condition</label>
                    <strong>{{ $fieldReport->water_condition ?? 'N/A' }}</strong>
                </div>

                <div>
                    <label class="fi-label">Remarks</label>
                    <strong>{{ $fieldReport->remarks ?? 'None' }}</strong>
                </div>

            </div>

        </div>

        {{-- Dynamic Fields --}}
        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Additional Report Fields</h2>
                    <p>Additional information submitted through the report form.</p>
                </div>
            </div>

            @forelse($fieldReport->values as $value)

                <div class="fi-report-field-item">

                    <strong>
                        {{ $value->reportField?->label
                ?? $value->reportField?->name
                ?? 'Additional Field' }}
                    </strong>

                    @if(is_array($value->value))
                        <pre
                            class="fi-report-value">{{ json_encode($value->value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    @else
                        <p>{{ $value->value ?? 'N/A' }}</p>
                    @endif

                </div>

            @empty

                <div class="fi-empty-state">
                    <p>No additional fields submitted.</p>
                </div>

            @endforelse

        </div>

        {{-- Uploaded Photos --}}
        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Uploaded Photos</h2>
                    <p>Photographic evidence attached to this field report.</p>
                </div>
            </div>

            @if($fieldReport->photos->isNotEmpty())

                <div class="fi-report-photo-grid">

                    @foreach($fieldReport->photos as $photo)

                        @if($photo->photo_url)

                            <a href="{{ $photo->photo_url }}" target="_blank" rel="noopener noreferrer" class="fi-report-photo">
                                <img src="{{ $photo->photo_url }}" alt="Field report photo" loading="lazy">
                            </a>

                        @else

                            <div class="fi-report-photo-unavailable">
                                <p class="fi-muted">
                                    Image unavailable:
                                    {{ $photo->original_filename ?? $photo->file_path }}
                                </p>
                            </div>

                        @endif

                    @endforeach

                </div>

            @else

                <div class="fi-empty-state">
                    <p>No photos uploaded.</p>
                </div>

            @endif

        </div>

        {{-- Review History --}}
        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Review History</h2>
                    <p>Previous review records associated with this field report.</p>
                </div>
            </div>

            @forelse($fieldReport->reviews->sortByDesc('reviewed_at') as $review)

                <div class="fi-report-field-item">

                    <strong>
                        {{ ucfirst($review->decision) }}
                    </strong>

                    <p>{{ $review->remarks ?? 'No remarks provided.' }}</p>

                    <span class="fi-muted">
                        {{ $review->reviewed_at?->format('M d, Y h:i A') ?? 'N/A' }}
                    </span>

                </div>

            @empty

                <div class="fi-empty-state">
                    <p>This report has not been reviewed.</p>
                </div>

            @endforelse

        </div>

        {{-- Read-only Notice --}}
        <div class="fi-panel">
            <strong>Read-only inspection</strong>
            <p class="fi-muted">
                Individual field reports are reviewed by the BDRRMO.
                Municipal validation is performed through submitted barangay
                situational reports. This page does not provide individual
                field-report approval or rejection actions.
            </p>
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .fi-report-details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .fi-report-details-grid>div {
            min-width: 0;
        }

        .fi-report-details-grid strong {
            display: block;
            overflow-wrap: anywhere;
        }

        .fi-report-field-item {
            padding: 16px 0;
            border-bottom: 1px solid var(--fi-border);
        }

        .fi-report-field-item:last-child {
            border-bottom: none;
        }

        .fi-report-field-item p {
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        .fi-report-value {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            background: var(--fi-background);
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
        }

        .fi-report-photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }

        .fi-report-photo {
            display: block;
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid var(--fi-border);
        }

        .fi-report-photo img {
            display: block;
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .fi-report-photo-unavailable {
            padding: 15px;
            border: 1px solid var(--fi-border);
            border-radius: 8px;
        }

        @media (max-width: 650px) {
            .fi-report-details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
