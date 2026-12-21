@extends('layouts.app')

@section('title', 'Generated Municipal SitReps')

@section('page-title', 'Generated Municipal SitReps')

@section('page-description', 'View and manage previously generated municipal situational reports.')

@section('content')

    <div class="sitrep-list-page">

        <div class="sitrep-list-toolbar">
            <div>
                <h2>Municipal Situational Reports</h2>
                <p>Reports generated from approved barangay submissions.</p>
            </div>

            <a href="{{ route('sitrep.generate') }}" class="fi-button">
                Generate New SitRep
            </a>
        </div>

        @if (session('success'))
            <div class="fi-alert" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="fi-card sitrep-list-card">

            @if ($sitreps->isEmpty())

                <div class="sitrep-empty-state">
                    <h3>No municipal SitReps found</h3>
                    <p>
                        No municipal situational reports have been generated yet.
                        Generate a report using approved barangay submissions.
                    </p>

                    <a href="{{ route('sitrep.generate') }}" class="fi-button">
                        Generate Municipal SitRep
                    </a>
                </div>

            @else

                <div class="sitrep-table-wrapper">
                    <table class="sitrep-table">
                        <thead>
                            <tr>
                                <th>Report Number</th>
                                <th>Subject</th>
                                <th>Reporting Date</th>
                                <th>Created By</th>
                                <th>Date Generated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($sitreps as $sitrep)
                                <tr>
                                    <td>
                                        <strong>{{ $sitrep->report_no }}</strong>
                                    </td>

                                    <td>{{ $sitrep->subject }}</td>

                                    <td>
                                        {{ $sitrep->as_of?->format('M d, Y h:i A') ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $sitrep->creator?->name ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $sitrep->created_at?->format('M d, Y h:i A') ?? '—' }}
                                    </td>

                                    <td>
                                        <div class="sitrep-actions">
                                            <a href="{{ route('sitreps.show', $sitrep) }}" class="sitrep-action-link primary">
                                                View
                                            </a>

                                            <a href="{{ route('sitreps.pdf.download', $sitrep) }}" class="sitrep-action-link">
                                                PDF
                                            </a>

                                            <a href="{{ route('sitreps.doc', $sitrep) }}" class="sitrep-action-link">
                                                DOC
                                            </a>

                                            <a href="{{ route('sitreps.edit', $sitrep) }}" class="sitrep-action-link">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="sitrep-pagination">
                    {{ $sitreps->links() }}
                </div>

            @endif

        </div>

    </div>

@endsection

@push('styles')
    <style>
        .sitrep-list-page {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sitrep-list-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .sitrep-list-toolbar h2 {
            margin: 0 0 5px;
            font-size: 20px;
            color: var(--fi-text);
        }

        .sitrep-list-toolbar p {
            margin: 0;
            color: var(--fi-muted);
            font-size: 14px;
        }

        .sitrep-list-card {
            overflow: hidden;
        }

        .sitrep-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .sitrep-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .sitrep-table th,
        .sitrep-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--fi-border);
            font-size: 13px;
            color: var(--fi-text);
            vertical-align: middle;
        }

        .sitrep-table th {
            background: var(--fi-background);
            color: var(--fi-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        .sitrep-table tbody tr:hover {
            background: var(--fi-background);
        }

        .sitrep-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .sitrep-action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border: 1px solid var(--fi-border);
            border-radius: 6px;
            color: var(--fi-text);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .sitrep-action-link:hover {
            background: var(--fi-background);
        }

        .sitrep-action-link.primary {
            color: white;
            background: var(--fi-primary);
            border-color: var(--fi-primary);
        }

        .sitrep-empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .sitrep-empty-state h3 {
            margin: 0 0 8px;
            color: var(--fi-text);
        }

        .sitrep-empty-state p {
            max-width: 450px;
            margin: 0 auto 20px;
            color: var(--fi-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .sitrep-pagination {
            padding: 16px;
            border-top: 1px solid var(--fi-border);
        }

        @media (max-width: 700px) {
            .sitrep-list-toolbar {
                align-items: flex-start;
            }
        }
    </style>
@endpush
