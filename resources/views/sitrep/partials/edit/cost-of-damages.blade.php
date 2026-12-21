{{-- VIII. COST OF DAMAGES --}}
<section class="fi-card sitrep-edit-card">
    <h3>VIII. Cost of Damages</h3>

    <input type="hidden" name="damage_costs_present" value="1">

    @php
        $damageRows = old('damage_costs_present')
            ? (array) old('damage_costs', [])
            : $sitrep->damageCosts->map(fn($row) => [
                'id' => $row->id,
                'category' => $row->category,
                'amount' => $row->amount,
                'remarks' => $row->remarks,
            ])->values()->all();
        $damageNext = count($damageRows) ? max(array_map('intval', array_keys($damageRows))) + 1 : 0;
    @endphp

    <div id="damage-rows" data-next-index="{{ $damageNext }}">
        @foreach ($damageRows as $i => $row)
            <div class="fi-card damage-row" style="padding:16px;margin:15px 0;">
                <input type="hidden" name="damage_costs[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field">
                        <label>Damage Category</label>
                        <input name="damage_costs[{{ $i }}][category]" class="fi-input" required
                            value="{{ $row['category'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field">
                        <label>Estimated Amount (₱)</label>
                        <input type="number" min="0" step="0.01" name="damage_costs[{{ $i }}][amount]" class="fi-input"
                            required value="{{ $row['amount'] ?? '' }}">
                    </div>
                    <div class="sitrep-edit-field full-width">
                        <label>Remarks</label>
                        <textarea name="damage_costs[{{ $i }}][remarks]" class="fi-input">{{ $row['remarks'] ?? '' }}</textarea>
                    </div>
                </div>

                <button type="button" class="fi-button fi-button-secondary"
                    onclick="this.closest('.damage-row').remove()">Remove Entry</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="fi-button fi-button-secondary" onclick="addDamageRow()">+ Add Damage Cost</button>
</section>
