<section class="fi-card sitrep-edit-card">
    <h3>I. Situation Overview</h3>

    <div class="sitrep-edit-grid">
        <div class="sitrep-edit-field full-width">
            <label for="weather_condition">Weather Condition</label>
            <textarea id="weather_condition" name="weather_condition" class="fi-input" rows="5"
               >{{ old('weather_condition', $sitrep->weather_condition) }}</textarea>
        </div>

        <div class="sitrep-edit-field full-width">
            <label for="weather_source">Weather Information Source</label>
            <input type="text" id="weather_source" name="weather_source" class="fi-input" maxlength="255"
                value="{{ old('weather_source', $sitrep->weather_source) }}">
        </div>
    </div>
</section>
