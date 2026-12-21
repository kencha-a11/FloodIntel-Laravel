        <p
            style="margin:6pt 0 6pt 54pt;padding-left:18pt;text-indent:-18pt;background:#a8d08d;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:18pt;font-weight:bold">d.</span>Pre-emptive Evacuation</p>
        <table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt">
            <colgroup>
                <col style="width:85pt">
                <col style="width:62pt">
                <col style="width:54pt">
                <col style="width:67pt">
                <col style="width:72pt">
                <col style="width:146pt">
            </colgroup>
            <thead style="display:table-header-group">
                <tr>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
                            City/ Municipality/ Barangay</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
                            No. of Barangays</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
                            No. of Families and Persons</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
                            No. of Evacuation Centers</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
                            Date of Pre-emptive Evacuation</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
                            Remarks</p>
                    </td>
                </tr>
            </thead>
            <tbody>@forelse($sitrep->evacuations as $evacuation)
                <tr style="page-break-inside:avoid">
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt">
                            {!! nl2br(e($evacuation->barangay)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt">
                            {!! nl2br(e($evacuation->no_barangays)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt">
                            {{ $evacuation->families }} / {{ $evacuation->persons }}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt">
                            {!! nl2br(e($evacuation->centers)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt">
                            {{ $evacuation->evacuation_date instanceof \Carbon\CarbonInterface ? $evacuation->evacuation_date->format('m/d/Y') : $evacuation->evacuation_date }}
                        </p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt">
                            {!! nl2br(e($evacuation->remarks)) !!}</p>
                    </td>
                </tr>
            @empty
                    <tr>
                        <td colspan="6"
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
            <i>Source</i>/<i>s: {{ $sitrep->evacuation_source ?? '' }}</i></p>
