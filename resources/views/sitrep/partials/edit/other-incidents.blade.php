{{-- IX. OTHER INCIDENTS --}}
<section class="fi-card sitrep-edit-card">
    <h3>IX. Other Incidents</h3>

    <input type="hidden" name="incidents_present" value="1">

    @php
        $incidentRows = old('incidents_present')
            ? (array) old('incidents', [])
            : $sitrep->incidents->map(fn($row) => [
                'id' => $row->id,
                'incident' => $row->incident,
                'status' => $row->status,
                'remarks' => $row->remarks,
            ])->values()->all();
        $incidentNext = count($incidentRows) ? max(array_map('intval', array_keys($incidentRows))) + 1 : 0;
    @endphp

    <div id="incident-rows" data-next-index="{{ $incidentNext }}">
        @foreach ($incidentRows as $i => $row)
            <div class="fi-card incident-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="incidents[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Incident</label>
                        <input name="incidents[{{ $i }}][incident]" class="fi-input" required
                            value="{{ $row['incident'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field">
                        <label>Status</label>
                        <input name="incidents[{{ $i }}][status]" class="fi-input" value="{{ $row['status'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="incidents[{{ $i }}][remarks]" class="fi-input">{{ $row['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.incident-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addIncidentRow()">+ Add Incident</button>
</section>
