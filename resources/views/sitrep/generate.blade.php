@extends('layouts.app')

@section('title', 'Generate Municipal SitRep - FloodIntel')

@section('page-title', 'Municipal SitRep Generation')

@section('page-description', 'Consolidate approved barangay submissions into a municipal situational report.')

@push('styles')
    <style>
        .sitrep-generation {
            max-width: 1150px;
            margin: 0 auto;
        }

        .sitrep-page-heading {
            margin-bottom: 22px;
        }

        .sitrep-page-heading h2 {
            margin: 0 0 7px;
            font-size: 21px;
        }

        .sitrep-page-heading p {
            margin: 0;
            color: var(--fi-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .sitrep-step-card {
            margin-bottom: 20px;
            padding: 22px;
            border: 1px solid var(--fi-border);
            border-radius: 11px;
            background: white;
        }

        .sitrep-section-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 20px;
        }

        .sitrep-step-number {
            display: grid;
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            place-items: center;
            border-radius: 8px;
            background: #edf4ff;
            color: var(--fi-primary);
            font-size: 14px;
            font-weight: 700;
        }

        .sitrep-section-heading h3 {
            margin: 0 0 5px;
            font-size: 16px;
        }

        .sitrep-section-heading p {
            margin: 0;
            color: var(--fi-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .sitrep-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .sitrep-form-group {
            min-width: 0;
        }

        .sitrep-form-group.full-width {
            grid-column: 1 / -1;
        }

        .sitrep-form-group label {
            display: block;
            margin-bottom: 7px;
            color: var(--fi-text);
            font-size: 13px;
            font-weight: 600;
        }

        .sitrep-form-group .fi-input {
            min-height: 43px;
            font-size: 14px;
        }

        .sitrep-help {
            margin: 7px 0 0;
            color: var(--fi-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .sitrep-selection-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
            padding: 13px 15px;
            border: 1px solid var(--fi-border);
            border-radius: 8px;
            background: #f8fafc;
        }

        .sitrep-selection-toolbar label {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--fi-text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .sitrep-selection-toolbar input,
        .sitrep-checkbox {
            width: 17px;
            height: 17px;
            accent-color: var(--fi-primary);
            cursor: pointer;
        }

        .sitrep-selected-count {
            color: var(--fi-primary);
            font-size: 12px;
            font-weight: 700;
        }

        .sitrep-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .sitrep-option {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--fi-border);
            border-radius: 9px;
            background: white;
            cursor: pointer;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }

        .sitrep-option:hover {
            border-color: #93b4ed;
            background: #f8fbff;
        }

        .sitrep-option:has(.sitrep-checkbox:checked) {
            border-color: var(--fi-primary);
            background: #f3f7ff;
            box-shadow: 0 0 0 1px var(--fi-primary);
        }

        .sitrep-checkbox {
            flex-shrink: 0;
            margin: 3px 0 0;
        }

        .sitrep-option-content {
            flex: 1;
            min-width: 0;
        }

        .sitrep-option-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .sitrep-option-title {
            min-width: 0;
        }

        .sitrep-option-title strong {
            display: block;
            margin-bottom: 5px;
            color: var(--fi-text);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .sitrep-reference {
            color: var(--fi-muted);
            font-size: 11px;
        }

        .sitrep-approved-badge {
            flex-shrink: 0;
            padding: 4px 8px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 10px;
            font-weight: 700;
        }

        .sitrep-option-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 11px;
            padding-top: 12px;
            border-top: 1px solid var(--fi-border);
        }

        .sitrep-stat-label {
            display: block;
            margin-bottom: 4px;
            color: var(--fi-muted);
            font-size: 10px;
        }

        .sitrep-stat-value {
            display: block;
            color: var(--fi-text);
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .sitrep-option-footer {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid var(--fi-border);
            color: var(--fi-muted);
            font-size: 11px;
        }

        .sitrep-empty {
            padding: 38px 20px;
            border: 1px dashed #cbd5e1;
            border-radius: 9px;
            background: #f8fafc;
            text-align: center;
        }

        .sitrep-empty h4 {
            margin: 0 0 8px;
            color: var(--fi-text);
            font-size: 15px;
        }

        .sitrep-empty p {
            max-width: 440px;
            margin: 0 auto;
            color: var(--fi-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .sitrep-error {
            margin-bottom: 18px;
        }

        .sitrep-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .sitrep-form-actions .fi-button {
            min-height: 42px;
            padding: 10px 18px;
        }

        .sitrep-submit:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        @media (max-width: 850px) {
            .sitrep-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sitrep-step-card {
                padding: 16px;
            }

            .sitrep-form-grid {
                grid-template-columns: 1fr;
            }

            .sitrep-form-group.full-width {
                grid-column: auto;
            }

            .sitrep-selection-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .sitrep-form-actions {
                flex-direction: column-reverse;
            }

            .sitrep-form-actions .fi-button {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')

    <div class="sitrep-generation">

        <div class="sitrep-page-heading">
            <h2>Create Municipal Situational Report</h2>
            <p>
                Prepare a municipal report using barangay submissions that have
                already been reviewed and approved by the MDRRMO.
            </p>
        </div>

        @if ($errors->any())
            <div class="fi-alert fi-alert-danger sitrep-error">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('sitrep.generate.store') }}" id="municipal-sitrep-form">
            @csrf

            {{-- STEP 1: REPORT INFORMATION --}}
            <section class="sitrep-step-card">

                <div class="sitrep-section-heading">
                    <span class="sitrep-step-number">1</span>
                    <div>
                        <h3>Report Information</h3>
                        <p>Enter the basic information for the municipal report.</p>
                    </div>
                </div>

                <div class="sitrep-form-grid">

                    <div class="sitrep-form-group full-width">
                        <label for="subject">Report Subject</label>
                        <input type="text" id="subject" name="subject" class="fi-input"
                            value="{{ old('subject', 'Municipal Flood Situation Report') }}"
                            placeholder="Enter report subject" maxlength="255" required>
                    </div>

                    <div class="sitrep-form-group">
                        <label for="as_of">Reporting Date and Time</label>
                        <input type="datetime-local" id="as_of" name="as_of" class="fi-input"
                            value="{{ old('as_of', now()->format('Y-m-d\TH:i')) }}" required>
                        <p class="sitrep-help">
                            The reporting reference date and time for this municipal SitRep.
                        </p>
                    </div>

                </div>

            </section>

            {{-- STEP 2: BARANGAY SUBMISSIONS --}}
            <section class="sitrep-step-card">

                <div class="sitrep-section-heading">
                    <span class="sitrep-step-number">2</span>
                    <div>
                        <h3>Select Approved Barangay SitReps</h3>
                        <p>
                            Choose the approved barangay submissions to consolidate
                            into this municipal report.
                        </p>
                    </div>
                </div>

                @if ($barangaySitreps->isNotEmpty())

                    <div class="sitrep-selection-toolbar">

                        <label for="select-all-sitreps">
                            <input type="checkbox" id="select-all-sitreps">
                            Select all approved submissions
                        </label>

                        <span class="sitrep-selected-count" id="selected-sitrep-count" aria-live="polite">
                            0 selected
                        </span>

                    </div>

                    <div class="sitrep-list">

                        @foreach ($barangaySitreps as $barangaySitrep)

                            <label class="sitrep-option">

                                <input type="checkbox" class="sitrep-checkbox" name="bdrrmo_sitrep_ids[]"
                                    value="{{ $barangaySitrep->id }}" @checked(in_array($barangaySitrep->id, old('bdrrmo_sitrep_ids', [])))>

                                <div class="sitrep-option-content">

                                    <div class="sitrep-option-top">

                                        <div class="sitrep-option-title">
                                            <strong>{{ $barangaySitrep->barangay }}</strong>
                                            <span class="sitrep-reference">
                                                Reference: {{ $barangaySitrep->reference }}
                                            </span>
                                        </div>

                                        <span class="sitrep-approved-badge">
                                            APPROVED
                                        </span>

                                    </div>

                                    <div class="sitrep-option-stats">

                                        <div>
                                            <span class="sitrep-stat-label">Field Reports</span>
                                            <span class="sitrep-stat-value">
                                                {{ number_format($barangaySitrep->field_reports_count) }}
                                            </span>
                                        </div>

                                        <div>
                                            <span class="sitrep-stat-label">Affected Families</span>
                                            <span class="sitrep-stat-value">
                                                {{ number_format($barangaySitrep->families ?? 0) }}
                                            </span>
                                        </div>

                                        <div>
                                            <span class="sitrep-stat-label">Worst Water Level</span>
                                            <span class="sitrep-stat-value">
                                                {{ $barangaySitrep->worst_level ?: 'Not specified' }}
                                            </span>
                                        </div>

                                        <div>
                                            <span class="sitrep-stat-label">Evacuation Status</span>
                                            <span class="sitrep-stat-value">
                                                {{ $barangaySitrep->evacuation_status ?: 'Not specified' }}
                                            </span>
                                        </div>

                                        <div>
                                            <span class="sitrep-stat-label">Vulnerable Residents</span>
                                            <span class="sitrep-stat-value">
                                                {{ number_format($barangaySitrep->vulnerable_residents ?? 0) }}
                                            </span>
                                        </div>

                                    </div>

                                    <div class="sitrep-option-footer">
                                        Submitted:
                                        {{ $barangaySitrep->submitted_at?->format('M d, Y h:i A') ?? 'Not available' }}
                                    </div>

                                </div>

                            </label>

                        @endforeach

                    </div>

                    <p class="sitrep-help" style="margin-top: 14px;">
                        Select at least one approved barangay SitRep to proceed.
                        Only the submissions you select will be included.
                    </p>

                @else

                    <div class="sitrep-empty">
                        <h4>No Approved Barangay Submissions</h4>
                        <p>
                            There are currently no approved barangay SitReps available
                            for municipal consolidation. Barangay submissions must
                            first be reviewed and approved by the MDRRMO.
                        </p>
                    </div>

                @endif

            </section>

            {{-- FORM ACTIONS --}}
            <div class="sitrep-form-actions">

                <a href="{{ route('mdrrmo.index') }}" class="fi-button fi-button-secondary">
                    Cancel
                </a>

                @if ($barangaySitreps->isNotEmpty())
                    <button type="submit" class="fi-button sitrep-submit" id="generate-sitrep-button" disabled>
                        Generate Municipal SitRep Draft
                    </button>
                @endif

            </div>

        </form>

    </div>

    @if ($barangaySitreps->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkboxes = Array.from(
                    document.querySelectorAll('.sitrep-checkbox')
                );

                const selectAll = document.getElementById('select-all-sitreps');
                const selectedCount = document.getElementById('selected-sitrep-count');
                const generateButton = document.getElementById('generate-sitrep-button');

                function updateSelection() {
                    const selected = checkboxes.filter(checkbox => checkbox.checked).length;

                    selectedCount.textContent = selected + (selected === 1 ? ' selected' : ' selected');

                    selectAll.checked = selected === checkboxes.length;
                    selectAll.indeterminate = selected > 0 && selected < checkboxes.length;

                    generateButton.disabled = selected === 0;
                }

                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSelection);
                });

                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = selectAll.checked;
                    });

                    updateSelection();
                });

                updateSelection();
            });
        </script>
    @endif

@endsection
