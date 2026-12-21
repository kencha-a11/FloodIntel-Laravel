{{-- XII. PHOTOGRAPHIC ATTACHMENTS --}}
<section class="fi-card sitrep-edit-card">
    <h3>XII. Photographic Attachments</h3>

    <p style="margin:0 0 15px;color:var(--fi-muted);font-size:13px;">
        Existing photographs are retained unless you explicitly select them for removal.
        New photographs will be uploaded to Supabase.
    </p>

    @if ($sitrep->photos->isNotEmpty())
        <div class="sitrep-photo-grid">
            @foreach ($sitrep->photos as $photo)
                <div class="sitrep-photo-card">
                    <img src="{{ $photo->url }}" alt="Municipal SitRep attachment" loading="lazy"
                        style="width:100%;height:180px;object-fit:cover;border-radius:8px;">

                    <label style="display:block;margin-top:8px;">
                        <span style="font-size:13px;">Caption</span>
                        <input type="text" name="photo_captions[existing][{{ $photo->id }}]"
                            value="{{ old('photo_captions.existing.' . $photo->id, $photo->caption) }}" maxlength="255"
                            class="form-control">
                    </label>

                    <label style="display:flex;align-items:center;gap:8px;margin-top:8px;">
                        <input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}" {{ in_array($photo->id, old('remove_photos', [])) ? 'checked' : '' }}>
                        <span style="font-size:13px;color:#b91c1c;">
                            Remove this photograph
                        </span>
                    </label>
                </div>
            @endforeach
        </div>
    @else
        <p style="color:var(--fi-muted);font-size:13px;">
            No municipal SitRep photographs are attached.
        </p>
    @endif

<div style="margin-top:12px;">
    <label for="new_photo_caption">Caption for new photographs (optional)</label>
    <input type="text" id="new_photo_caption" name="new_photo_caption" value="{{ old('new_photo_caption') }}"
        maxlength="255" class="form-control">
</div>

    <div id="new-photo-captions" style="margin-top:15px;"></div>
</section>
