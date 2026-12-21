<section class="fi-card sitrep-edit-card">
    <h3>Report Information</h3>

    <div class="sitrep-edit-grid">
        <div class="sitrep-edit-field full-width">
            <label>Report Number</label>
            <input type="text" class="fi-input" value="{{ $sitrep->report_no }}" disabled>
            <small>Report number cannot be changed.</small>
        </div>

        <div class="sitrep-edit-field full-width">
            <label for="subject">Report Subject</label>
            <input type="text" id="subject" name="subject" class="fi-input" maxlength="500"
                value="{{ old('subject', $sitrep->subject) }}">
        </div>

        <div class="sitrep-edit-field">
            <label for="as_of">Reporting Date and Time</label>
            <input type="datetime-local" id="as_of" name="as_of" class="fi-input"
                value="{{ old('as_of', $sitrep->as_of?->format('Y-m-d\TH:i')) }}">
        </div>

        <div class="sitrep-edit-field">
            <label>Report Status</label>
            <input type="text" class="fi-input" value="{{ ucfirst($sitrep->status) }}" disabled>
        </div>

        <div class="sitrep-edit-field full-width">
            <label for="addressee">Addressee</label>
            <input type="text" id="addressee" name="addressee" class="fi-input" maxlength="255"
                value="{{ old('addressee', $sitrep->addressee) }}">
        </div>

        <div class="sitrep-edit-field">
            <label for="thru">Through</label>
            <input type="text" id="thru" name="thru" class="fi-input" maxlength="255"
                value="{{ old('thru', $sitrep->thru) }}">
        </div>

        <div class="sitrep-edit-field">
            <label for="from_name">From</label>
            <input type="text" id="from_name" name="from_name" class="fi-input" maxlength="255"
                value="{{ old('from_name', $sitrep->from_name) }}">
        </div>

        <div class="sitrep-edit-field full-width">
            <label for="from_title">Position / Designation</label>
            <input type="text" id="from_title" name="from_title" class="fi-input" maxlength="255"
                value="{{ old('from_title', $sitrep->from_title) }}">
        </div>
    </div>
</section>

