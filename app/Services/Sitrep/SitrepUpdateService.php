<?php
namespace App\Services\Sitrep;

use App\Models\Sitrep;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class SitrepUpdateService
{
    public function __construct(private SitrepRowSyncService $sync)
    {
    }

    public function update(Sitrep $sitrep, array $data, array $files): void
    {
        $data['as_of'] = !empty($data['as_of']) ? Carbon::parse($data['as_of'])->format('Y-m-d H:i:s') : null;
        $remove = collect($data['remove_photos'] ?? [])->map(fn($id) => (int) $id)->values()->all();

        if ($remove && $sitrep->photos()->whereIn('id', $remove)->count() !== count(array_unique($remove))) {
            throw ValidationException::withMessages(['remove_photos' => 'One or more selected photographs do not belong to this SitRep.']);
        }

        $uploaded = [];
        $removed = [];
        try {
            foreach ($files as $index => $file) {
                if (!$file || !$file->isValid())
                    continue;
                $path = $file->store('sitreps/' . $sitrep->id, 'supabase');
                if (!$path)
                    throw new \RuntimeException('Unable to upload a SitRep photograph.');
                $uploaded[] = ['path' => $path, 'caption' => $data['new_photo_caption'] ?? null, 'sort_order' => $index];
            }

            DB::transaction(function () use ($sitrep, $data, $remove, $uploaded, &$removed) {
                $sitrep->update(array_intersect_key($data, array_flip(['addressee', 'thru', 'from_name', 'from_title', 'subject', 'as_of', 'weather_condition', 'weather_source', 'flood_source', 'station_source'])) + ['updated_by' => auth()->id()]);
                $sections = [
                    'floods_present' => ['floods', ['barangay', 'depth', 'remarks']],
                    'stations_present' => [
                        'stations',
                        [
                            'station',
                            'water_level',
                            'alert_level',
                            'alarm_level',
                            'critical_level',
                            'observations',
                        ],
                    ],
                    'lifelines_present' => ['lifelines',
                        [
                            'category',
                            'name',
                            'status',
                            'interrupted_at',
                            'restored_at',
                            'remarks',
                        ],],
                    'evacuations_present' => ['evacuations', ['barangay', 'no_barangays', 'families', 'persons', 'centers', 'evacuation_date', 'remarks']],
                    'populations_present' => ['populations', ['barangay', 'centers', 'inside_families', 'inside_persons', 'outside_families', 'outside_persons', 'households', 'affected_families', 'affected_individuals', 'children_count', 'senior_citizens_count', 'pwd_count', 'bedridden_count', 'remarks']],
                    'casualties_present' => ['casualties', ['barangay', 'name', 'gender', 'age', 'address', 'cause_date_remark']],
                    'houses_present' => ['houses', ['barangay', 'partially_damaged', 'totally_damaged']],
                    'damage_costs_present' => ['damageCosts', ['category', 'amount', 'remarks']],
                    'incidents_present' => ['incidents', ['incident', 'status', 'remarks']],
                    'assistances_present' => ['assistances', ['agency', 'kind_of_assistance', 'remarks']],
                    'actions_present' => ['actions', ['description', 'sort_order']],
                ];
                foreach ($sections as $flag => [$relation, $fields]) {
                    if (!isset($data[$flag]))
                        continue;
                    $rows = $data[$relation] ?? [];
                    if ($relation === 'actions')
                        $rows = collect($rows)->values()->map(function ($r, $i) {
                            $r['sort_order'] = $r['sort_order'] ?? $i;
                            return $r; })->all();
                    $this->sync->sync($sitrep->{$relation}(), $rows, $fields);
                }

                foreach (($data['photo_captions']['existing'] ?? []) as $id => $caption) {
                    $sitrep->photos()->whereKey($id)->whereNotIn('id', $remove)->update(['caption' => $caption]);
                }
                if ($remove)
                    foreach ($sitrep->photos()->whereIn('id', $remove)->lockForUpdate()->get() as $photo) {
                        $removed[] = ['disk' => $photo->disk ?: 'public', 'path' => $photo->path];
                        $photo->delete();
                    }
                $sort = (int) $sitrep->photos()->max('sort_order') + 1;
                foreach ($uploaded as $photo)
                    $sitrep->photos()->create(['path' => $photo['path'], 'disk' => 'supabase', 'caption' => $photo['caption'], 'sort_order' => $sort++]);
            });

            foreach ($removed as $photo)
                Storage::disk($photo['disk'])->delete($photo['path']);
        } catch (Throwable $e) {
            foreach ($uploaded as $photo)
                Storage::disk('supabase')->delete($photo['path']);
            throw $e;
        }
    }
}
