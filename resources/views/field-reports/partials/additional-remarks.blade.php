<div class="section">
    <h2>Additional Remarks</h2>

    <div class="form-group">
        <label for="remarks">
            Additional Remarks
        </label>

        <textarea id="remarks" name="remarks" rows="4" maxlength="2000"
            placeholder="Enter additional observations, clarifications, or information relevant to this report...">{{ old('remarks') }}</textarea>

        @error('remarks')
            <small class="error">{{ $message }}</small>
        @enderror

        <small class="help-text">
            Provide additional information that may help BDRRMO
            verify and understand the submitted report.
            Maximum 2,000 characters.
        </small>
    </div>
</div>
