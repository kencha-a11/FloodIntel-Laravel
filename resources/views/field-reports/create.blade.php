<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Field Report - FloodIntel</title>

    <link rel="stylesheet" href="{{ asset('css/field-reports/create.css') }}">
</head>

<body>
    <div class="container">

        <a href="{{ route('field-reports.index') }}">
            &larr; Back to Report Types
        </a>

        <h1>{{ $reportType->name }}</h1>
        <p>{{ $reportType->description }}</p>

        @include('field-reports.partials.validation-errors')

        <form id="fieldReportForm" action="{{ route('field-reports.store') }}" method="POST"
            enctype="multipart/form-data" data-reverse-geocode-url="{{ route('locations.reverse') }}">
            @csrf

            <input type="hidden" name="client_uuid" id="client_uuid">
            <input type="hidden" name="report_type_id" value="{{ $reportType->id }}">

            @include('field-reports.partials.report-information')

            @include('field-reports.partials.report-fields')

            @include('field-reports.partials.gps-location')

            @include('field-reports.partials.photographic-evidence')

            @include('field-reports.partials.additional-remarks')

            <button type="submit" class="btn">
                Submit Field Report
            </button>

        </form>
    </div>

    <script src="{{ asset('js/field-reports/create.js') }}" defer></script>
</body>

</html>
