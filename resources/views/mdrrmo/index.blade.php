@extends('layouts.app')

@section('title', 'MDRRMO Dashboard - FloodIntel')

@section('page-title', 'MDRRMO Dashboard')

@section('page-description', 'Municipal Flood Situation Monitoring')

@section('content')

    <div class="fi-dashboard fi-simple-dashboard">

        {{-- Page heading and primary actions --}}
        <div class="fi-simple-heading">
            <div>
                <h2>Municipal Overview</h2>
                <p>Monitor field reports, flood conditions, and response needs.</p>
            </div>

            <div class="fi-simple-actions">
                <a href="{{ route('sitrep.generate') }}" class="fi-button fi-button-primary">
                    Generate SitRep
                </a>

                <a href="{{ route('weather-history.index') }}" class="fi-button fi-button-secondary">
                    Weather History
                </a>
            </div>
        </div>

        {{-- Main statistics --}}
        <section class="fi-simple-stats">

            <div class="fi-simple-stat">
                <span>Total Reports</span>
                <strong>{{ $statistics['total'] }}</strong>
            </div>

            <div class="fi-simple-stat">
                <span>Submitted Today</span>
                <strong>{{ $statistics['today'] }}</strong>
            </div>

            <div class="fi-simple-stat fi-simple-stat-warning">
                <span>Awaiting Review</span>
                <strong>{{ $statistics['awaitingReview'] }}</strong>
            </div>

            <div class="fi-simple-stat fi-simple-stat-danger">
                <span>Evacuation Required</span>
                <strong>{{ $statistics['evacuation'] }}</strong>
            </div>

        </section>

        {{-- Review status --}}
        <section class="fi-simple-section">

            <div class="fi-simple-section-heading">
                <div>
                    <h3>Report Review Status</h3>
                    <p>Overview of BDRRMO validation.</p>
                </div>
            </div>

            <div class="fi-review-summary">

                <div>
                    <span class="fi-simple-status fi-status-pending"></span>
                    Awaiting Review
                    <strong>{{ $statistics['awaitingReview'] }}</strong>
                </div>

                <div>
                    <span class="fi-simple-status fi-status-accepted"></span>
                    Accepted
                    <strong>{{ $statistics['accepted'] }}</strong>
                </div>

                <div>
                    <span class="fi-simple-status fi-status-correction"></span>
                    Needs Correction
                    <strong>{{ $statistics['needsCorrection'] }}</strong>
                </div>

            </div>

        </section>

        {{-- Priority reports --}}
        <section class="fi-simple-section">

            <div class="fi-simple-section-heading">
                <div>
                    <h3>Priority Reports</h3>
                    <p>Reports requiring attention due to evacuation or vulnerable residents.</p>
                </div>

                <span class="fi-simple-count">
                    {{ $priorityReports->count() }} reports
                </span>
            </div>

            @if($priorityReports->isNotEmpty())

                <div class="fi-table-wrap">
                    <table class="fi-table fi-simple-table">
                        <thead>
                            <tr>
                                <th>Report</th>
                                <th>Location</th>
                                <th>Barangay</th>
                                <th>Water Level</th>
                                <th>Evacuation</th>
                                <th>Vulnerable Residents</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($priorityReports as $report)
                                <tr>
                                    <td>#{{ $report['id'] }}</td>

                                    <td>{{ $report['location'] }}</td>

                                    <td>{{ $report['barangay'] ?: 'Not specified' }}</td>

                                    <td>{{ $report['waterLevel'] }}</td>

                                    <td>
                                        @if($report['evacuationNeeded'])
                                            <span class="fi-simple-badge fi-simple-badge-danger">
                                                Required
                                            </span>
                                        @else
                                            <span class="fi-simple-badge fi-simple-badge-neutral">
                                                Not indicated
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($report['vulnerableResidents'] === 'Present')
                                            <span class="fi-simple-badge fi-simple-badge-warning">
                                                Present
                                            </span>
                                        @else
                                            <span class="fi-simple-badge fi-simple-badge-neutral">
                                                {{ $report['vulnerableResidents'] }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>{{ $report['dateLabel'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="fi-simple-empty">
                    <strong>No priority reports</strong>
                    <p>There are currently no reports indicating evacuation needs or vulnerable residents.</p>
                </div>

            @endif

        </section>

        {{-- Water level and map summary --}}
        <div class="fi-simple-grid">

            <section class="fi-simple-section">

                <div class="fi-simple-section-heading">
                    <div>
                        <h3>Highest Water Levels</h3>
                        <p>Top five recorded flood depths.</p>
                    </div>
                </div>

                @if($deepestReports->isNotEmpty())

                    <div class="fi-simple-list">
                        @foreach($deepestReports as $report)
                            <div class="fi-simple-list-item">

                                <div>
                                    <strong>{{ $report['location'] }}</strong>
                                    <span>{{ $report['barangay'] ?: 'Barangay not specified' }}</span>
                                </div>

                                <strong class="fi-simple-water-level">
                                    {{ $report['waterLevel'] }}
                                </strong>

                            </div>
                        @endforeach
                    </div>

                @else

                    <div class="fi-simple-empty">
                        <p>No water-level measurements available.</p>
                    </div>

                @endif

            </section>

            <section class="fi-simple-section">

                <div class="fi-simple-section-heading">
                    <div>
                        <h3>Mapped Reports</h3>
                        <p>Reports available for geographic monitoring.</p>
                    </div>
                </div>

                <div class="fi-simple-map-summary">
                    <strong>{{ $mapReports->count() }}</strong>
                    <span>Reports with coordinates and water-depth measurements.</span>
                </div>

            </section>

        </div>

        {{-- All field reports --}}
        <section class="fi-simple-section">

            <div class="fi-simple-section-heading">
                <div>
                    <h3>All Field Reports</h3>
                    <p>Municipal field reporting activity across all barangays.</p>
                </div>

                <span class="fi-simple-count">
                    {{ $reports->count() }} reports
                </span>
            </div>

            @if($reports->isNotEmpty())

                <div class="fi-table-wrap">
                    <table class="fi-table fi-simple-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Report Type</th>
                                <th>Location</th>
                                <th>Barangay</th>
                                <th>Reporter</th>
                                <th>Water Level</th>
                                <th>Evacuation</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($reports as $report)

                                @php
                                    $status = $report['bdrrmoStatus'] ?? 'awaiting_review';
                                @endphp

                                <tr>
                                    <td>#{{ $report['id'] }}</td>

                                    <td>{{ $report['reportType'] }}</td>

                                    <td>{{ $report['location'] }}</td>

                                    <td>{{ $report['barangay'] ?: 'Not specified' }}</td>

                                    <td>{{ $report['reporter']['name'] }}</td>

                                    <td>{{ $report['waterLevel'] }}</td>

                                    <td>
                                        @if($report['evacuationNeeded'])
                                            <span class="fi-simple-badge fi-simple-badge-danger">
                                                Required
                                            </span>
                                        @else
                                            <span class="fi-simple-badge fi-simple-badge-neutral">
                                                No
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($status === 'accepted')
                                            <span class="fi-simple-badge fi-simple-badge-success">
                                                Accepted
                                            </span>

                                        @elseif($status === 'needs_correction')
                                            <span class="fi-simple-badge fi-simple-badge-warning">
                                                Needs Correction
                                            </span>

                                        @elseif($status === 'in_sitrep')
                                            <span class="fi-simple-badge fi-simple-badge-info">
                                                In SitRep
                                            </span>

                                        @else
                                            <span class="fi-simple-badge fi-simple-badge-neutral">
                                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>{{ $report['dateLabel'] }}</td>

                                    <td>
                                        <a href="{{ route('mdrrmo.show', $report['id']) }}" class="fi-simple-view">
                                            View
                                        </a>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="fi-simple-empty">
                    <strong>No field reports available</strong>
                    <p>Submitted field reports will appear here.</p>
                </div>

            @endif

        </section>

    </div>

@endsection
