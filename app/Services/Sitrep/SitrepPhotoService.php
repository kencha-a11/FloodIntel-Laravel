<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SitrepPhotoService
{
    public function copy(Sitrep $sitrep, iterable $reports): array
    {
        $copiedFiles = [];
        $sortOrder = 0;

        foreach ($reports as $report) {
            foreach ($report->photos as $photo) {
                $sourcePath = $photo->file_path;
                $sourceDisk = Storage::disk($photo->disk ?: 'public');

                if (!$sourcePath || !$sourceDisk->exists($sourcePath)) {
                    continue;
                }

                $destination = 'sitreps/' . $sitrep->id
                    . '/field-report-' . $report->id
                    . '-' . $sortOrder . '-' . basename($sourcePath);

                $stream = $sourceDisk->readStream($sourcePath);

                if (!is_resource($stream)) {
                    throw new RuntimeException("Unable to read photo from field report #{$report->id}.");
                }

                try {
                    $copied = Storage::disk('supabase')->writeStream($destination, $stream);
                } finally {
                    fclose($stream);
                }

                if (!$copied) {
                    throw new RuntimeException("Unable to copy photo from field report #{$report->id}.");
                }

                $copiedFiles[] = $destination;

                $sitrep->photos()->create([
                    'path' => $destination,
                    'disk' => 'supabase',
                    'caption' => 'Field Report #' . $report->id . ' - ' . ($report->barangay ?: 'Unspecified'),
                    'sort_order' => $sortOrder,
                ]);

                $sortOrder++;
            }
        }

        return $copiedFiles;
    }

    public function deleteCopiedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            Storage::disk('supabase')->delete($path);
        }
    }
}
