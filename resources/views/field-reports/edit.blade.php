@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Edit Field Report</h2>
                <p class="text-muted mb-0">
                    Update your submitted field report.
                </p>
            </div>

            <a href="{{ route('field-reports.show', $fieldReport->id) }}" class="btn btn-outline-secondary">
                Back to Report
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="fieldReportForm" action="{{ route('field-reports.update', $fieldReport->id) }}" method="POST"
            enctype="multipart/form-data" data-reverse-geocode-url="{{ route('locations.reverse') }}">

            @csrf
            @method('PUT')

            <input type="hidden" name="client_uuid" id="client_uuid"
                value="{{ old('client_uuid', $fieldReport->client_uuid) }}">

            <input type="hidden" name="report_type_id" id="report_type_id" value="{{ $fieldReport->report_type_id }}">

            @include('field-reports.partials.report-information')

            @include('field-reports.partials.report-fields')

            @include('field-reports.partials.gps-location')

            @include('field-reports.partials.photographic-evidence')

            @include('field-reports.partials.additional-remarks')

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('field-reports.show', $fieldReport->id) }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Report
                </button>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/field-reports/create.js') }}" defer></script>
@endpush
