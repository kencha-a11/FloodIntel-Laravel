@extends('layouts.app')

@section('title', $pageTitle . ' - FloodIntel')

@section('page-title', $pageTitle)

@section('page-description', $pageDescription)

@section('content')

    <div class="fi-dashboard">

        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>{{ $pageTitle }}</h2>
                    <p>{{ $pageDescription }}</p>
                </div>

                <span class="fi-muted">
                    {{ $reports->count() }} report(s)
                </span>
            </div>

            <div class="fi-table-wrap">

                <table class="fi-table">

                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Location</th>
                            <th>Incident Barangay</th>
                            <th>Reporter</th>
                            <th>Water Level</th>
                            <th>Affected Families</th>
                            <th>Evacuation</th>
                            <th>Vulnerable Residents</th>
                            <th>Submitted</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reports as $report)

                            <tr>

                                <td>
                                    <strong>#{{ $report['id'] }}</strong>
                                </td>

                                <td>{{ $report['location'] }}</td>

                                <td>
                                    {{ $report['barangay'] ?: 'Not specified' }}
                                </td>

                                <td>
                                    {{ $report['reporter']['name'] }}
                                </td>

                                <td>
                                    {{ $report['waterLevel'] }}
                                </td>

                                <td>
                                    {{ $report['affectedFamilies'] }}
                                </td>

                                <td>
                                    @if($report['evacuationNeeded'])
                                        <span class="fi-badge fi-badge-red">
                                            Required
                                        </span>
                                    @else
                                        <span class="fi-badge fi-badge-gray">
                                            No
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($report['vulnerableResidents'] === 'Present')
                                        <span class="fi-badge fi-badge-yellow">
                                            Present
                                        </span>
                                    @else
                                        {{ $report['vulnerableResidents'] }}
                                    @endif
                                </td>

                                <td>{{ $report['dateLabel'] }}</td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9">
                                    <div class="fi-empty-state">
                                        <h3>No Reports Found</h3>
                                        <p>No reports were found in this category.</p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection
