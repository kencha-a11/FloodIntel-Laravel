{{-- XI. ACTIONS TAKEN --}}
<section class="fi-card sitrep-edit-card">
    <h3>XI. Actions Taken</h3>

    <input type="hidden" name="actions_present" value="1">

    @php
        $actionRows = old('actions_present')
            ? (array) old('actions', [])
            : $sitrep->actions->map(fn($row) => [
                'id' => $row->id,
                'description' => $row->description,
                'sort_order' => $row->sort_order,
            ])->values()->all();
        $actionNext = count($actionRows) ? max(array_map('intval', array_keys($actionRows))) + 1 : 0;
    @endphp

    <div id="action-rows" data-next-index="{{ $actionNext }}">
        @foreach ($actionRows as $i => $row)
            <div class="fi-card action-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="actions[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field full-width">
                        <label>Action / Response Taken</label>
                        <textarea name="actions[{{ $i }}][description]" class="fi-input" rows="3"
                            required>{{ $row['description'] ?? '' }}</textarea>
                    </div>
                    <div class="sitrep-edit-field">
                        <label>Display Order</label>
                        <input type="number" min="0" name="actions[{{ $i }}][sort_order]" class="fi-input"
                            value="{{ $row['sort_order'] ?? $i }}">
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.action-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addActionRow()">+ Add Action</button>
</section>
