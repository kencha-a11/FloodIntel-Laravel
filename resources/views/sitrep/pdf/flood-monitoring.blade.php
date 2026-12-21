        <p
            style="margin:8pt 0 0 18pt;padding-left:36pt;text-indent:-36pt;background:#bdd6ee;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:36pt;font-weight:bold">II.</span>EFFECTS</p>
        <p
            style="margin:0pt 0 6pt 54pt;padding-left:18pt;text-indent:-18pt;background:#a8d08d;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:18pt;font-weight:bold">a.</span>Flooding Situation</p>
        {{-- <table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt"> --}}
        <table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt">
            <colgroup>
                <col style="width:168pt">
                <col style="width:180pt">
                <col style="width:138pt">
            </colgroup>
            <thead style="display:table-header-group">
                <tr>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            City/Municipality/Barangay</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Depth of Flooding</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Remarks</p>
                    </td>
                </tr>
            </thead>
            <tbody>@forelse($sitrep->floods as $flood)
                <tr style="page-break-inside:avoid">
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($flood->barangay)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($flood->depth)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($flood->remarks ?? '—')) !!}</p>
                    </td>
                </tr>
            @empty
                    <tr>
                        <td colspan="3"
                            style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                            <p
                                style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                                &mdash;</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <p
            style="margin:0 0 10pt 72pt;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
            <i>Source</i>/<i>s: {{ $sitrep->flood_source ?? 'MDRRMO Site Inspection & Barangay DRRM' }}</i></p>
        <p
            style="margin:6pt 0 6pt 54pt;padding-left:18pt;text-indent:-18pt;background:#a8d08d;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:18pt;font-weight:bold">b.</span>Pampanga River Basin Assessment Levels /
            Condition of Dikes and Creeks</p>
<table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt;table-layout:fixed;border-collapse:collapse;box-sizing:border-box;">
    <colgroup>
        <col style="width:78pt">
        <col style="width:88pt">
        <col style="width:78pt">
        <col style="width:68pt">
        <col style="width:68pt">
        <col style="width:94pt">
    </colgroup>

    <thead style="display:table-header-group">
        <tr>
            @foreach ([
                'Station',
                'Water Level as of ' . (optional($sitrep->as_of)->format('h:i A') ?? 'XX:XX AM/NN/PM'),
                'Alert',
                'Alarm',
                'Critical',
                'Observations',
            ] as $heading)
                <th style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:9pt;font-weight:bold;">
                        {{ $heading }}
                    </p>
                </th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @forelse($sitrep->stations as $station)
            <tr style="page-break-inside:avoid;">
                <td style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-size:9pt;text-align:center;">
                        {{ $station->station ?: 'N/A' }}
                    </p>
                </td>

                <td style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-size:9pt;text-align:center;">
                        {{ is_numeric($station->water_level) ? number_format((float) $station->water_level, 2) . ' m' : ($station->water_level ?: 'N/A') }}
                    </p>
                </td>

                <td style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-size:9pt;text-align:center;">
                        {{ is_numeric($station->alert_level) ? number_format((float) $station->alert_level, 2) . ' m' : 'N/A' }}
                    </p>
                </td>

                <td style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-size:9pt;text-align:center;">
                        {{ is_numeric($station->alarm_level) ? number_format((float) $station->alarm_level, 2) . ' m' : ($station->alarm_level ?: 'N/A') }}
                    </p>
                </td>

                <td style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-size:9pt;text-align:center;">
                        {{ is_numeric($station->critical_level) ? number_format((float) $station->critical_level, 2) . ' m' : ($station->critical_level ?: 'N/A') }}
                    </p>
                </td>

                <td style="border:0.5pt solid #000;padding:3pt;vertical-align:top;text-align:center;overflow-wrap:break-word;word-wrap:break-word;box-sizing:border-box;">
                    <p style="margin:0;line-height:1.15;font-size:9pt;text-align:center;">
                        {{ $station->observations ?: 'N/A' }}
                    </p>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="border:0.5pt solid #000;padding:4pt;text-align:center;box-sizing:border-box;">
                    <p style="margin:0;font-size:9pt;">No monitoring station data available.</p>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
        <p
            style="margin:0 0 10pt 72pt;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
            <i>Source</i>/<i>s: {{ $sitrep->station_source ?? 'Barangay DRRM Sulipan' }}</i></p>
