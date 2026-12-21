{{-- X. ASSISTANCE PROVIDED --}}
<section class="fi-card sitrep-edit-card">
    <h3>X. Assistance Provided</h3>

    <input type="hidden" name="assistances_present" value="1">

    @php
        $assistanceRows = old('assistances_present')
            ? (array) old('assistances', [])
            : $sitrep->assistances->map(fn($row) => [
                'id' => $row->id,
                'agency' => $row->agency,
                'kind_of_assistance' => $row->kind_of_assistance,
                'remarks' => $row->remarks,
            ])->values()->all();
        $assistanceNext = count($assistanceRows) ? max(array_map('intval', array_keys($assistanceRows))) + 1 : 0;
    @endphp

    <div id="assistance-rows" data-next-index="{{ $assistanceNext }}">
        @foreach ($assistanceRows as $i => $row)
            <div class="fi-card assistance-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="assistances[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Agency</label>
                        <input name="assistances[{{ $i }}][agency]" class="fi-input" required
                            value="{{ $row['agency'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field">
                        <label>Kind of Assistance</label>
                        <input name="assistances[{{ $i }}][kind_of_assistance]" class="fi-input" required
                            value="{{ $row['kind_of_assistance'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="assistances[{{ $i }}][remarks]" class="fi-input">{{ $row['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.assistance-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addAssistanceRow()">+ Add Assistance</button>
</section>
