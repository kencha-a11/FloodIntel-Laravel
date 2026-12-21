<?php

namespace App\Services\Sitrep;

use Illuminate\Validation\ValidationException;

class SitrepRowSyncService
{
    public function sync(
        $relation,
        array $rows,
        array $fields,
        bool $deleteMissing = false
    ): void {
        $existing = $relation->lockForUpdate()->get()->keyBy('id');

        foreach ($rows as $row) {
            $id = $row['id'] ?? null;
            $data = collect($row)->only($fields)->all();

            if ($id) {
                $record = $existing->get($id);

                if (!$record) {
                    throw ValidationException::withMessages([
                        'rows' => 'A submitted record does not belong to this SitRep.',
                    ]);
                }

                $record->update($data);
            } else {
                $relation->create($data);
            }
        }

        // Only delete omitted records when the caller explicitly
        // requests full replacement of the section.
        if ($deleteMissing) {
            $submittedIds = collect($rows)
                ->pluck('id')
                ->filter()
                ->map(fn($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            if (empty($submittedIds)) {
                $relation->delete();
            } else {
                $relation->whereNotIn('id', $submittedIds)->delete();
            }
        }
    }
}