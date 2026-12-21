
{{-- VI. CASUALTIES --}}
<section class="fi-card sitrep-edit-card">
    <h3>VI. Casualties</h3>

    <input type="hidden" name="casualties_present" value="1">

    @php
        $casualtyRows = old('casualties_present')
            ? (array) old('casualties', [])
            : $sitrep->casualties->map(fn($row) => [
                'id' => $row->id,
                'barangay' => $row->barangay,
                'name' => $row->name,
                'gender' => $row->gender,
                'age' => $row->age,
                'address' => $row->address,
                'cause_date_remark' => $row->cause_date_remark,
            ])->values()->all();

        $casualtyNext = count($casualtyRows)
            ? max(array_map('intval', array_keys($casualtyRows))) + 1
            : 0;

        $casualtyFields = [
            'barangay' => 'Barangay',
            'name' => 'Name',
            'gender' => 'Gender',
            'age' => 'Age',
            'address' => 'Address',
            'cause_date_remark' => 'Cause / Date / Remarks',
        ];
    @endphp

    <div id="casualty-rows" data-next-index="{{ $casualtyNext }}">
        @foreach ($casualtyRows as $i => $row)
            <div class="fi-card casualty-row" style="padding:16px;margin:15px 0;">
                <input type="hidden"
                    name="casualties[{{ $i }}][id]"
                    value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    @foreach ($casualtyFields as $field => $label)
                        <div class="sitrep-edit-field">
                            <label>{{ $label }}</label>

                            @if ($field === 'cause_date_remark')
                                <textarea
                                    name="casualties[{{ $i }}][{{ $field }}]"
                                    class="fi-input"
                                    rows="2">{{ $row[$field] ?? '' }}</textarea>

                            @elseif ($field === 'gender')
                                <select
                                    name="casualties[{{ $i }}][gender]"
                                    class="fi-input">
                                    <option value="">Select Gender</option>
                                    <option value="Male" @selected(($row[$field] ?? '') === 'Male')>Male</option>
                                    <option value="Female" @selected(($row[$field] ?? '') === 'Female')>Female</option>
                                    <option value="Other" @selected(($row[$field] ?? '') === 'Other')>Other</option>
                                </select>

                            @else
                                <input
                                    type="{{ $field === 'age' ? 'number' : 'text' }}"
                                    name="casualties[{{ $i }}][{{ $field }}]"
                                    class="fi-input"
                                    {{ $field === 'name' ? 'required' : '' }}
                                    {{ $field === 'age' ? 'min=0 max=150' : '' }}
                                    value="{{ $row[$field] ?? '' }}">
                            @endif
                        </div>
                    @endforeach
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.casualty-row').remove()">
                    Remove Entry
                </button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary"
        onclick="addCasualtyRow()">
        + Add Casualty
    </button>
</section>
