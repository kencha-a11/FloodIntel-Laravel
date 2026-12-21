@extends('bdrrmo.layouts.app')

@section('title', 'Report Inbox - FloodIntel')

@section('page-title', 'Report Inbox')

@section('page-description', 'Incoming field reports for ' . ($barangay ?: 'your assigned barangay'))

@section('content')

    <div class="fi-dashboard">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="fi-alert fi-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="fi-alert fi-alert-danger">
                <strong>Bulk review failed.</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Barangay Assignment Warning --}}
        @if(!$barangay)

            <div class="fi-alert fi-alert-warning">
                <strong>Barangay Assignment Missing</strong>

                <p>
                    Your BDRRMO account has no assigned barangay.
                    Contact the system administrator to resolve this issue.
                </p>
            </div>

        @else

            {{-- Report Search and Filters --}}
            <section class="fi-panel">

                <div class="fi-panel-header">
                    <div>
                        <h2>Search and Filter Reports</h2>
                        <p>Find reports by location, report type, reporter, or review status.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('bdrrmo.inbox') }}" class="fi-inbox-filters">

                    <div class="fi-filter-search">
                        <label for="report-search">Search Reports</label>

                        <input type="text" id="report-search" name="search" value="{{ $filters['search'] ?? '' }}"
                            placeholder="Location, report type, or reporter">
                    </div>

                    <div class="fi-filter-status">
                        <label for="report-status">Review Status</label>

                        <select name="status" id="report-status">

                            <option value="">All Statuses</option>

                            <option value="awaiting_review" @selected(($filters['status'] ?? '') === 'awaiting_review')>
                                Awaiting Review
                            </option>

                            <option value="accepted" @selected(($filters['status'] ?? '') === 'accepted')>
                                Accepted
                            </option>

                            <option value="needs_correction" @selected(($filters['status'] ?? '') === 'needs_correction')>
                                Needs Correction
                            </option>

                        </select>
                    </div>

                    <div class="fi-filter-actions">

                        <button type="submit" class="fi-button fi-button-primary">
                            Apply Filters
                        </button>

                        <a href="{{ route('bdrrmo.inbox') }}" class="fi-button fi-button-secondary">
                            Reset
                        </a>

                    </div>

                </form>

            </section>


            {{-- Incoming Reports --}}
            <section class="fi-panel">

                <div class="fi-panel-header">

                    <div>
                        <h2>Incoming Reports</h2>

                        <p>
                            Select reports awaiting review and process them together.
                        </p>
                    </div>

                    <div class="fi-panel-summary">
                        <strong>{{ $reports->total() }}</strong>
                        <span class="fi-muted">Reports found</span>
                    </div>

                </div>

                @if($reports->isEmpty())

                    <div class="fi-empty-state">

                        <h3>No Reports Found</h3>

                        <p>
                            No incoming reports match your current search or filters.
                        </p>

                    </div>

                @else

                    {{-- Bulk Review Form --}}
                    <form method="POST" action="{{ route('bdrrmo.reports.bulk-review') }}" id="bulk-review-form">
                        @csrf

                        {{-- Selection Toolbar --}}
                        <div class="fi-bulk-toolbar">

                            <label class="fi-select-all">

                                <input type="checkbox" id="select-all-reports">

                                <span>Select all on this page</span>

                            </label>

                            <span id="selected-report-count" class="fi-selected-count">
                                0 selected
                            </span>

                        </div>


                        {{-- Reports Table --}}
                        <div class="fi-table-wrap">

                            <table class="fi-table">

                                <thead>
                                    <tr>
                                        <th>Select</th>
                                        <th>Report Type</th>
                                        <th>Location</th>
                                        <th>Reporter</th>
                                        <th>Date Submitted</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($reports as $report)

                                                @php
                                                    $status = $report->bdrrmo_status ?? 'unknown';
                                                @endphp

                                                <tr>

                                                    <td>
                                                        @if($status === 'awaiting_review')

                                                            <input type="checkbox" name="report_ids[]" value="{{ $report->id }}"
                                                                class="report-checkbox" aria-label="Select report {{ $report->id }}">

                                                        @else

                                                            <span class="fi-muted">—</span>

                                                        @endif
                                                    </td>

                                                    <td>
                                                        <strong>
                                                            {{ $report->reportType?->name ?? 'Field Report' }}
                                                        </strong>
                                                    </td>

                                                    <td>
                                                        {{ $report->location_name
                                        ?: $report->general_area
                                        ?: $report->location_description
                                        ?: 'Not specified' }}
                                                    </td>

                                                    <td>
                                                        {{ $report->reporter?->name ?? 'Unknown' }}
                                                    </td>

                                                    <td>
                                                        {{ $report->submitted_at
                                        ? $report->submitted_at->format('M d, Y h:i A')
                                        : $report->created_at->format('M d, Y h:i A') }}
                                                    </td>

                                                    <td>
                                                        <x-bdrrmo.status-badge :status="$status" />
                                                    </td>

                                                    <td>
                                                        <a href="{{ route('bdrrmo.reports.show', $report) }}"
                                                            class="fi-button fi-button-primary fi-button-small">
                                                            View Details
                                                        </a>
                                                    </td>

                                                </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        {{-- Bulk Review Controls --}}
                        <div class="fi-bulk-review">

                            <div class="fi-section-heading">

                                <div>
                                    <h3>Bulk Review</h3>

                                    <p>
                                        Apply one review decision to all selected reports.
                                    </p>
                                </div>

                            </div>

                            <div class="fi-bulk-review-grid">

                                <div class="fi-form-group">

                                    <label for="bulk-decision">
                                        Review Decision
                                    </label>

                                    <select name="decision" id="bulk-decision" required>
                                        <option value="">Select a decision</option>

                                        <option value="accepted">
                                            Accept Selected Reports
                                        </option>

                                        <option value="needs_correction">
                                            Return Selected for Correction
                                        </option>
                                    </select>

                                </div>

                                <div class="fi-form-group">

                                    <label for="bulk-remarks">
                                        Review Remarks

                                        <span class="fi-muted">
                                            Required when returning reports for correction
                                        </span>
                                    </label>

                                    <textarea name="remarks" id="bulk-remarks" rows="4" maxlength="5000"
                                        placeholder="Explain why the selected reports need correction."></textarea>

                                </div>

                            </div>

                            <div class="fi-bulk-submit">

                                <button type="submit" class="fi-button fi-button-primary" id="bulk-review-submit" disabled>
                                    Submit Bulk Review
                                </button>

                            </div>

                        </div>

                    </form>


                    {{-- Pagination --}}
                    <div class="fi-pagination">
                        {{ $reports->links() }}
                    </div>

                @endif

            </section>

        @endif

    </div>

