<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather History - FloodIntel</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            max-width: 1400px;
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

        h2 {
            font-size: 19px;
            margin: 0;
        }

        .subtitle {
            color: #64748b;
            margin: 0;
        }

        .navigation {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            background: #1769aa;
            color: white;
            text-decoration: none;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .button:hover {
            background: #12558b;
        }

        .button.secondary {
            background: #64748b;
        }

        .panel {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
        }

        input[type="date"] {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .stat-card h3 {
            margin: 0 0 12px;
            font-size: 14px;
            color: #64748b;
            font-weight: normal;
        }

        .number {
            font-size: 27px;
            font-weight: bold;
            color: #1769aa;
        }

        .unit {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .chart-panel {
            background: white;
            border-radius: 10px;
            padding: 22px;
            min-width: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .chart-panel.full {
            grid-column: 1 / -1;
        }

        .chart-header {
            margin-bottom: 18px;
        }

        .chart-header p {
            color: #64748b;
            font-size: 13px;
            margin: 7px 0 0;
        }

        .chart-container {
            position: relative;
            height: 320px;
        }

        .source-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .source-info div {
            background: #f8fafc;
            padding: 15px;
            border-radius: 7px;
        }

        .source-info strong {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .source-info span {
            font-size: 14px;
        }

        .notice {
            background: #eff6ff;
            border-left: 4px solid #1769aa;
            padding: 14px 16px;
            color: #334155;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
            border-radius: 5px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            body {
                padding: 15px;
            }

            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-grid {
                grid-template-columns: 1fr;
            }

            .chart-panel.full {
                grid-column: auto;
            }

            .source-info {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .statistics {
                grid-template-columns: 1fr;
            }

            .filter-form {
                align-items: stretch;
            }

            .filter-group,
            .filter-group input {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>Weather History</h1>
                <p class="subtitle">Historical weather observations for Apalit, Pampanga</p>
            </div>

            <div class="navigation">
                <a href="{{ route('command-center.index') }}" class="button secondary">
                    Command Center
                </a>
                <a href="{{ route('map.index') }}" class="button secondary">
                    Flood Map
                </a>
            </div>
        </div>

        <div class="notice">
            <strong>Data information:</strong>
            These are historical weather estimates from Open-Meteo at one coordinate.
            They are not official PAGASA rain-gauge measurements and should not be
            interpreted as rainfall measurements at every location in Apalit.
            All dates and times displayed on this page use Philippine time (UTC+8).
        </div>

        <div class="panel">
            <form method="GET" action="{{ route('weather-history.index') }}" class="filter-form">

                <div class="filter-group">
                    <label for="start_date">Start date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" required>
                </div>

                <div class="filter-group">
                    <label for="end_date">End date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" min="{{ $startDate }}"
                        required>
                </div>

                <button type="submit" class="button">Apply Filter</button>

                <a href="{{ route('weather-history.index') }}" class="button secondary">
                    Last 30 Days
                </a>
            </form>

            @if ($errors->any())
                <div class="error" style="margin-top: 12px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="statistics">
            <div class="stat-card">
                <h3>Total Rainfall</h3>
                <div class="number">
                    {{ number_format((float) $statistics->total_rainfall, 2) }}
                </div>
                <div class="unit">Millimeters (mm)</div>
            </div>

            <div class="stat-card">
                <h3>Average Hourly Rainfall</h3>
                <div class="number">
                    {{ number_format((float) $statistics->average_rainfall, 2) }}
                </div>
                <div class="unit">Millimeters per hour (mm)</div>
            </div>

            <div class="stat-card">
                <h3>Maximum Hourly Rainfall</h3>
                <div class="number">
                    {{ number_format((float) $statistics->maximum_rainfall, 2) }}
                </div>
                <div class="unit">Millimeters (mm)</div>
            </div>

            <div class="stat-card">
                <h3>Average Temperature</h3>
                <div class="number">
                    {{ number_format((float) $statistics->average_temperature, 1) }}°C
                </div>
                <div class="unit">Selected period</div>
            </div>

            <div class="stat-card">
                <h3>Average Relative Humidity</h3>
                <div class="number">
                    {{ number_format((float) $statistics->average_humidity, 1) }}%
                </div>
                <div class="unit">Selected period</div>
            </div>

            <div class="stat-card">
                <h3>Total Observations</h3>
                <div class="number">
                    {{ number_format((int) $statistics->total_observations) }}
                </div>
                <div class="unit">Hourly records</div>
            </div>
        </div>

        <div class="chart-grid">

            <div class="chart-panel full">
                <div class="chart-header">
                    <h2>Hourly Rainfall History</h2>
                    <p>
                        Latest 744 hourly observations within the selected date range.
                        @if ($hourlyChartStart && $hourlyChartEnd)
                            Displayed period: {{ $hourlyChartStart }} – {{ $hourlyChartEnd }}
                        @endif
                    </p>
                </div>
                <div class="chart-container">
                    <canvas id="hourlyRainfallChart"></canvas>
                </div>
            </div>

            <div class="chart-panel">
                <div class="chart-header">
                    <h2>Daily Rainfall</h2>
                    <p>Total rainfall per Philippine calendar day.</p>
                </div>
                <div class="chart-container">
                    <canvas id="dailyRainfallChart"></canvas>
                </div>
            </div>

            <div class="chart-panel">
                <div class="chart-header">
                    <h2>Monthly Rainfall</h2>
                    <p>Total rainfall per month.</p>
                </div>
                <div class="chart-container">
                    <canvas id="monthlyRainfallChart"></canvas>
                </div>
            </div>

            <div class="chart-panel">
                <div class="chart-header">
                    <h2>Temperature Trend</h2>
                    <p>Temperature from the latest 744 hourly observations in the selected period.</p>
                </div>
                <div class="chart-container">
                    <canvas id="temperatureChart"></canvas>
                </div>
            </div>

            <div class="chart-panel">
                <div class="chart-header">
                    <h2>Relative Humidity Trend</h2>
                    <p>Relative humidity from the latest 744 hourly observations in the selected period.</p>
                </div>
                <div class="chart-container">
                    <canvas id="humidityChart"></canvas>
                </div>
            </div>

        </div>

        <div class="panel" style="margin-top: 22px;">
            <h2 style="margin-bottom: 18px;">Weather Data Source</h2>

            <div class="source-info">
                <div>
                    <strong>Provider</strong>
                    <span>Open-Meteo</span>
                </div>

                <div>
                    <strong>Coordinates</strong>
                    <span>
                        {{ $latestObservation
    ? number_format($latestObservation->latitude, 6) . ', ' .
    number_format($latestObservation->longitude, 6)
    : 'Not available' }}
                    </span>
                </div>

                <div>
                    <strong>Source</strong>
                    <span>Historical weather data</span>
                </div>

                <div>
                    <strong>Selected period</strong>
                    <span>{{ $startDate }} to {{ $endDate }}</span>
                </div>

                <div>
                    <strong>Display timezone</strong>
                    <span>Asia/Manila (UTC+8)</span>
                </div>

                <div>
                    <strong>Latest imported observation</strong>
                    <span>
                        {{ $latestObservation
    ? $latestObservation->observed_at
        ->copy()
        ->setTimezone($timezone)
        ->format('M d, Y h:i A')
    : 'No observations available' }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    <script>
        const hourlyLabels = @json($hourlyLabels);
        const hourlyRainfall = @json($hourlyRainfall);
        const hourlyTemperature = @json($hourlyTemperature);
        const hourlyHumidity = @json($hourlyHumidity);

        const dailyLabels = @json($dailyLabels);
        const dailyRainfall = @json($dailyRainfall);

        const monthlyLabels = @json($monthlyLabels);
        const monthlyRainfall = @json($monthlyRainfall);

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        };

        new Chart(document.getElementById('hourlyRainfallChart'), {
            type: 'line',
            data: {
                labels: hourlyLabels,
                datasets: [{
                    label: 'Rainfall (mm)',
                    data: hourlyRainfall,
                    borderColor: '#1769aa',
                    backgroundColor: 'rgba(23, 105, 170, 0.12)',
                    fill: true,
                    tension: 0.25,
                    pointRadius: 0
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Rainfall (mm)'
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('dailyRainfallChart'), {
            type: 'bar',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Daily rainfall (mm)',
                    data: dailyRainfall,
                    backgroundColor: '#3b82f6'
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Rainfall (mm)'
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('monthlyRainfallChart'), {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Monthly rainfall (mm)',
                    data: monthlyRainfall,
                    backgroundColor: '#0f766e'
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Rainfall (mm)'
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('temperatureChart'), {
            type: 'line',
            data: {
                labels: hourlyLabels,
                datasets: [{
                    label: 'Temperature (°C)',
                    data: hourlyTemperature,
                    borderColor: '#ea580c',
                    backgroundColor: 'rgba(234, 88, 12, 0.10)',
                    fill: true,
                    tension: 0.25,
                    pointRadius: 0
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        title: {
                            display: true,
                            text: 'Temperature (°C)'
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('humidityChart'), {
            type: 'line',
            data: {
                labels: hourlyLabels,
                datasets: [{
                    label: 'Relative humidity (%)',
                    data: hourlyHumidity,
                    borderColor: '#0891b2',
                    backgroundColor: 'rgba(8, 145, 178, 0.10)',
                    fill: true,
                    tension: 0.25,
                    pointRadius: 0
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Relative humidity (%)'
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>
