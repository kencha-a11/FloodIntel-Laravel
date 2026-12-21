{{-- III. STATUS OF LIFELINES --}}
<section class="fi-card sitrep-edit-card">
    <h3>III. Status of Lifelines</h3>

    <input type="hidden" name="lifelines_present" value="1">

    @php
        $lifelineRows = old('lifelines_present')
            ? (array) old('lifelines', [])
            : $sitrep->lifelines->map(fn($line) => [
                'id' => $line->id,
                'category' => $line->category,
                'name' => $line->name,
                'status' => $line->status,
                'interrupted_at' => $line->interrupted_at,
                'restored_at' => $line->restored_at,
                'remarks' => $line->remarks,
            ])->values()->all();
        $lifelineNext = count($lifelineRows) ? max(array_map('intval', array_keys($lifelineRows))) + 1 : 0;
        $lifelineCategories = [
            'road' => 'Roads and Bridges',
            'power' => 'Power Interruption',
            'comms' => 'Communications',
            'water' => 'Water Supply',
        ];
    @endphp

    <div id="lifeline-rows" data-next-index="{{ $lifelineNext }}">
        @foreach ($lifelineRows as $index => $line)
            <div class="fi-card lifeline-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="lifelines[{{ $index }}][id]" value="{{ $line['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Category</label>
                        <select name="lifelines[{{ $index }}][category]" class="fi-input" required>
                            @foreach ($lifelineCategories as $value => $label)
                                <option value="{{ $value }}" @selected(($line['category'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Name / Location</label>
                        <input type="text" name="lifelines[{{ $index }}][name]" class="fi-input" maxlength="255"
                            value="{{ $line['name'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Status</label>
                        <input type="text" name="lifelines[{{ $index }}][status]" class="fi-input" maxlength="255" required
                            value="{{ $line['status'] ?? '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Interruption Date and Time</label>
                        <input type="datetime-local" name="lifelines[{{ $index }}][interrupted_at]" class="fi-input"
                            value="{{ !empty($line['interrupted_at']) ? \Illuminate\Support\Carbon::parse($line['interrupted_at'])->format('Y-m-d\TH:i') : '' }}">
                    </div>

                    <div class="sitrep-edit-field">
                        <label>Restoration Date and Time</label>
                        <input type="datetime-local" name="lifelines[{{ $index }}][restored_at]" class="fi-input"
                            value="{{ !empty($line['restored_at']) ? \Illuminate\Support\Carbon::parse($line['restored_at'])->format('Y-m-d\TH:i') : '' }}">
                    </div>

                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="lifelines[{{ $index }}][remarks]" class="fi-input" rows="2">{{ $line['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.lifeline-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addLifelineRow()">
        + Add Lifeline Entry
    </button>
</section>
