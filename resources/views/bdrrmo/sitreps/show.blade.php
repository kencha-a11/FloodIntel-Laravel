@extends('bdrrmo.layouts.app')

@section('title', 'SitRep Detail - ' . $sitrep->reference)

@section('page-title', 'SitRep Details')

@section('page-description', 'Review barangay situational report information and attached field reports.')

@section('content')

    <div class="fi-dashboard">

        {{-- Page Heading --}}
        <x-bdrrmo.page-heading title="SitRep Details"
            description="Review the submitted situational report and its supporting field reports.">
            <x-slot:actions>
                <a href="{{ route('bdrrmo.sitreps.index') }}" class="fi-button fi-button-secondary">
                    Back to SitReps
                </a>
            </x-slot:actions>
        </x-bdrrmo.page-heading>


        {{-- SitRep Overview --}}
        <section class="fi-panel">

            <div class="fi-panel-header">

                <div>
                    <span class="fi-muted">Reference Number</span>

                    <h2>{{ $sitrep->reference }}</h2>

                    <p>
                        Barangay: {{ $sitrep->barangay }}
                    </p>
                </div>

                <div class="fi-panel-actions">
                    <x-bdrrmo.status-badge :status="$sitrep->status" />
                </div>

            </div>

            <div class="fi-detail-grid">

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Prepared By</span>

                    <strong>
                        {{ $sitrep->creator?->name ?? 'Unknown' }}
                    </strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Submitted At</span>

                    <strong>
                        {{ $sitrep->submitted_at?->format('M d, Y h:i A') ?? 'Not submitted' }}
                    </strong>
                </div>

            </div>

        </section>


        {{-- Summary Statistics --}}
        <section class="fi-dashboard-section">

            <div class="fi-section-heading">
                <div>
                    <h2>Situation Summary</h2>
                    <p>Key information recorded in this situational report.</p>
                </div>
            </div>

            <div class="fi-statistics">

                <x-bdrrmo.stat-card label="Field Reports" :value="$sitrep->fieldReports->count()"
                    description="Reports attached to this SitRep" />

                <x-bdrrmo.stat-card label="Affected Families" :value="$sitrep->families ?? 0"
                    description="Reported affected families" />

                <x-bdrrmo.stat-card label="Worst Water Level" :value="$sitrep->worst_level ?? 'Not specified'"
                    description="Highest recorded water level" />

            </div>

        </section>


        {{-- Attached Field Reports --}}
        <section class="fi-panel">

            <div class="fi-panel-header">

                <div>
                    <h2>Attached Field Reports</h2>
                    <p>Field reports included in this situational report.</p>
                </div>

            </div>

            @if($sitrep->fieldReports->isNotEmpty())

                <div class="fi-table-wrap">

                    <table class="fi-table">

                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Location</th>
                                <th>Barangay</th>
                                <th>Water Level</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($sitrep->fieldReports as $report)

                                @php
        $waterLevel = $report->values
            ->where('field_key', 'water_level_m')
            ->first();
                                @endphp

                                <tr>

                                    <td>
                                        <strong>#{{ $report->id }}</strong>
                                    </td>

                                    <td>
                                        {{ $report->location_name ?? 'Not specified' }}
                                    </td>

                                    <td>
                                        {{ $report->barangay ?: 'Not specified' }}
                                    </td>

                                    <td>
                                        @if($waterLevel && is_numeric($waterLevel->value))
                                            {{ number_format((float) $waterLevel->value, 2) }} m
                                        @else
                                            Not recorded
                                        @endif
                                    </td>

                                    <td>
                                        <x-bdrrmo.status-badge :status="$report->bdrrmo_status" />
                                    </td>

                                    <td>
                                        <a href="{{ route('bdrrmo.reports.show', $report->id) }}"
                                            class="fi-button fi-button-primary fi-button-small">
                                            View Report
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="fi-empty-state">

                    <h3>No Attached Field Reports</h3>

                    <p>
                        This SitRep does not currently contain any attached field reports.
                    </p>

                </div>

            @endif

        </section>


        {{-- SitRep Details --}}
        <section class="fi-panel">

            <div class="fi-panel-header">

                <div>
                    <h2>Additional Situation Details</h2>
                    <p>Other key indicators recorded in the SitRep.</p>
                </div>

            </div>

            <div class="fi-detail-grid">

                <div class="fi-detail-item">

                    <span class="fi-detail-label">
                        Affected Families
                    </span>

                    <strong>
                        {{ $sitrep->families ?? 0 }}
                    </strong>

                </div>

                <div class="fi-detail-item">

                    <span class="fi-detail-label">
                        Worst Water Level
                    </span>

                    <strong>
                        {{ $sitrep->worst_level ?? 'Not specified' }}
                    </strong>

                </div>

                <div class="fi-detail-item">

                    <span class="fi-detail-label">
                        Evacuation Needed
                    </span>

                    @if($sitrep->evacuation_needed)
                        <x-bdrrmo.status-badge status="rejected" />
                        <span>Yes</span>
                    @else
                        <x-bdrrmo.status-badge status="approved" />
                        <span>No</span>
                    @endif

                </div>

            </div>

        </section>


        {{-- Revision Actions --}}
        @if($sitrep->status === 'needs_revision')

            <section class="fi-panel">

                <div class="fi-panel-header">

                    <div>
                        <h2>Revision Required</h2>

                        <p>
                            This SitRep requires corrections before it can proceed through validation.
                        </p>
                    </div>

                </div>

                <div class="fi-panel-actions">

                    <a href="{{ route('bdrrmo.sitreps.edit', $sitrep) }}" class="fi-button fi-button-primary">
                        Edit SitRep
                    </a>

                    <form action="{{ route('bdrrmo.sitreps.update', $sitrep) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button type="submit" class="fi-button fi-button-danger">
                            Revise and Resubmit
                        </button>
                    </form>

                </div>

            </section>

        @endif

    </div>

@endsection
