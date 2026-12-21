{{-- V. AFFECTED POPULATION --}}
<section class="fi-card sitrep-edit-card">
    <h3>V. Affected Population</h3>

    <input type="hidden" name="populations_present" value="1">

    @php
        $populationRows = old('populations_present')
            ? (array) old('populations', [])
            : $sitrep->populations->map(fn($row) => [
                'id' => $row->id,
                'barangay' => $row->barangay,
                'centers' => $row->centers,
                'inside_families' => $row->inside_families,
                'inside_persons' => $row->inside_persons,
                'outside_families' => $row->outside_families,
                'outside_persons' => $row->outside_persons,
                'households' => $row->households,
                'affected_families' => $row->affected_families,
                'affected_individuals' => $row->affected_individuals,
                'children_count' => $row->children_count,
                'senior_citizens_count' => $row->senior_citizens_count,
                'pwd_count' => $row->pwd_count,
                'bedridden_count' => $row->bedridden_count,
                'remarks' => $row->remarks,
            ])->values()->all();
        $populationNext = count($populationRows) ? max(array_map('intval', array_keys($populationRows))) + 1 : 0;
        $populationFields = [
            'barangay' => 'Barangay',
            'centers' => 'Evacuation Centers',
            'inside_families' => 'Families Inside Evacuation Centers',
            'inside_persons' => 'Persons Inside Evacuation Centers',
            'outside_families' => 'Families Outside Evacuation Centers',
            'outside_persons' => 'Persons Outside Evacuation Centers',
            'households' => 'Total Households',
            'affected_families' => 'Affected Families',
            'affected_individuals' => 'Affected Individuals',
            'children_count' => 'Children',
            'senior_citizens_count' => 'Senior Citizens',
            'pwd_count' => 'Persons with Disabilities',
            'bedridden_count' => 'Bedridden Persons',
        ];
    @endphp

    <div id="population-rows" data-next-index="{{ $populationNext }}">
        @foreach ($populationRows as $i => $row)
            <div class="fi-card population-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="populations[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    @foreach ($populationFields as $field => $label)
                        <div class="sitrep-edit-field">
                            <label>{{ $label }}</label>
                            <input type="{{ $field === 'barangay' ? 'text' : 'number' }}"
                                name="populations[{{ $i }}][{{ $field }}]"
                                class="fi-input"
                                {{ $field === 'barangay' ? 'maxlength=255 required' : 'min=0' }}
                                value="{{ $row[$field] ?? '' }}">
                        </div>
                    @endforeach

                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="populations[{{ $i }}][remarks]" class="fi-input" rows="2">{{ $row['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.population-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addPopulationRow()">
        + Add Population Entry
    </button>
</section>
