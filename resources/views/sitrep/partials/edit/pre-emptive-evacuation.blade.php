{{-- IV. PRE-EMPTIVE EVACUATION --}}
<section class="fi-card sitrep-edit-card">
    <h3>IV. Pre-emptive Evacuation</h3>

    <input type="hidden" name="evacuations_present" value="1">

    @php
        $evacuationRows = old('evacuations_present')
            ? (array) old('evacuations', [])
            : $sitrep->evacuations->map(fn($item) => [
                'id' => $item->id,
                'barangay' => $item->barangay,
                'no_barangays' => $item->no_barangays,
                'families' => $item->families,
                'persons' => $item->persons,
                'centers' => $item->centers,
                'evacuation_date' => $item->evacuation_date
                    ? \Illuminate\Support\Carbon::parse($item->evacuation_date)->format('Y-m-d')
                    : '',
                'remarks' => $item->remarks,
            ])->values()->all();
        $evacuationNext = count($evacuationRows) ? max(array_map('intval', array_keys($evacuationRows))) + 1 : 0;
    @endphp

    <div id="evacuation-rows" data-next-index="{{ $evacuationNext }}">
        @foreach ($evacuationRows as $index => $item)
            <div class="fi-card evacuation-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="evacuations[{{ $index }}][id]" value="{{ $item['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Barangay</label>
                        <input type="text" name="evacuations[{{ $index }}][barangay]" class="fi-input" maxlength="255"
                            value="{{ $item['barangay'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Number of Barangays</label>
                        <input type="number" name="evacuations[{{ $index }}][no_barangays]" class="fi-input" min="0"
                            value="{{ $item['no_barangays'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Families Evacuated</label>
                        <input type="number" name="evacuations[{{ $index }}][families]" class="fi-input" min="0"
                            value="{{ $item['families'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Persons Evacuated</label>
                        <input type="number" name="evacuations[{{ $index }}][persons]" class="fi-input" min="0"
                            value="{{ $item['persons'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Number of Evacuation Centers</label>
                        <input type="number" name="evacuations[{{ $index }}][centers]" class="fi-input" min="0"
                            value="{{ $item['centers'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Evacuation Date</label>
                        <input type="date" name="evacuations[{{ $index }}][evacuation_date]" class="fi-input"
                            value="{{ $item['evacuation_date'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="evacuations[{{ $index }}][remarks]" class="fi-input" rows="3">{{ $item['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.evacuation-row').remove()">Remove Evacuation Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addEvacuationRow()">
        + Add Evacuation Entry
    </button>
</section>
