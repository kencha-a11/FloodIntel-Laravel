<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center - FloodIntel</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #263445;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #64748b;
            margin: 0;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            background: #1769aa;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .button:hover {
            background: #12558b;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .stat-card h3 {
            margin: 0 0 12px;
            font-size: 14px;
            color: #64748b;
            font-weight: normal;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: bold;
        }

        .pending {
            color: #d97706;
        }

        .verified {
            color: #15803d;
        }

        .rejected {
            color: #dc2626;
        }

        .total {
            color: #1769aa;
        }

        .panel {
            background: white;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .panel-header h2 {
            margin: 0;
            font-size: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th,
        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5eaf0;
            text-align: left;
            font-size: 14px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #fef3c7;
            color: #92400e;
        }

        .view-button {
            display: inline-block;
            padding: 7px 12px;
            background: #1769aa;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
        }

        @media (max-width: 800px) {
            body {
                padding: 15px;
            }

            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 450px) {
            .statistics {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>FloodIntel Command Center</h1>
                <p class="subtitle">
                    Field Report Monitoring and Approval Dashboard
                </p>
            </div>

            <a href="{{ route('field-reports.index') }}" class="button">
                View Field Reports
            </a>

            <a href="{{ route('sitrep.generate') }}">
                Generate Situational Report
            </a>

            <a href="{{ route('weather-history.index') }}" class="button">
                Weather History
            </a>
        </div>

        <!-- Report Statistics -->
        <div class="statistics">

            <div class="stat-card">
                <h3>Total Reports</h3>
                <div class="number total">
                    {{ $statistics['total'] }}
                </div>
            </div>

            <div class="stat-card">
                <h3>Pending Review</h3>
                <div class="number pending">
                    {{ $statistics['pending'] }}
                </div>
            </div>

            <div class="stat-card">
                <h3>Verified Reports</h3>
                <div class="number verified">
                    {{ $statistics['verified'] }}
                </div>
            </div>

            <div class="stat-card">
                <h3>Rejected Reports</h3>
                <div class="number rejected">
                    {{ $statistics['rejected'] }}
                </div>
            </div>

        </div>

        <!-- Pending Reports -->
        <div class="panel">

            <div class="panel-header">
                <h2>Pending Field Reports</h2>

                <span>
                    {{ $pendingReports->total() }} report(s) awaiting review
                </span>
            </div>

            @if($pendingReports->count() > 0)

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Report Type</th>
                                <th>Barangay</th>
                                <th>Reporter</th>
                                <th>Submitted At</th>
                                <th>Photos</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pendingReports as $report)
                                            <tr>
                                                <td>#{{ $report->id }}</td>

                                                <td>
                                                    {{ $report->reportType->name ?? 'N/A' }}
                                                </td>

                                                <td>
                                                    {{ $report->barangay }}
                                                </td>

                                                <td>
                                                    {{ $report->reporter->name ?? 'Unknown' }}
                                                </td>

                                                <td>
                                                    {{ $report->submitted_at
            ? $report->submitted_at->format('M d, Y h:i A')
            : 'N/A' }}
                                                </td>

                                                <td>
                                                    {{ $report->photos->count() }}
                                                </td>

                                                <td>
                                                    <span class="status">Pending</span>
                                                </td>

                                                <td>
                                                    <a href="{{ route('command-center.show', $report) }}" class="view-button">
                                                        Review
                                                    </a>
                                                </td>
                                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $pendingReports->links() }}
                </div>

            @else

                <div class="empty-state">
                    <h3>No Pending Reports</h3>
                    <p>There are currently no field reports awaiting review.</p>
                </div>

            @endif

        </div>

    </div>
</body>

</html>
