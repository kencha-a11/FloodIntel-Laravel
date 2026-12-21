<?php
namespace App\Http\Requests\Sitreps;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSitrepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $actions = $this->input('actions');
        if (!is_array($actions))
            return;
        foreach ($actions as $index => &$action) {
            if (!is_array($action))
                continue;
            $value = $action['sort_order'] ?? null;
            $action['sort_order'] = ($value !== null && $value !== '' && is_numeric($value)) ? (int) $value : $index;
        }
        unset($action);
        $this->merge(['actions' => $actions]);
    }

    public function rules(): array
    {
        $row = fn(array $fields, array $rules = []) => collect($fields)->mapWithKeys(fn($field) => ["{$field}" => $rules[$field] ?? ['nullable', 'string']])->all();
        return [
            'addressee' => ['nullable', 'string', 'max:255'],
            'thru' => ['nullable', 'string', 'max:255'],
            'from_name' => ['nullable', 'string', 'max:255'],
            'from_title' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:500'],
            'as_of' => ['nullable', 'date'],
            'weather_condition' => ['nullable', 'string', 'max:255'],
            'weather_source' => ['nullable', 'string', 'max:255'],
            'flood_source' => ['nullable', 'string', 'max:255'],
            'station_source' => ['nullable', 'string', 'max:255'],
            'floods_present' => ['nullable', 'accepted'],
            'floods' => ['nullable', 'array'],
            'floods.*.id' => ['nullable', 'integer'],
            'floods.*.barangay' => ['nullable', 'string', 'max:255'],
            'floods.*.depth' => ['nullable', 'string', 'max:255'],
            'floods.*.remarks' => ['nullable', 'string', 'max:255'],
            'stations_present' => ['nullable', 'accepted'],
            'stations' => ['nullable', 'array'],
            'stations.*.id' => ['nullable', 'integer'],
            'stations.*.station' => ['nullable', 'string', 'max:255'],
            'stations.*.water_level' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'stations.*.alert_level' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'stations.*.alarm_level' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'stations.*.critical_level' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'lifelines_present' => ['nullable', 'accepted'],
            'lifelines' => ['nullable', 'array'],
            'lifelines.*.id' => ['nullable', 'integer'],
            'lifelines.*.category' => ['nullable', 'in:road,power,comms,water'],
            'lifelines.*.name' => ['nullable', 'string', 'max:255'],
            'lifelines.*.status' => ['nullable', 'string', 'max:255'],
            'lifelines.*.interrupted_at' => ['nullable', 'date'],
            'lifelines.*.restored_at' => ['nullable', 'date'],
            'lifelines.*.remarks' => ['nullable', 'string'],
            'evacuations_present' => ['nullable', 'accepted'],
            'evacuations' => ['sometimes', 'array'],
            'evacuations.*.id' => ['nullable', 'integer'],
            'evacuations.*.barangay' => ['nullable', 'string', 'max:255'],
            'evacuations.*.no_barangays' => ['nullable', 'integer', 'min:0'],
            'evacuations.*.families' => ['nullable', 'integer', 'min:0'],
            'evacuations.*.persons' => ['nullable', 'integer', 'min:0'],
            'evacuations.*.centers' => ['nullable', 'integer', 'min:0'],
            'evacuations.*.evacuation_date' => ['nullable', 'date'],
            'evacuations.*.remarks' => ['nullable', 'string'],
            'populations_present' => ['sometimes', 'accepted'],
            'populations' => ['sometimes', 'array'],
            'populations.*.id' => ['nullable', 'integer'],
            'populations.*.barangay' => ['nullable', 'string', 'max:255'],
            'populations.*.centers' => ['nullable', 'integer', 'min:0'],
            'populations.*.inside_families' => ['nullable', 'integer', 'min:0'],
            'populations.*.inside_persons' => ['nullable', 'integer', 'min:0'],
            'populations.*.outside_families' => ['nullable', 'integer', 'min:0'],
            'populations.*.outside_persons' => ['nullable', 'integer', 'min:0'],
            'populations.*.households' => ['nullable', 'integer', 'min:0'],
            'populations.*.affected_families' => ['nullable', 'integer', 'min:0'],
            'populations.*.affected_individuals' => ['nullable', 'integer', 'min:0'],
            'populations.*.children_count' => ['nullable', 'integer', 'min:0'],
            'populations.*.senior_citizens_count' => ['nullable', 'integer', 'min:0'],
            'populations.*.pwd_count' => ['nullable', 'integer', 'min:0'],
            'populations.*.bedridden_count' => ['nullable', 'integer', 'min:0'],
            'populations.*.remarks' => ['nullable', 'string'],
            'casualties_present' => ['sometimes', 'accepted'],
            'casualties' => ['sometimes', 'array'],
            'casualties.*.id' => ['nullable', 'integer'],
            'casualties.*.barangay' => ['nullable', 'string', 'max:255'],
            'casualties.*.name' => ['nullable', 'string', 'max:255'],
            'casualties.*.gender' => ['nullable', 'in:Male,Female,Other'],
            'casualties.*.age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'casualties.*.address' => ['nullable', 'string', 'max:255'],
            'casualties.*.cause_date_remark' => ['nullable', 'string'],
            'houses_present' => ['sometimes', 'accepted'],
            'houses' => ['sometimes', 'array'],
            'houses.*.id' => ['nullable', 'integer'],
            'houses.*.barangay' => ['nullable', 'string', 'max:255'],
            'houses.*.partially_damaged' => ['nullable', 'integer', 'min:0'],
            'houses.*.totally_damaged' => ['nullable', 'integer', 'min:0'],
            'damage_costs_present' => ['sometimes', 'accepted'],
            'damage_costs' => ['sometimes', 'array'],
            'damage_costs.*.id' => ['nullable', 'integer'],
            'damage_costs.*.category' => ['nullable', 'string', 'max:255'],
            'damage_costs.*.amount' => ['nullable', 'numeric', 'min:0'],
            'damage_costs.*.remarks' => ['nullable', 'string'],
            'incidents_present' => ['nullable', 'accepted'],
            'incidents' => ['nullable', 'array'],
            'incidents.*.id' => ['nullable', 'integer'],
            'incidents.*.incident' => ['nullable', 'string', 'max:255'],
            'incidents.*.status' => ['nullable', 'string', 'max:255'],
            'incidents.*.remarks' => ['nullable', 'string'],
            'assistances_present' => ['nullable', 'accepted'],
            'assistances' => ['nullable', 'array'],
            'assistances.*.id' => ['nullable', 'integer'],
            'assistances.*.agency' => ['nullable', 'string', 'max:255'],
            'assistances.*.kind_of_assistance' => ['nullable', 'string'],
            'assistances.*.remarks' => ['nullable', 'string'],
            'actions_present' => ['nullable', 'accepted'],
            'actions' => ['nullable', 'array'],
            'actions.*.id' => ['nullable', 'integer'],
            'actions.*.description' => ['nullable', 'string'],
            'actions.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'photos' => ['sometimes', 'array', 'max:20'],
            'photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_photos' => ['sometimes', 'array'],
            'remove_photos.*' => ['integer', 'distinct'],
            'photo_captions' => ['sometimes', 'array'],
            'photo_captions.existing' => ['sometimes', 'array'],
            'photo_captions.existing.*' => ['nullable', 'string', 'max:255'],
            'new_photo_caption' => ['nullable', 'string', 'max:255'],
        ];
    }
}