@endsection


@push('styles')
    <style>
        .fi-inbox-filters {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(180px, 1fr) auto;
            gap: 16px;
            align-items: end;
        }

        .fi-filter-search,
        .fi-filter-status,
        .fi-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .fi-inbox-filters label,
        .fi-form-group label {
            font-weight: 600;
            font-size: 14px;
        }

        .fi-inbox-filters input,
        .fi-inbox-filters select,
        .fi-form-group select,
        .fi-form-group textarea {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
            background: #fff;
        }

        .fi-form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .fi-filter-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .fi-bulk-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
        }

        .fi-select-all {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .fi-select-all input,
        .report-checkbox {
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .fi-selected-count {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .fi-bulk-review {
            border-top: 1px solid #e2e8f0;
            margin-top: 20px;
            padding-top: 20px;
        }

        .fi-bulk-review-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }

        .fi-bulk-submit {
            margin-top: 18px;
        }

        #bulk-review-submit:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .fi-pagination {
            margin-top: 20px;
        }

        @media (max-width: 800px) {
            .fi-inbox-filters {
                grid-template-columns: 1fr;
            }

            .fi-bulk-review-grid {
                grid-template-columns: 1fr;
            }

            .fi-filter-actions {
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .fi-bulk-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .fi-filter-actions .fi-button {
                flex: 1;
            }
        }
    </style>
@endpush


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('bulk-review-form');

            if (!form) {
                return;
            }

            const selectAll = document.getElementById('select-all-reports');
            const checkboxes = document.querySelectorAll('.report-checkbox');
            const selectedCount = document.getElementById('selected-report-count');
            const decision = document.getElementById('bulk-decision');
            const remarks = document.getElementById('bulk-remarks');
            const submitButton = document.getElementById('bulk-review-submit');

            function updateSelection() {

                const checked = document.querySelectorAll('.report-checkbox:checked');
                const total = checkboxes.length;

                selectedCount.textContent = checked.length + ' selected';

                submitButton.disabled = checked.length === 0;

                selectAll.checked = total > 0 && checked.length === total;

                selectAll.indeterminate =
                    checked.length > 0 && checked.length < total;
            }

            selectAll.addEventListener('change', function () {

                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAll.checked;
                });

                updateSelection();
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', updateSelection);
            });

            decision.addEventListener('change', function () {

                remarks.required = decision.value === 'needs_correction';

            });

            form.addEventListener('submit', function (event) {

                const checked = document.querySelectorAll('.report-checkbox:checked');

                if (checked.length === 0) {
                    event.preventDefault();
                    alert('Please select at least one report.');
                    return;
                }

                if (!decision.value) {
                    event.preventDefault();
                    alert('Please select a review decision.');
                    return;
                }

                if (decision.value === 'needs_correction' && !remarks.value.trim()) {
                    event.preventDefault();
                    alert('Please provide remarks when returning reports for correction.');
                    remarks.focus();
                    return;
                }

                const action = decision.value === 'accepted'
                    ? 'accept'
                    : 'return for correction';

                if (!confirm(
                    'Are you sure you want to ' +
                    action +
                    ' ' +
                    checked.length +
                    ' selected report(s)?'
                )) {
                    event.preventDefault();
                }

            });

            updateSelection();

        });
    </script>
@endpush
