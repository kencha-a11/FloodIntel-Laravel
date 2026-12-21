@extends('bdrrmo.layouts.app')

@section('title', 'Barangay SitReps - FloodIntel')

@section('page-title', 'Barangay Situational Reports')

@section('page-description', 'Monitor situational reports submitted by your barangay for municipal validation.')

@section('content')

    <div class="fi-dashboard">

       <div class="fi-panel-header">
        <div>
        <x-bdrrmo.page-heading
            title="Barangay SitRep History"
            description="Review submitted situational reports and monitor their validation status."
        />
    </div>

    <a href="{{ route('bdrrmo.sitreps.create') }}"
        class="fi-button fi-button-primary">
        + Generate Barangay SitRep
    </a>
</div>


        {{-- Summary --}}
        <section class="fi-panel">

            <div class="fi-panel-summary">

                <div>
                    <span class="fi-stat-label">Total SitReps</span>

                    <div class="fi-stat-number">
                        {{ $sitreps->total() }}
                    </div>
                </div>

                <p class="fi-muted">
                    Situational reports submitted by your barangay.
                </p>

            </div>

        </section>


        {{-- SitRep Table --}}
        <section class="fi-panel">

            <div class="fi-panel-header">

                <div>
                    <h2>Submitted SitReps</h2>
                    <p>View report summaries and their current validation status.</p>
                </div>

            </div>

            @if($sitreps->count() > 0)

                <div class="fi-table-wrap">

                    <table class="fi-table">

                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Barangay</th>
                                <th>Prepared By</th>
                                <th>Field Reports</th>
                                <th>Affected Families</th>
                                <th>Worst Water Level</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($sitreps as $sitrep)

                                <tr>

                                    <td>
                                        <strong>{{ $sitrep->reference }}</strong>
                                    </td>

                                    <td>
                                        {{ $sitrep->barangay }}
                                    </td>

                                    <td>
                                        {{ $sitrep->creator?->name ?? 'Unknown' }}
                                    </td>

                                    <td>
                                        {{ $sitrep->fieldReports->count() }}
                                    </td>

                                    <td>
                                        {{ $sitrep->families ?? 0 }}
                                    </td>

                                    <td>
                                        {{ $sitrep->worst_level ?? 'Not specified' }}
                                    </td>

                                    <td>
                                        <x-bdrrmo.status-badge :status="$sitrep->status" />
                                    </td>

                                    <td>
                                        {{ $sitrep->submitted_at?->format('M d, Y h:i A') ?? 'Not submitted' }}
                                    </td>

                                    <td>
                                        <a href="{{ route('bdrrmo.sitreps.show', $sitrep) }}"
                                            class="fi-button fi-button-primary fi-button-small">
                                            View
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                @if(method_exists($sitreps, 'links'))
                    <div class="fi-pagination">
                        {{ $sitreps->links() }}
                    </div>
                @endif

            @else

                <div class="fi-empty-state">

                    <h3>No Situational Reports</h3>

                    <p>
                        Your barangay has not submitted any situational reports yet.
                    </p>

                </div>

            @endif

        </section>

    </div>

@endsection
