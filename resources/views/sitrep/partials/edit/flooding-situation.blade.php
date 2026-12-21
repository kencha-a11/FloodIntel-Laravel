{{-- II. EFFECTS — FLOODING SITUATION --}}
<section class="fi-card sitrep-edit-card">
    <h3>II. Effects — Flooding Situation</h3>

    <input type="hidden" name="floods_present" value="1">

    <div class="sitrep-edit-field full-width">
        <label for="flood_source">Flood Information Source</label>
        <input type="text" id="flood_source" name="flood_source" class="fi-input" maxlength="255" required
            value="{{ old('flood_source', $sitrep->flood_source ?? 'MDRRMO Site Inspection & Barangay DRRM') }}">
    </div>

    @php
        // After a failed validation, honour what the user submitted (including "no rows").
        $floodRows = old('floods_present')
            ? (array) old('floods', [])
            : $sitrep->floods->map(fn($flood) => [
                'id' => $flood->id,
                'barangay' => $flood->barangay,
                'depth' => $flood->depth,
                'remarks' => $flood->remarks,
            ])->values()->all();
        $floodNext = count($floodRows) ? max(array_map('intval', array_keys($floodRows))) + 1 : 0;
    @endphp

    <div id="flood-rows" data-next-index="{{ $floodNext }}">
        @foreach ($floodRows as $index => $flood)
            <div class="fi-card flood-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="floods[{{ $index }}][id]" value="{{ $flood['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Barangay</label>
                        <input type="text" name="floods[{{ $index }}][barangay]" class="fi-input" required
                            value="{{ $flood['barangay'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Depth of Flooding</label>
                        <input type="text" name="floods[{{ $index }}][depth]" class="fi-input" required
                            value="{{ $flood['depth'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="floods[{{ $index }}][remarks]" class="fi-input" rows="2">{{ $flood['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.flood-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addFloodRow()">
        + Add Flood Entry
    </button>
</section>
