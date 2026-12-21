<?php

namespace App\Services\FieldReports;

use App\Models\FieldReport;
use Illuminate\Support\Facades\DB;

class FieldReportActivityService
{
    public function recordSubmission(
        FieldReport $report,
        int $userId,
        int $photoCount,
        array $riskData
    ): void {
        DB::table('field_report_updates')->insert([
            'field_report_id' => $report->id,
            'updated_by' => $userId,
            'update_type' => 'submitted',
            'previous_status' => null,
            'new_status' => 'pending',
            'remarks' => 'Report submitted for verification.',
            'metadata' => json_encode([
                'photo_count' => $photoCount,
                'flood_intel' => $riskData,
            ], JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function recordUpdate(
        FieldReport $report,
        int $userId,
        int $photoCount,
        array $riskData
    ): void {
        DB::table('field_report_updates')->insert([
            'field_report_id' => $report->id,
            'updated_by' => $userId,
            'update_type' => 'updated',
            'previous_status' => $report->status,
            'new_status' => $report->status,
            'remarks' => 'Field report updated by its reporter.',
            'metadata' => json_encode([
                'photo_count' => $photoCount,
                'flood_intel' => $riskData,
            ], JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
