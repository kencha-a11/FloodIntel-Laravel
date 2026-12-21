<div class="section">
    <h2>Photographic Evidence</h2>

    <p>
        Attach photographs that support the reported incident,
        monitoring activity, assessment, or response operation.
    </p>

    <div class="form-group">
        <label for="photos">
            Upload Photos
        </label>

        <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>

        <small class="help-text">
            You may upload up to 10 images.
            Maximum file size is 10 MB per image.
            Accepted formats: JPG, PNG, and WEBP.
        </small>

        @error('photos')
            <small class="error">{{ $message }}</small>
        @enderror

        @error('photos.*')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    <div id="photoPreview" class="photo-preview" hidden></div>

    <p id="photoUploadStatus" class="location-status" aria-live="polite"></p>
</div>
