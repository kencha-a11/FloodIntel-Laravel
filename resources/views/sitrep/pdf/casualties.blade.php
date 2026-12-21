        <p
            style="margin:6pt 0 6pt 54pt;padding-left:18pt;text-indent:-18pt;background:#a8d08d;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:18pt;font-weight:bold">f.</span>Casualties (Dead / Injured)</p>
        <table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt">
            <colgroup>
                <col style="width:80pt">
                <col style="width:95pt">
                <col style="width:50pt">
                <col style="width:40pt">
                <col style="width:105pt">
                <col style="width:116pt">
            </colgroup>
            <thead style="display:table-header-group">
                <tr>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            City/ Municipality/ Barangay</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Name</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Gender</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Age</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Address</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Cause / Date / Remarks</p>
                    </td>
                </tr>
            </thead>
            <tbody>@forelse($sitrep->casualties as $casualty)
                <tr style="page-break-inside:avoid">
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($casualty->barangay)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($casualty->name)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($casualty->gender)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($casualty->age)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($casualty->address)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($casualty->cause_date_remark)) !!}</p>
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
            <i>Source</i>/<i>s: {{ $sitrep->casualty_source ?? '' }}</i></p>
