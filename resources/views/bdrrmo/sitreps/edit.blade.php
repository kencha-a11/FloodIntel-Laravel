@extends('bdrrmo.layouts.app')

@section('title', 'Revise Barangay SitRep')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Revise Barangay SitRep</h1>
            <p class="muted">
                Reference: {{ $sitrep->reference }}
            </p>
        </div>

        <a href="{{ route('bdrrmo.sitreps.show', $sitrep) }}" class="btn btn-secondary">
            Back to SitRep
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

    @if($sitrep->review_remarks)
        <div class="revision-notice">
            <h3>Reason for Revision</h3>
            <p>{{ $sitrep->review_remarks }}</p>
        </div>
    @endif

    <div class="content-card">
        <h2>Attached Field Reports</h2>
        <p class="muted">
            These field reports are retained in this SitRep and cannot be changed
            during this revision.
        </p>

        <strong>{{ $sitrep->fieldReports()->count() }} attached field report(s)</strong>
    </div>

    <form method="POST" action="{{ route('bdrrmo.sitreps.update', $sitrep) }}">
        @csrf
        @method('PUT')

        <div class="content-card">
            <h2>1. Situation Summary</h2>

            <div class="form-group">
                <label for="families">Total Affected Families</label>
                <input type="number" id="families" name="families" min="0" value="{{ old('families', $sitrep->families) }}">
            </div>

            <div class="form-group">
                <label for="worst_level">Worst Alert Level</label>
                <input type="text" id="worst_level" name="worst_level" maxlength="100"
                    value="{{ old('worst_level', $sitrep->worst_level) }}">
            </div>

            <div class="form-group">
                <label for="vulnerable_residents">Vulnerable Residents</label>
                <input type="number" id="vulnerable_residents" name="vulnerable_residents" min="0"
                    value="{{ old('vulnerable_residents', $sitrep->vulnerable_residents) }}">
            </div>
        </div>

        <div class="content-card">
            <h2>2. Evacuation Information</h2>

            <div class="form-group">
                <label for="evacuation_needed">Is evacuation needed?</label>
                <select id="evacuation_needed" name="evacuation_needed" required>
                    <option value="0" {{ (string) old('evacuation_needed', (int) $sitrep->evacuation_needed) === '0' ? 'selected' : '' }}>
                        No
                    </option>

                    <option value="1" {{ (string) old('evacuation_needed', (int) $sitrep->evacuation_needed) === '1' ? 'selected' : '' }}>
                        Yes
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="evacuation_status">Evacuation Status</label>
                <input type="text" id="evacuation_status" name="evacuation_status" maxlength="100"
                    value="{{ old('evacuation_status', $sitrep->evacuation_status) }}">
            </div>
        </div>

        <div class="content-card">
            <h2>3. Narrative Report</h2>

            <div class="form-group">
                <label for="narrative">Situation Narrative</label>
                <textarea id="narrative" name="narrative" rows="9" minlength="20" maxlength="10000"
                    required>{{ old('narrative', $sitrep->narrative) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Resubmit SitRep
            </button>

            <a href="{{ route('bdrrmo.sitreps.show', $sitrep) }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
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

        .content-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .content-card h2 {
            margin-top: 0;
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

        .revision-notice {
            padding: 16px 20px;
            margin-bottom: 20px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            color: #9a3412;
        }

        .revision-notice h3 {
            margin-top: 0;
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
