<?php

namespace App\Services\FieldReports;

use App\Models\FieldReport;
use App\Models\FieldReportPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldReportPhotoService
{
    /**
     * Upload and record report photographs.
     *
     * @return array<int, array{disk:string,path:string}>
     */
    public function store(FieldReport $report, Request $request): array
    {
        $storedPhotos = [];

        if (!$request->hasFile('photos')) {
            return $storedPhotos;
        }

        try {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store(
                    'field-reports/' . $report->id,
                    'supabase'
                );

                if (!$path) {
                    throw new \RuntimeException(
                        'Failed to upload a photograph to Supabase Storage.'
                    );
                }

                $storedPhotos[] = [
                    'disk' => 'supabase',
                    'path' => $path,
                ];

                FieldReportPhoto::create([
                    'field_report_id' => $report->id,
                    'disk' => 'supabase',
                    'file_path' => $path,
                    'original_filename' => $photo->getClientOriginalName(),
                    'mime_type' => $photo->getMimeType(),
                    'file_size' => $photo->getSize(),
                    'latitude' => null,
                    'longitude' => null,
                    'captured_at' => null,
                    'is_primary' => $index === 0,
                ]);
            }

            return $storedPhotos;
        } catch (\Throwable $exception) {
            $this->cleanup($storedPhotos);

            throw $exception;
        }
    }

    /**
     * Delete uploaded files after a failed database transaction.
     */
    public function cleanup(array $storedPhotos): void
    {
        foreach ($storedPhotos as $photo) {
            try {
                Storage::disk($photo['disk'])
                    ->delete($photo['path']);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }
    }
}