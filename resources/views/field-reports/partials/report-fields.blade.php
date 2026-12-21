
<div class="section">
    <h2>Report Details</h2>

    @foreach ($reportType->fields as $field)

        @php
            $fieldName = 'field_values[' . $field->field_key . ']';

            $fieldError = 'field_values.' . $field->field_key;

            $fieldId = 'field_' . $field->field_key;

            $existingValue = $existingFieldValues[$field->field_key] ?? '';
$oldValue = old($fieldError, $existingValue);

if (is_array($oldValue) || is_object($oldValue)) {
    $oldValue = json_encode($oldValue);
}

            $options = $field->options;

            if (is_string($options)) {
                $options = json_decode($options, true);
            }

            $options = is_array($options) ? $options : [];

            $hasError = $errors->has($fieldError);

            $inputType = $field->input_type ?: 'text';
        @endphp

        <div class="form-group">

            <label for="{{ $fieldId }}">
                {{ $field->label }}

                @if ($field->is_required)
                    <span class="required">*</span>
                @endif

                @if ($field->unit)
                    ({{ $field->unit }})
                @endif
            </label>

            @switch($inputType)

                @case('datetime-local')

                    <input
                        type="datetime-local"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

                @case('date')

                    <input
                        type="date"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

                @case('time')

                    <input
                        type="time"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

                @case('email')

                    <input
                        type="email"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

                @case('tel')

                    <input
                        type="tel"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

                @case('textarea')

                    <textarea
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                        @if ($field->field_key === 'situation_description')
                            minlength="10"
                            maxlength="2000"
                        @endif
                    >{{ $oldValue }}</textarea>

                    @break

                @case('checkbox')

    <input
        type="hidden"
        name="{{ $fieldName }}"
        value="0"
    >

    <label class="checkbox-label">
        <input
            type="checkbox"
            id="{{ $fieldId }}"
            name="{{ $fieldName }}"
            value="1"
            @checked((bool) $oldValue)
        >

        {{ $field->label }}
    </label>

    @break

@case('select')

                    <select
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                        <option value="">
                            -- Select an option --
                        </option>

                        @foreach ($options as $option)

                            <option
                                value="{{ $option }}"
                                @selected((string) $oldValue === (string) $option)
                            >
                                {{ $option }}
                            </option>

                        @endforeach

                    </select>

                    @break

                @case('number')

                    <input
                        type="number"
                        step="any"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

                @case('text')
                @default

                    <input
                        type="text"
                        id="{{ $fieldId }}"
                        name="{{ $fieldName }}"
                        value="{{ $oldValue }}"
                        @required($field->is_required)
                        @if($hasError) aria-invalid="true" @endif
                    >

                    @break

            @endswitch

            @error($fieldError)
                <small class="error">
                    {{ $message }}
                </small>
            @enderror

            @if ($field->field_key === 'situation_description')

                <small class="help-text">
                    Please provide at least 10 characters describing
                    the actual situation. Maximum 2,000 characters.
                </small>

            @endif

            @if ($field->field_key === 'estimated_damage_cost')

                <small class="help-text">
                    Enter the estimated monetary value in Philippine pesos.
                    Do not enter zero when the amount is unknown.
                </small>

            @endif

            @if ($field->field_key === 'persons_needing_rescue')

                <small class="help-text">
                    Record persons requiring rescue. Do not classify them
                    as injured or deceased unless confirmed.
                </small>

            @endif

        </div>

    @endforeach
</div>
