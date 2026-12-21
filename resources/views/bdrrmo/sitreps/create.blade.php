@extends('bdrrmo.layouts.app')

@section('title', 'Create Barangay SitRep')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Create Barangay SitRep</h1>
            <p class="muted">Select accepted field reports and prepare your barangay situation summary.</p>
        </div>

        <a href="{{ route('bdrrmo.sitreps.index') }}" class="btn btn-secondary">
            Back to SitReps
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($reports->isEmpty())
        <div class="content-card">
            <h3>No accepted reports available</h3>
            <p class="muted">
                There are currently no accepted field reports available for inclusion
                in a new SitRep.
            </p>
            <a href="{{ route('bdrrmo.sitreps.index') }}" class="btn btn-primary">
                Return to SitReps
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('bdrrmo.sitreps.store') }}">
            @csrf

            <div class="content-card">
                <h2>1. Select Field Reports</h2>
                <p class="muted">
                    Only accepted reports from your assigned barangay are shown.
                    Select the reports that will support this SitRep.
                </p>

                <div class="report-list">
                    @foreach($reports as $report)
                        <label class="report-option">
                            <input type="checkbox" name="report_ids[]" value="{{ $report->id }}" {{ in_array($report->id, old('report_ids', [])) ? 'checked' : '' }}>

                            <div class="report-information">
                                <strong>
                                    {{ $report->reportType?->name ?? 'Field Report' }}
                                    — Report #{{ $report->id }}
                                </strong>

                                <div class="muted">
                                    Location: {{ $report->location_name ?? 'Not specified' }}
                                </div>

                                <div class="muted">
                                    Barangay: {{ $report->barangay }}
                                </div>

                                <div class="muted">
                                    Reporter: {{ $report->reporter?->name ?? 'Unknown' }}
                                </div>

                                <div class="muted">
                                    Observed:
                                    {{ $report->observed_at?->format('M d, Y h:i A') ?? 'Not specified' }}
                                </div>

                                <div class="muted">
                                    Affected families:
                                    {{ number_format($report->affected_families ?? 0) }}
                                </div>

                                @if($report->alert_level)
                                    <div class="muted">
                                        Alert level: {{ $report->alert_level }}
                                    </div>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="content-card">
                <h2>2. Situation Summary</h2>

                <div class="form-group">
                    <label for="families">Total Affected Families</label>
                    <input type="number" id="families" name="families" min="0" value="{{ old('families') }}"
                        placeholder="Leave blank to calculate from selected reports">
                    <small class="muted">
                        If left blank, the system will sum the affected families
                        from the selected field reports.
                    </small>
                </div>

                <div class="form-group">
                    <label for="worst_level">Worst Alert Level</label>
                    <input type="text" id="worst_level" name="worst_level" maxlength="100" value="{{ old('worst_level') }}"
                        placeholder="Example: Level 3 Alert">
                </div>

                <div class="form-group">
                    <label for="vulnerable_residents">Vulnerable Residents</label>
                    <input type="number" id="vulnerable_residents" name="vulnerable_residents" min="0"
                        value="{{ old('vulnerable_residents', 0) }}">
                </div>
            </div>

            <div class="content-card">
                <h2>3. Evacuation Information</h2>

                <div class="form-group">
                    <label for="evacuation_needed">Is evacuation needed?</label>
                    <select id="evacuation_needed" name="evacuation_needed" required>
                        <option value="0" {{ old('evacuation_needed') === '0' ? 'selected' : '' }}>
                            No
                        </option>
                        <option value="1" {{ old('evacuation_needed') === '1' ? 'selected' : '' }}>
                            Yes
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="evacuation_status">Evacuation Status</label>
                    <input type="text" id="evacuation_status" name="evacuation_status" maxlength="100"
                        value="{{ old('evacuation_status') }}" placeholder="Example: Ongoing evacuation">
                </div>
            </div>

            <div class="content-card">
                <h2>4. Narrative Report</h2>

                <div class="form-group">
                    <label for="narrative">Situation Narrative</label>
                    <textarea id="narrative" name="narrative" rows="8" minlength="20" maxlength="10000" required
                        placeholder="Describe the current situation, affected areas, response actions, evacuation conditions, and immediate needs.">{{ old('narrative') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Submit Barangay SitRep
                </button>
                <a href="{{ route('bdrrmo.sitreps.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    @endif
@endsection

@push('styles')
    <style>
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
        }

        .content-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .content-card h2 {
            margin-top: 0;
            margin-bottom: 18px;
            font-size: 19px;
        }

        .report-list {
            display: grid;
            gap: 12px;
        }

        .report-option {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px;
            border: 1px solid #dce3df;
            border-radius: 8px;
            cursor: pointer;
        }

        .report-option:hover {
            border-color: #176b45;
            background: #f7fbf8;
        }

        .report-option input {
            margin-top: 5px;
        }

        .report-information {
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5d0;
            border-radius: 7px;
            box-sizing: border-box;
            font: inherit;
        }

        .form-group small {
            display: block;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: #176b45;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .alert-danger {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 7px;
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
@endpush
