<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloodIntel - Field Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f3f6fa;
            color: #1f2937;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .report-card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .report-card h2 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            background: #1769aa;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        .description {
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>FloodIntel Field Reporting</h1>
        <p>Select the type of field report you want to submit.</p>

        @forelse ($reportTypes as $reportType)
            <div class="report-card">
                <h2>{{ $reportType->name }}</h2>

                <p class="description">
                    {{ $reportType->description }}
                </p>

                <p>
                    {{ $reportType->fields->count() }} reporting fields
                </p>

                <a class="btn" href="{{ route('field-reports.create', $reportType->id) }}">
                    Create Report
                </a>
            </div>
        @empty
            <p>No active report types are available.</p>
        @endforelse

    </div>
</body>

</html>
