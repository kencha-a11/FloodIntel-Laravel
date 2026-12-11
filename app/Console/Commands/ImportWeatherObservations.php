<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class ImportWeatherObservations extends Command
{
    protected $signature = 'weather:import
        {file? : CSV file path}
        {--timezone=Asia/Singapore : Source timezone}
        {--latitude=14.938489 : Weather data latitude}
        {--longitude=120.81156 : Weather data longitude}';

    protected $description = 'Import hourly weather observations from a CSV file';

    public function handle(): int
    {
        $file = $this->argument('file')
            ?: base_path('tools/weather_hourly_clean.csv');

        if (!is_file($file) || !is_readable($file)) {
            $this->error("CSV file not found or not readable: {$file}");

            return self::FAILURE;
        }

        $timezone = $this->option('timezone');
        $latitude = $this->option('latitude');
        $longitude = $this->option('longitude');

        if (
            !is_numeric($latitude) ||
            !is_numeric($longitude) ||
            !is_numeric($latitude) ||
            !is_numeric($longitude) ||
            (float) $latitude < -90 ||
            (float) $latitude > 90 ||
            (float) $longitude < -180 ||
            (float) $longitude > 180
        ) {
            $this->error('Invalid weather location coordinates.');

            return self::FAILURE;
        }

        try {
            $timezoneObject = new \DateTimeZone($timezone);
        } catch (Throwable) {
            $this->error('Invalid source timezone.');

            return self::FAILURE;
        }

        $handle = fopen($file, 'r');

        if ($handle === false) {
            $this->error('Unable to open CSV file.');

            return self::FAILURE;
        }

        try {
            return $this->processFile(
                $handle,
                $timezoneObject,
                (float) $latitude,
                (float) $longitude
            );
        } catch (Throwable $exception) {
            $this->error('Import failed: ' . $exception->getMessage());

            return self::FAILURE;
        } finally {
            fclose($handle);
        }
    }

    private function processFile(
        $handle,
        \DateTimeZone $timezone,
        float $latitude,
        float $longitude
    ): int {
        $headers = fgetcsv($handle);

        if (!is_array($headers)) {
            $this->error('CSV header is missing.');

            return self::FAILURE;
        }

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $requiredHeaders = [
            'time',
            'rain (mm)',
            'relative_humidity_2m (%)',
            'temperature_2m (°C)',
        ];

        $headerPositions = [];

        foreach ($requiredHeaders as $required) {
            $position = array_search($required, $headers, true);

            if ($position === false) {
                $this->error("Missing required CSV column: {$required}");

                return self::FAILURE;
            }

            $headerPositions[$required] = $position;
        }

        $batch = [];
        $processed = 0;
        $skipped = 0;
        $batchSize = 1000;

        $this->info('Starting weather data import...');
        $this->line('File: ' . realpath($this->argument('file') ?: base_path('tools/weather_hourly_clean.csv')));
        $this->line('Source timezone: ' . $timezone->getName());
        $this->line('Storage timezone: UTC');

        while (($row = fgetcsv($handle)) !== false) {
            if (
                count($row) !== count($headers) ||
                !isset($row[$headerPositions['time']])
            ) {
                $skipped++;
                continue;
            }

            $time = trim($row[$headerPositions['time']]);
            $rain = trim($row[$headerPositions['rain (mm)']]);
            $humidity = trim($row[$headerPositions['relative_humidity_2m (%)']]);
            $temperature = trim($row[$headerPositions['temperature_2m (°C)']]);

            if (
                $time === '' ||
                !is_numeric($rain) ||
                !is_numeric($humidity) ||
                !is_numeric($temperature)
            ) {
                $skipped++;
                continue;
            }

            try {
                $observedAt = Carbon::parse($time, $timezone)
                    ->utc()
                    ->format('Y-m-d H:i:s');
            } catch (Throwable) {
                $skipped++;
                continue;
            }

            $batch[] = [
                'observed_at' => $observedAt,
                'rainfall_mm' => (float) $rain,
                'relative_humidity_percent' => (float) $humidity,
                'temperature_celsius' => (float) $temperature,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'source' => 'open-meteo',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($batch) >= $batchSize) {
                $this->saveBatch($batch);
                $processed += count($batch);
                $batch = [];

                $this->output->write("\rProcessed: {$processed}");
            }
        }

        if ($batch !== []) {
            $this->saveBatch($batch);
            $processed += count($batch);
        }

        $this->newLine(2);
        $this->info('Weather import completed.');
        $this->line("Processed records: {$processed}");
        $this->line("Skipped records: {$skipped}");

        return self::SUCCESS;
    }

    private function saveBatch(array $batch): void
    {
        DB::table('weather_observations')->upsert(
            $batch,
            ['source', 'latitude', 'longitude', 'observed_at'],
            [
                'rainfall_mm',
                'relative_humidity_percent',
                'temperature_celsius',
                'updated_at',
            ]
        );
    }
}
