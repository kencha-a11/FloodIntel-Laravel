{{-- VII. DAMAGED HOUSES --}}
<section class="fi-card sitrep-edit-card">
    <h3>VII. Damaged Houses</h3>

    <input type="hidden" name="houses_present" value="1">

    @php
        $houseRows = old('houses_present')
            ? (array) old('houses', [])
            : $sitrep->houses->map(fn($row) => [
                'id' => $row->id,
                'barangay' => $row->barangay,
                'partially_damaged' => $row->partially_damaged,
                'totally_damaged' => $row->totally_damaged,
            ])->values()->all();
        $houseNext = count($houseRows) ? max(array_map('intval', array_keys($houseRows))) + 1 : 0;
    @endphp

    <div id="house-rows" data-next-index="{{ $houseNext }}">
        @foreach ($houseRows as $i => $row)
            <div class="fi-card house-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="houses[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Barangay</label>
                        <input name="houses[{{ $i }}][barangay]" class="fi-input" required
                            value="{{ $row['barangay'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field">
                        <label>Partially Damaged</label>
                        <input type="number" min="0" name="houses[{{ $i }}][partially_damaged]" class="fi-input"
                            value="{{ $row['partially_damaged'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field">
                        <label>Totally Damaged</label>
                        <input type="number" min="0" name="houses[{{ $i }}][totally_damaged]" class="fi-input"
                            value="{{ $row['totally_damaged'] ?? '' }}">
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.house-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addHouseRow()">+ Add House Entry</button>
</section>
