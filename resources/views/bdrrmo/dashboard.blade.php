@extends('bdrrmo.layouts.app')

@section('title', 'BDRRMO Dashboard - FloodIntel')
@section('page-title', 'BDRRMO Dashboard')
@section('page-description', 'Barangay report monitoring and situational awareness')

@section('content')

<div class="fi-bdrrmo-dashboard">

    {{-- Barangay Overview --}}
    <section class="fi-bdrrmo-overview">

        <div>
            <h2>Barangay Overview</h2>

            <p>
                Monitor incoming field reports and review flood-related
                observations in your assigned barangay.
            </p>

            <div class="fi-bdrrmo-location">
                <span class="fi-muted">Assigned Barangay:</span>
                <strong>{{ $barangay ?: 'Not Assigned' }}</strong>
            </div>
        </div>

        <div class="fi-bdrrmo-actions">
            <a href="{{ route('bdrrmo.inbox') }}" class="fi-btn">
                Report Inbox
            </a>

            <a href="{{ route('bdrrmo.profile.index') }}" class="fi-btn fi-btn-secondary">
                Profile
            </a>
        </div>

    </section>

    {{-- Report Summary --}}
    <section>

        <div class="fi-page-heading">
            <div class="fi-page-heading-content">
                <h2>Report Summary</h2>
                <p>Field report activity in your assigned barangay.</p>
            </div>
        </div>

        <div class="fi-bdrrmo-stat-grid">

            <div class="fi-stat-card fi-bdrrmo-stat-card">
                <h3>Total Reports</h3>
                <div class="fi-stat-number">
                    {{ $stats['total_inbox'] ?? 0 }}
                </div>
                <p class="fi-stat-description">All incoming field reports</p>
            </div>

            <div class="fi-stat-card fi-bdrrmo-stat-card">
                <h3>Awaiting Review</h3>
                <div class="fi-stat-number">
                    {{ $stats['awaiting_review'] ?? 0 }}
                </div>
                <p class="fi-stat-description">Reports requiring review</p>
            </div>

            <div class="fi-stat-card fi-bdrrmo-stat-card">
                <h3>Accepted</h3>
                <div class="fi-stat-number">
                    {{ $stats['accepted'] ?? 0 }}
                </div>
                <p class="fi-stat-description">Reports accepted by BDRRMO</p>
            </div>

            <div class="fi-stat-card fi-bdrrmo-stat-card">
                <h3>Needs Correction</h3>
                <div class="fi-stat-number">
                    {{ $stats['needs_correction'] ?? 0 }}
                </div>
                <p class="fi-stat-description">Reports requiring revision</p>
            </div>

        </div>

    </section>

    {{-- Recent Field Reports --}}
    <section class="fi-card">

        <div class="fi-card-header">
            <div>
                <h2>Recent Field Reports</h2>
                <p class="fi-muted">
                    Latest reports from your barangay, with reports awaiting review prioritized.
                </p>
            </div>

            <a href="{{ route('bdrrmo.inbox') }}" class="fi-btn fi-btn-secondary">
                View All Reports
            </a>
        </div>

        @if($recentReports->isNotEmpty())

            <div class="fi-table-wrapper">

                <table class="fi-table">

                    <thead>
                        <tr>
                            <th>Report</th>
                            <th>Location</th>
                            <th>Reporter</th>
                            <th>Water Level</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($recentReports as $report)

                            <tr>
                                <td>
                                    <div class="fi-bdrrmo-report-name">
                                        #{{ $report->id }}
                                    </div>

                                    <div class="fi-bdrrmo-report-meta">
                                        {{ $report->reportType?->name ?? 'Field Report' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="fi-bdrrmo-report-name">
                                        {{ $report->location_name ?: 'Unnamed Location' }}
                                    </div>

                                    <div class="fi-bdrrmo-report-meta">
                                        {{ $report->general_area ?: $report->location_description ?: $report->barangay }}
                                    </div>
                                </td>

                                <td>
                                    {{ $report->reporter?->name ?? 'Unknown Reporter' }}
                                </td>

                                <td>
                                    @if($report->water_depth_m !== null)

                                        <div class="fi-bdrrmo-water-level">
                                            {{ number_format((float) $report->water_depth_m, 2) }} m
                                        </div>

                                    @else
                                        <span class="fi-muted">Not specified</span>
                                    @endif

                                    @if($report->alert_level)
                                        <div class="fi-bdrrmo-report-meta">
                                            {{ $report->alert_level }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <x-bdrrmo.status-badge :status="$report->bdrrmo_status" />
                                </td>

                                <td>
                                    @if($report->submitted_at)

                                        <div>
                                            {{ $report->submitted_at->format('M d, Y') }}
                                        </div>

                                        <div class="fi-bdrrmo-report-meta">
                                            {{ $report->submitted_at->format('h:i A') }}
                                        </div>

                                    @else
                                        <span class="fi-muted">Not submitted</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('bdrrmo.reports.show', $report->id) }}"
                                        class="fi-btn fi-btn-secondary fi-btn-sm">
                                        View
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="fi-empty-state">
                <h3>No Field Reports Yet</h3>

                <p>
                    No field reports are currently available
                    for {{ $barangay ?: 'your barangay' }}.
                </p>

                <a href="{{ route('bdrrmo.inbox') }}" class="fi-btn fi-btn-secondary">
                    Open Report Inbox
                </a>
            </div>

        @endif

    </section>

    {{-- SitRep Overview --}}
    <section class="fi-card">

        <div class="fi-card-header">
            <div>
                <h2>Situational Reports</h2>
                <p class="fi-muted">
                    Access the SitRep workspace and monitor submitted situational reports.
                </p>
            </div>

            <a href="{{ route('bdrrmo.sitreps.index') }}" class="fi-btn fi-btn-secondary">
                Open SitRep Workspace
            </a>
        </div>

        <div class="fi-bdrrmo-sitrep-summary">

            <div>
                <div class="fi-stat-number">
                    {{ $stats['sitreps_sent'] ?? 0 }}
                </div>

                <div class="fi-stat-label">
                    Submitted SitReps
                </div>
            </div>

            <div class="fi-bdrrmo-sitrep-description">
                Total situational reports submitted by your barangay.
            </div>

        </div>

    </section>

</div>

@endsection
