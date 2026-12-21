<?php

namespace App\Http\Requests\FieldReports;

use App\Models\Location;
use App\Models\ReportType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFieldReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->role === 'field_reporter';
    }

    public function rules(): array
    {
        $rules = [
            'client_uuid' => [
                'required',
                'uuid',
                Rule::unique('field_reports', 'client_uuid')
                    ->ignore($this->route('fieldReport')?->id),
            ],

            'report_type_id' => [
                'required',
                Rule::exists('report_types', 'id')
                    ->where('is_active', true),
            ],

            'barangay' => [
                'nullable',
                'string',
                Rule::exists('locations', 'barangay')
                    ->where('municipality', 'Apalit')
                    ->where('province', 'Pampanga')
                    ->where('is_active', true),
            ],

            'location_name' => ['nullable', 'string', 'max:255'],
            'location_description' => ['nullable', 'string', 'max:2000'],

            'general_area' => ['required', 'string', 'max:255'],

            'latitude' => [
                'nullable',
                'required_with:longitude',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'required_with:latitude',
                'numeric',
                'between:-180,180',
            ],

            'gps_accuracy_m' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100000',
            ],

            'observed_at' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:2000'],

            'photos' => ['nullable', 'array', 'max:10'],

            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'field_values' => ['nullable', 'array'],
        ];

        $reportType = ReportType::query()
            ->where('is_active', true)
            ->with([
                'fields' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->find($this->input('report_type_id'));

        if (!$reportType) {
            return $rules;
        }

        $hasRequiredFields = $reportType->fields
            ->contains(fn($field) => $field->is_required);

        if ($hasRequiredFields) {
            $rules['field_values'] = ['required', 'array'];
        }

        foreach ($reportType->fields as $field) {
            $rules['field_values.' . $field->field_key] =
                $this->getFieldRules($field);
        }

        if ($reportType->slug === 'flood-situation-report') {
            $rules['photos'] = [
                'required',
                'array',
                'min:1',
                'max:10',
            ];

            $rules['latitude'] = [
                'required',
                'numeric',
                'between:-90,90',
            ];

            $rules['longitude'] = [
                'required',
                'numeric',
                'between:-180,180',
            ];

            $rules['field_values.situation_description'] = [
                'required',
                'string',
                'min:10',
                'max:2000',
            ];
        }

        return $rules;
    }

    /**
     * Build validation rules from the database field definition.
     */
    private function getFieldRules($field): array
    {
        $rules = [];

        $configuredRules = $field->validation_rules;

        if (is_string($configuredRules)) {
            $configuredRules = json_decode($configuredRules, true);
        }

        if (is_array($configuredRules)) {
            $rules = $configuredRules;
        }

        // Required status must always follow the database definition.
        $rules = array_filter($rules, function ($rule) {
            return !in_array($rule, [
                'required',
                'nullable',
                'sometimes',
            ], true);
        });

        $rules = array_values($rules);

        array_unshift(
            $rules,
            $field->is_required ? 'required' : 'nullable'
        );

        switch ($field->input_type) {
            case 'number':
                $rules[] = 'numeric';
                $rules[] = 'min:0';
                break;

            case 'textarea':
                $rules[] = 'string';
                $rules[] = 'max:2000';
                break;

            case 'text':
                $rules[] = 'string';
                $rules[] = 'max:255';
                break;

            case 'datetime-local':
                $rules[] = 'date';
                break;

            case 'date':
                $rules[] = 'date_format:Y-m-d';
                break;

            case 'time':
                $rules[] = 'date_format:H:i';
                break;

            case 'email':
                $rules[] = 'email';
                $rules[] = 'max:255';
                break;

            case 'tel':
                $rules[] = 'string';
                $rules[] = 'max:30';
                break;

            case 'select':
                $rules[] = 'string';

                $options = $field->options;

                if (is_string($options)) {
                    $options = json_decode($options, true);
                }

                if (is_array($options) && !empty($options)) {
                    $rules[] = Rule::in($options);
                }

                break;

            case 'checkbox':
                $rules[] = 'boolean';
                break;
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();

            /*
             * Verify the reporter's assigned barangay.
             */
            if ($user && $user->role === 'field_reporter') {
                if (!filled($user->barangay)) {
                    $validator->errors()->add(
                        'barangay_assignment',
                        'Your account has no assigned barangay. Contact your BDRRMO officer.'
                    );
                } else {
                    $assignmentExists = Location::query()
                        ->where('barangay', $user->barangay)
                        ->where('municipality', 'Apalit')
                        ->where('province', 'Pampanga')
                        ->where('is_active', true)
                        ->exists();

                    if (!$assignmentExists) {
                        $validator->errors()->add(
                            'barangay_assignment',
                            'Your assigned barangay is invalid or inactive. Contact your BDRRMO officer.'
                        );
                    }
                }
            }

            /*
             * Verify that the selected report type is active.
             */
            $reportType = ReportType::query()
                ->where('is_active', true)
                ->with([
                    'fields' => function ($query) {
                        $query->where('is_active', true);
                    },
                ])
                ->find($this->input('report_type_id'));

            if (!$reportType) {
                return;
            }

            /*
             * Reject field keys that are not defined for this
             * report type.
             */
            $allowedKeys = $reportType->fields
                ->pluck('field_key')
                ->all();

            $submittedValues = $this->input('field_values', []);

            if (!is_array($submittedValues)) {
                return;
            }

            $unknownKeys = array_diff(
                array_keys($submittedValues),
                $allowedKeys
            );

            if (!empty($unknownKeys)) {
                $validator->errors()->add(
                    'field_values',
                    'The submitted form contains invalid fields.'
                );
            }
        });
    }
}