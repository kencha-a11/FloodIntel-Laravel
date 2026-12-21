@extends('layouts.app')

@section('content')
<div class="fi-page">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
        <div>
            <h1 style="margin-bottom:6px;">Barangay SitRep Details</h1>
            <p class="fi-muted">Review the submitted summary and its attached field reports.</p>
        </div>

        <a href="{{ route('mdrrmo.sitreps') }}" class="fi-btn fi-btn-secondary">
            ← Back to Submitted SitReps
        </a>
    </div>

    <div class="fi-card" style="margin-bottom:24px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0 0 8px;">{{ $sitrep->reference }}</h2>
                <p style="margin:0;">Barangay {{ $sitrep->barangay }}</p>
                <p class="fi-muted" style="margin:6px 0 0;">
                    Prepared by {{ $sitrep->creator?->name ?? 'Unknown' }}
                </p>
            </div>

            <span class="fi-status">
                {{ ucfirst(str_replace('_', ' ', $sitrep->status)) }}
            </span>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:16px; margin-top:24px;">
            <div>
                <div class="fi-muted">Attached Field Reports</div>
                <strong>{{ $sitrep->fieldReports->count() }}</strong>
            </div>
            <div>
                <div class="fi-muted">Affected Families</div>
                <strong>{{ $sitrep->families ?? 0 }}</strong>
            </div>
            <div>
                <div class="fi-muted">Worst Water Level</div>
                <strong>{{ $sitrep->worst_level !== null ? $sitrep->worst_level . ' cm' : 'Not reported' }}</strong>
            </div>
            <div>
                <div class="fi-muted">Evacuation Needed</div>
                <strong>{{ $sitrep->evacuation_needed ? 'Yes' : 'No' }}</strong>
            </div>
            <div>
                <div class="fi-muted">Evacuation Status</div>
                <strong>{{ $sitrep->evacuation_status ?: 'Not reported' }}</strong>
            </div>
            <div>
                <div class="fi-muted">Vulnerable Residents</div>
                <strong>{{ $sitrep->vulnerable_residents ?: 'Not reported' }}</strong>
            </div>
        </div>

        <div style="margin-top:20px;">
            <div class="fi-muted">Barangay Situation Narrative</div>
            <p style="white-space:pre-wrap;">{{ $sitrep->narrative ?: 'No narrative provided.' }}</p>
        </div>

        @if($sitrep->review_remarks)
            <div style="margin-top:20px; padding:14px; background:#fff7ed; border-radius:8px;">
                <strong>Municipal Review Remarks</strong>
                <p style="white-space:pre-wrap; margin-bottom:0;">{{ $sitrep->review_remarks }}</p>
            </div>
        @endif

        <div class="fi-muted" style="margin-top:20px;">
            Submitted: {{ $sitrep->submitted_at?->format('M d, Y h:i A') ?? 'Not recorded' }}
            @if($sitrep->reviewed_at)
                <br>Reviewed: {{ $sitrep->reviewed_at->format('M d, Y h:i A') }}
                <br>Reviewed by: {{ $sitrep->reviewer?->name ?? 'Unknown' }}
            @endif
        </div>
    </div>

    <h2 style="margin-bottom:16px;">Attached Field Reports</h2>

    @forelse($sitrep->fieldReports as $report)
        <div class="fi-card" style="margin-bottom:20px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                <div>
                    <h3 style="margin:0 0 6px;">
                        Report #{{ $report->id }} — {{ $report->reportType?->name ?? 'Field Report' }}
                    </h3>
                    <p class="fi-muted" style="margin:0;">
                        Reporter: {{ $report->reporter?->name ?? 'Unknown' }}
                    </p>
                </div>
                <span class="fi-status">
                    {{ ucfirst(str_replace('_', ' ', $report->bdrrmo_status ?? $report->status ?? 'Unknown')) }}
                </span>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-top:20px;">
                <div>
                    <div class="fi-muted">Barangay</div>
                    {{ $report->barangay ?? $report->reporter_barangay ?? 'Not provided' }}
                </div>
                <div>
                    <div class="fi-muted">Location / Landmark</div>
                    {{ $report->location_name ?? 'Not provided' }}
                </div>
                <div>
                    <div class="fi-muted">Location Description</div>
                    {{ $report->location_description ?? 'Not provided' }}
                </div>
                <div>
                    <div class="fi-muted">Observed At</div>
                    {{ $report->observed_at?->format('M d, Y h:i A') ?? $report->observed_at ?? 'Not recorded' }}
                </div>
                <div>
                    <div class="fi-muted">Submitted At</div>
                    {{ $report->submitted_at?->format('M d, Y h:i A') ?? $report->submitted_at ?? 'Not recorded' }}
                </div>
                <div>
                    <div class="fi-muted">Water Depth</div>
                    {{ $report->water_depth_m !== null ? $report->water_depth_m . ' m' : 'Not reported' }}
                </div>
                <div>
                    <div class="fi-muted">Alert Level</div>
                    {{ $report->alert_level ?? 'Not reported' }}
                </div>
                <div>
                    <div class="fi-muted">Affected Families</div>
                    {{ $report->affected_families ?? 'Not reported' }}
                </div>
                <div>
                    <div class="fi-muted">Affected Individuals</div>
                    {{ $report->affected_individuals ?? 'Not reported' }}
                </div>
            </div>

            @if($report->latitude !== null && $report->longitude !== null)
                <div style="margin-top:16px;">
                    <div class="fi-muted">GPS Coordinates</div>
                    {{ $report->latitude }}, {{ $report->longitude }}
                    @if($report->gps_accuracy_m !== null)
                        <span class="fi-muted"> (accuracy: {{ $report->gps_accuracy_m }} m)</span>
                    @endif
                    <div style="margin-top:8px;">
                        <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}"
                           target="_blank" rel="noopener noreferrer"
                           class="fi-btn fi-btn-secondary fi-btn-sm">
                            View Location on Map
                        </a>
                    </div>
                </div>
            @endif

            <div style="margin-top:24px;">
                <h4>Submitted Report Fields</h4>

                @forelse($report->values as $fieldValue)
                    <div style="padding:12px 0; border-bottom:1px solid #e5e7eb;">
                        <strong>{{ $fieldValue->reportField?->label ?? 'Report Field' }}</strong>

                        @php
                            $displayValue = $fieldValue->value;

                            if (is_array($displayValue) || is_object($displayValue)) {
                                $displayValue = json_encode($displayValue, JSON_UNESCAPED_UNICODE);
                            } elseif (is_bool($displayValue)) {
                                $displayValue = $displayValue ? 'Yes' : 'No';
                            }
                        @endphp

                        <div style="white-space:pre-wrap; overflow-wrap:anywhere;">
                            {{ $displayValue !== null && $displayValue !== '' ? $displayValue : 'Not provided' }}
                            @if($fieldValue->reportField?->unit && $displayValue !== null && $displayValue !== '')
                                {{ $fieldValue->reportField->unit }}
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="fi-muted">No dynamic field values were recorded for this report.</p>
                @endforelse
            </div>

            <div style="margin-top:24px;">
                <h4>Photographic Evidence</h4>

                @php
                    $reportPhotos = $report->photos->filter(fn ($photo) => filled($photo->photo_url));
                @endphp

                @forelse($reportPhotos as $photo)
                    <a href="{{ $photo->photo_url }}" target="_blank" rel="noopener noreferrer">
                        <img src="{{ $photo->photo_url }}"
                             alt="Field report evidence"
                             loading="lazy"
                             style="width:180px; height:150px; object-fit:cover; border-radius:8px; margin:5px;">
                    </a>
                @empty
                    <p class="fi-muted">No photos uploaded for this report.</p>
                @endforelse
            </div>

            <div style="margin-top:24px;">
                <h4>Additional Remarks</h4>
                <p style="white-space:pre-wrap;">{{ $report->remarks ?: 'No additional remarks.' }}</p>
            </div>

            <div style="margin-top:16px;">
                <a href="{{ route('mdrrmo.show', $report) }}" class="fi-btn fi-btn-secondary fi-btn-sm">
                    Open Field Report Page
                </a>
            </div>
        </div>
    @empty
        <div class="fi-card">
            <p class="fi-muted">No field reports are attached to this Barangay SitRep.</p>
        </div>
    @endforelse

    <div style="margin-top:24px;">
        <a href="{{ route('mdrrmo.sitreps') }}" class="fi-btn fi-btn-secondary">
            ← Back to Submitted SitReps
        </a>
    </div>
</div>
@endsection
