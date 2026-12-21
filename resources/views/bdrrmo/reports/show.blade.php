@extends('bdrrmo.layouts.app')

@section('title', 'Report Details')

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('bdrrmo.inbox') }}" class="back-link">
                &larr; Back to Inbox
            </a>

            <h1>Field Report Details</h1>
            <p>Review the submitted field report and its supporting evidence.</p>
        </div>

        @php
            $status = $report->bdrrmo_status ?? 'awaiting_review';

            $statusLabels = [
                'awaiting_review' => 'Awaiting Review',
                'accepted' => 'Accepted',
                'needs_correction' => 'Needs Correction',
            ];

            $statusClasses = [
                'awaiting_review' => 'status-pending',
                'accepted' => 'status-accepted',
                'needs_correction' => 'status-correction',
            ];
        @endphp

        <span class="status-badge {{ $statusClasses[$status] ?? 'status-pending' }}">
            {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
        </span>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Unable to process the review.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="detail-grid">
        <section class="detail-card">
            <h2>Report Information</h2>

            <div class="detail-row">
                <span>Report ID</span>
                <strong>#{{ $report->id }}</strong>
            </div>

            <div class="detail-row">
                <span>Report Type</span>
                <strong>{{ $report->reportType?->name ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Submitted By</span>
                <strong>{{ $report->reporter?->name ?? 'Unknown' }}</strong>
            </div>

            <div class="detail-row">
                <span>Barangay</span>
                <strong>{{ $report->barangay }}</strong>
            </div>

            <div class="detail-row">
                <span>Submitted At</span>
                <strong>{{ $report->submitted_at?->format('M d, Y h:i A') ?? $report->created_at?->format('M d, Y h:i A') ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Observation Date</span>
                <strong>{{ $report->observed_at?->format('M d, Y h:i A') ?? 'N/A' }}</strong>
            </div>
        </section>

        <section class="detail-card">
            <h2>Location Information</h2>

            <div class="detail-row">
                <span>Location Name</span>
                <strong>{{ $report->location_name ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Location Description</span>
                <strong>{{ $report->location_description ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>General Area</span>
                <strong>{{ $report->general_area ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Latitude</span>
                <strong>{{ $report->latitude ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Longitude</span>
                <strong>{{ $report->longitude ?? 'N/A' }}</strong>
            </div>

            @if ($report->latitude && $report->longitude)
                <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" target="_blank"
                    rel="noopener noreferrer" class="map-link">
                    View Coordinates on Google Maps
                </a>
            @endif
        </section>
    </div>

    <section class="detail-card">
        <h2>Report Measurements and Summary</h2>

        <div class="detail-grid">
            <div class="detail-row">
                <span>Water Depth</span>
                <strong>
                    {{ $report->water_depth_m !== null ? $report->water_depth_m . ' m' : 'N/A' }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Alert Level</span>
                <strong>{{ $report->alert_level ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Water Condition</span>
                <strong>{{ $report->water_condition ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Affected Families</span>
                <strong>{{ $report->affected_families ?? 'N/A' }}</strong>
            </div>

            <div class="detail-row">
                <span>Affected Individuals</span>
                <strong>{{ $report->affected_individuals ?? 'N/A' }}</strong>
            </div>
        </div>

        <div class="remarks-block">
            <span>Additional Remarks</span>
            <p>{{ $report->remarks ?: 'No additional remarks.' }}</p>
        </div>
    </section>

    <section class="detail-card">
        <h2>Additional Report Fields</h2>

        @forelse ($report->values as $fieldValue)
            <div class="detail-row">
                <span>
                    {{ $fieldValue->reportField?->label
                ?? $fieldValue->reportField?->name
                ?? 'Field' }}
                </span>

                <strong>
                    @if (is_array($fieldValue->value))
                        {{ json_encode($fieldValue->value, JSON_UNESCAPED_UNICODE) }}
                    @else
                        {{ $fieldValue->value ?? 'N/A' }}
                    @endif
                </strong>
            </div>
        @empty
            <p class="empty-message">No additional field values were submitted.</p>
        @endforelse
    </section>

    <section class="detail-card">
        <h2>Photographic Evidence</h2>

        @if ($report->photos->isNotEmpty())
            <div class="photo-grid">
                @foreach ($report->photos as $photo)
                    <div class="photo-item">
                        @if ($photo->photo_url)
                            <a href="{{ $photo->photo_url }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ $photo->photo_url }}" alt="{{ $photo->original_filename ?? 'Field report evidence' }}">
                            </a>
                        @else
                            <div class="photo-unavailable">
                                Image is currently unavailable.
                            </div>
                        @endif

                        <div class="photo-caption">
                            <strong>
                                {{ $photo->original_filename ?? 'Field report evidence' }}
                            </strong>

                            @if ($photo->captured_at)
                                <span>
                                    Captured: {{ $photo->captured_at->format('M d, Y h:i A') }}
                                </span>
                            @endif

                            @if ($photo->latitude && $photo->longitude)
                                <a href="https://www.google.com/maps?q={{ $photo->latitude }},{{ $photo->longitude }}" target="_blank"
                                    rel="noopener noreferrer">
                                    View Photo GPS
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="empty-message">No photographs were attached to this report.</p>
        @endif
    </section>

    <section class="detail-card">
        <h2>BDRRMO Review History</h2>

        @forelse ($report->bdrrmoReviews->sortByDesc('reviewed_at') as $review)
            <div class="review-history-item">
                <div class="detail-row">
                    <span>Decision</span>
                    <strong>{{ ucfirst(str_replace('_', ' ', $review->decision)) }}</strong>
                </div>

                <div class="detail-row">
                    <span>Reviewed By</span>
                    <strong>{{ $review->reviewer?->name ?? 'Unknown' }}</strong>
                </div>

                <div class="detail-row">
                    <span>Reviewed At</span>
                    <strong>{{ $review->reviewed_at?->format('M d, Y h:i A') ?? 'N/A' }}</strong>
                </div>

                <div class="remarks-block">
                    <span>Review Remarks</span>
                    <p>{{ $review->remarks ?: 'No remarks provided.' }}</p>
                </div>
            </div>
        @empty
            <p class="empty-message">This report has no BDRRMO review history.</p>
        @endforelse
    </section>

    @if ($status === 'awaiting_review')
        <section class="detail-card review-card">
            <h2>Review This Report</h2>
            <p>Choose whether to accept this report or return it for correction.</p>

            <form method="POST" action="{{ route('bdrrmo.reports.review', $report) }}">
                @csrf

                <div class="form-group">
                    <label for="decision">Review Decision</label>

                    <select name="decision" id="decision" required>
                        <option value="">Select a decision</option>
                        <option value="accepted" {{ old('decision') === 'accepted' ? 'selected' : '' }}>
                            Accept Report
                        </option>
                        <option value="needs_correction" {{ old('decision') === 'needs_correction' ? 'selected' : '' }}>
                            Needs Correction
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="remarks">
                        Remarks
                        <span class="muted">(Required when requesting correction)</span>
                    </label>

                    <textarea name="remarks" id="remarks" rows="4" maxlength="5000"
                        placeholder="Explain the reason for requesting correction, if applicable.">{{ old('remarks') }}</textarea>
                </div>

                <button type="submit" class="submit-review-button">
                    Submit Review
                </button>
            </form>
        </section>
    @else
        <div class="alert alert-info">
            This report has already been reviewed. The review form is no longer available.
        </div>
    @endif

@endsection

@push('styles')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-header h1 {
            margin: 8px 0;
        }

        .page-header p,
        .review-card>p {
            color: #64748b;
            margin: 0;
        }

        .back-link,
        .map-link {
            color: #2563eb;
            text-decoration: none;
        }

        .detail-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .detail-card h2 {
            font-size: 18px;
            margin: 0 0 18px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            min-width: 0;
        }

        .detail-row span,
        .remarks-block span {
            color: #64748b;
            font-size: 13px;
        }

        .detail-row strong {
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .remarks-block {
            margin-top: 16px;
        }

        .remarks-block p {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            color: #334155;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-accepted {
            background: #dcfce7;
            color: #166534;
        }

        .status-correction {
            background: #fee2e2;
            color: #991b1b;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 18px;
        }

        .photo-item {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .photo-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .photo-unavailable {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #64748b;
            padding: 12px;
            text-align: center;
        }

        .photo-caption {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .photo-caption span {
            color: #64748b;
        }

        .photo-caption a {
            color: #2563eb;
        }

        .review-history-item {
            padding: 14px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .review-history-item:last-child {
            border-bottom: 0;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 18px 0;
        }

        .form-group label {
            font-weight: 600;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
        }

        .submit-review-button {
            background: #1d4ed8;
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 12px 18px;
            cursor: pointer;
            font-weight: 600;
        }

        .submit-review-button:hover {
            background: #1e40af;
        }

        .muted,
        .empty-message {
            color: #64748b;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-info {
            background: #e0f2fe;
            color: #075985;
            padding: 14px 16px;
            border-radius: 8px;
        }

        @media (max-width: 700px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush
