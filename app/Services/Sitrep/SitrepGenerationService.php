<?php

namespace App\Services\Sitrep;

use App\Models\BdrrmoSitrep;
use App\Models\Sitrep;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class SitrepGenerationService
{
    public function __construct(
        private FieldReportMapper $fieldReportMapper,
        private SitrepPhotoService $photoService,
    ) {
    }

    public function generate(array $data): Sitrep
    {
        $copiedFiles = [];

        try {
            return DB::transaction(function () use ($data, &$copiedFiles) {
                $selectedIds = collect($data['bdrrmo_sitrep_ids'] ?? [])
                    ->unique()
                    ->values();

                if ($selectedIds->isEmpty()) {
                    throw new RuntimeException('Please select at least one approved barangay SitRep.');
                }

                $barangaySitreps = BdrrmoSitrep::query()
                    ->whereIn('id', $selectedIds)
                    ->where('status', 'approved')
                    ->with([
                        'fieldReports.reportType',
                        'fieldReports.photos',
                        'fieldReports.values.reportField',
                    ])
                    ->lockForUpdate()
                    ->get();

                if ($barangaySitreps->count() !== $selectedIds->count()) {
                    throw new RuntimeException('One or more selected barangay SitReps are no longer approved or do not exist.');
                }

                $reports = $barangaySitreps
                    ->flatMap(fn($barangaySitrep) => $barangaySitrep->fieldReports)
                    ->unique('id')
                    ->sortBy('id')
                    ->values();

                if ($reports->isEmpty()) {
                    throw new RuntimeException('The selected approved barangay SitReps contain no field reports.');
                }

                $sitrep = Sitrep::create([
                    'report_no' => Sitrep::generateReportNo(),

                    'addressee' => $data['addressee'] ?? 'CHAIRPERSON, MDRRMC',
                    'thru' => $data['thru'] ?? 'GLENN J. DANTING',
                    'from_name' => $data['from_name'] ?? 'CESAR M. CARLOS',
                    'from_title' => $data['from_title'] ?? null,

                    'subject' => $data['subject'],
                    'as_of' => $data['as_of'] ?? $data['end_at'],
                    'status' => 'draft',
                ]);

                $sitrep->bdrrmoSitreps()->attach($barangaySitreps->pluck('id')->all());
                $sitrep->fieldReports()->attach($reports->pluck('id')->all());

                foreach ($reports as $report) {
                    $this->fieldReportMapper->map($sitrep, $report);
                }

                $copiedFiles = $this->photoService->copy($sitrep, $reports);

                return $sitrep;
            });
        } catch (Throwable $exception) {
            $this->photoService->deleteCopiedFiles($copiedFiles);
            throw $exception;
        }
    }
}
