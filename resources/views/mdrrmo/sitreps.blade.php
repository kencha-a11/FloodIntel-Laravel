@extends('layouts.app')

@section('title', 'Barangay SitReps - FloodIntel')

@section('page-title', 'Barangay Situational Reports')

@section('page-description', 'Situational reports submitted by BDRRMO officers for municipal validation.')

@section('content')

    <div class="fi-dashboard">

        <div class="fi-panel">

            <div class="fi-panel-header">
                <div>
                    <h2>Submitted Barangay SitReps</h2>
                    <p>Review the situational reports submitted by each barangay.</p>
                </div>

                <span class="fi-muted">
                    {{ $sitreps->total() }} total SitRep(s)
                </span>
            </div>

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
                            <th>Evacuation</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sitreps as $sitrep)

                                                                                                        @php
                                $status = $sitrep->status;
                                                                                                        @endphp

                                                                                                        <tr>

                                                                                                            <td>
                                                                                                                <strong>{{ $sitrep->reference }}</strong>
                                                                                                            </td>

                                                                                                            <td>{{ $sitrep->barangay }}</td>

                                                                                                            <td>
                                                                                                                {{ $sitrep->creator?->name ?? 'Unknown' }}
                                                                                                            </td>

                                                                                                            <td>{{ $sitrep->fieldReports->count() }}</td>

                                                                                                            <td>{{ $sitrep->families }}</td>

                                                                                                            <td>
                                                                                                                {{ $sitrep->worst_level ?? 'Not specified' }}
                                                                                                            </td>

                                                                                                            <td>
                                                                                                                @if($sitrep->evacuation_needed)
                                                                                                                    <span class="fi-badge fi-badge-red">Required</span>
                                                                                                                @else
                                                                                                                    <span class="fi-badge fi-badge-gray">No</span>
                                                                                                                @endif
                                                                                                            </td>

                                                                                                            <td>
                                                                                                                @if($status === 'approved')
                                                                                                                    <span class="fi-badge fi-badge-green">
                                                                                                                        Approved
                                                                                                                    </span>

                                                                                                                @elseif($status === 'needs_revision')
                                                                                                                    <span class="fi-badge fi-badge-yellow">
                                                                                                                        Needs Revision
                                                                                                                    </span>

                                                                                                                @elseif($status === 'rejected')
                                                                                                                    <span class="fi-badge fi-badge-red">
                                                                                                                        Rejected
                                                                                                                    </span>

                                                                                                                @elseif($status === 'submitted')
                                                                                                                    <span class="fi-badge fi-badge-blue">
                                                                                                                        Submitted
                                                                                                                    </span>
                                                                                                                @elseif($status === 'resubmitted')
                                                                                                                    <span class="fi-badge fi-badge-blue">
                                                                                                                        Resubmitted
                                                                                                                    </span>

                                                                                                                    @else
                                                                                                                    <span class="fi-badge fi-badge-gray">
                                                                                                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                                                                                    </span>
                                                                                                                @endif
                                                                                                            </td>

                                                                                                            <td>
                                                                                                                {{ $sitrep->submitted_at?->format('M d, Y h:i A') ?? 'Not submitted' }}
                                                                                                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 8px; min-width: 190px;">
                                    <a href="{{ route('mdrrmo.sitreps.show', $sitrep) }}"
                                        class="fi-btn fi-btn-secondary fi-btn-sm">
                                        View Details
                                    </a>

                                @if(in_array($status, ['submitted', 'resubmitted']))

                                    <div style="display: flex; flex-direction: column; gap: 8px; min-width: 190px;">

                                        {{-- Approve --}}
                                        <form method="POST" action="{{ route('mdrrmo.sitreps.review', $sitrep) }}">
                                            @csrf

                                            <input type="hidden" name="decision" value="approved">

                                            <button type="submit" class="fi-btn fi-btn-primary fi-btn-sm"
                                                onclick="return confirm('Approve this barangay SitRep?')">
                                                Approve
                                            </button>
                                        </form>

                                        {{-- Return for Revision --}}
                                        <form method="POST" action="{{ route('mdrrmo.sitreps.review', $sitrep) }}">
                                            @csrf

                                            <input type="hidden" name="decision" value="needs_revision">

                                            <textarea name="remarks" rows="2" placeholder="Explain required corrections..." required
                                                style="width: 100%; margin-bottom: 6px;"></textarea>

                                            <button type="submit" class="fi-btn fi-btn-secondary fi-btn-sm"
                                                onclick="return confirm('Return this SitRep for revision?')">
                                                Return for Revision
                                            </button>
                                        </form>

                                    </div>

                                @else

                                    <span class="fi-muted">
                                        {{ $sitrep->reviewed_at?->format('M d, Y h:i A') ?? 'Reviewed' }}
                                    </span>

                                    @if($sitrep->review_remarks)
                                        <p>{{ $sitrep->review_remarks }}</p>
                                    @endif

                                @endif
                            </td>

                                                                                                        </tr>

                        @empty

                            <tr>
                                <td colspan="10">
                                    <div class="fi-empty-state">
                                        <h3>No Barangay SitReps</h3>
                                        <p>No barangay situational reports have been submitted.</p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top: 20px;">
                {{ $sitreps->links() }}
            </div>

        </div>

    </div>

@endsection

