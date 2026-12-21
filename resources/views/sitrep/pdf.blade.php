<!DOCTYPE html>
<html lang="en-PH">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SITREP {{ $sitrep->report_no }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Questrial&display=swap">
    @include('sitrep.pdf.styles')
</head><body>
    @if(!empty($preview))
        <div class="no-print"
            style="text-align:center;padding:10px;background:#f0f0f0;margin-bottom:12px;font-family:sans-serif;">
            <a href="{{ route('sitreps.pdf.download', $sitrep) }}" style="margin:0 8px;">Download PDF</a>
            <a href="{{ route('sitreps.doc', $sitrep) }}" style="margin:0 8px;">Download DOC</a>
        </div>
    @endif
    <section class="sheet">
        @include('sitrep.pdf.header')
        @include('sitrep.pdf.general-information')
        @include('sitrep.pdf.situation-overview')
        @include('sitrep.pdf.flood-monitoring')
        @include('sitrep.pdf.lifelines')
    </section>
    <section class="sheet">
        @include('sitrep.pdf.lifelines-water')
        @include('sitrep.pdf.evacuation')
        @include('sitrep.pdf.affected-population')
        @include('sitrep.pdf.casualties')
        @include('sitrep.pdf.damaged-houses')
        @include('sitrep.pdf.cost-of-damages')
    </section>
    <section class="sheet">
        @include('sitrep.pdf.other-incidents')
        @include('sitrep.pdf.assistance')
        @include('sitrep.pdf.actions-taken')
        @include('sitrep.pdf.signature')
    </section>
    <section class="sheet wide">
        @include('sitrep.pdf.attachments')
    </section>
</body>

</html>
