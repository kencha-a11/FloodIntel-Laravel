<p style="margin:0 0 8pt 0;text-align:center;font-weight:bold;">
    XII. PHOTOGRAPHIC ATTACHMENTS
</p>

@if ($sitrep->photos->isNotEmpty())
    <div style="width:100%;">
        @foreach ($sitrep->photos as $photo)
            @php
                $photoData = $photo->data_uri;
            @endphp

            @if ($photoData)
                <div style="margin-bottom:15px;text-align:center;">
                    <img src="{{ $photoData }}" style="max-width:100%;max-height:450px;">

                    @if ($photo->caption)
                        <p style="font-size:10pt;margin-top:4px;">
                            {{ $photo->caption }}
                        </p>
                    @endif
                </div>
            @endif
        @endforeach
    </div>
@else
    <p style="text-align:center;">No municipal SitRep photographs attached.</p>
@endif
