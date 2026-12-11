<?php

namespace App\Services;

use App\Models\Sitrep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SitrepSyncService
{
    public function create(array $data): Sitrep
    {
        return DB::transaction(function () use ($data) {
            $sitrep = Sitrep::create([
                ...$this->headerData($data),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            $this->syncChildren($sitrep, $data);
            return $sitrep;
        });
    }

    public function update(Sitrep $sitrep, array $data): Sitrep
    {
        return DB::transaction(function () use ($sitrep, $data) {
            $sitrep->update([
                ...$this->headerData($data),
                'updated_by' => auth()->id(),
            ]);

            $this->syncChildren($sitrep, $data, replace: true);
            return $sitrep->fresh();
        });
    }

    private function headerData(array $data): array
    {
        return collect($data)->only([
            'report_no',
            'subject',
            'as_of',
            'addressee',
            'thru',
            'from_name',
            'from_title',
            'weather_condition',
            'weather_source',
            'status',
        ])->all();
    }

    private function syncChildren(Sitrep $sitrep, array $data, bool $replace = false): void
    {
        $collections = [
            'floods' => ['barangay', 'depth', 'remarks'],
            'stations' => ['station', 'water_level', 'alert_level', 'alarm_level', 'critical_level'],
            'lifelines' => ['category', 'name', 'status', 'interrupted_at', 'restored_at', 'remarks'],
            'evacuations' => ['barangay', 'no_barangays', 'families', 'persons', 'centers', 'evacuation_date', 'remarks'],
            'populations' => [
                'barangay',
                'centers',
                'inside_families',
                'inside_persons',
                'outside_families',
                'outside_persons',
                'households',
                'affected_families',
                'affected_individuals'
            ],
            'casualties' => ['barangay', 'name', 'gender', 'age', 'address', 'cause_date_remark'],
            'houses' => ['barangay', 'partially_damaged', 'totally_damaged'],
            'damageCosts' => ['category', 'amount', 'remarks'],   // ← was 'damage_costs'
            'incidents' => ['incident', 'status', 'remarks'],
            'assistances' => ['agency', 'kind_of_assistance', 'remarks'],
            'actions' => ['description', 'sort_order'],
        ];

        foreach ($collections as $relation => $fields) {
            $rows = collect($data[$relation] ?? [])
                ->filter(fn($row) => collect($row)->filter(fn($v) => $v !== null && $v !== '')->isNotEmpty())
                ->map(fn($row) => collect($row)->only($fields)->all())
                ->values();

            if ($replace) {
                $sitrep->{$relation}()->delete();
            }

            foreach ($rows as $i => $row) {
                if (in_array('sort_order', $fields, true)) {
                    $row['sort_order'] = $i;
                }
                $sitrep->{$relation}()->create($row);
            }
        }

        $this->syncPhotos($sitrep, $data, $replace);
    }

    private function syncPhotos(Sitrep $sitrep, array $data, bool $replace): void
    {
        if ($replace) {
            foreach ($sitrep->photos as $photo) {
                Storage::disk('public')->delete($photo->path);
            }
            $sitrep->photos()->delete();
        }

        if (empty($data['photos'])) {
            return;
        }

        foreach ($data['photos'] as $i => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $path = $file->store('sitrep-photos', 'public');
            $sitrep->photos()->create([
                'path' => $path,
                'caption' => $data['photo_captions'][$i] ?? null,
                'sort_order' => $i,
            ]);
        }
    }
}
