        <p
            style="margin:6pt 0 6pt 99pt;padding-left:18pt;text-indent:-18pt;background:#c5e0b3;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:18pt;font-weight:bold">iv.</span>Water Supply</p>
        <table style="width:450pt;margin-left:89.75pt;margin-bottom:6pt">
            <colgroup>
                <col style="width:135pt">
                <col style="width:110pt">
                <col style="width:100pt">
                <col style="width:105pt">
            </colgroup>
            <thead style="display:table-header-group">
                <tr>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Affected City/Municipality/ Barangay</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Date and Time of Interruption</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Date and Time Restored</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Remarks</p>
                    </td>
                </tr>
            </thead>
            <tbody>@forelse($sitrep->lifelines->where('category', 'water') as $lifeline)
                <tr style="page-break-inside:avoid">
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($lifeline->name)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {{ $lifeline->interrupted_at instanceof \Carbon\CarbonInterface ? $lifeline->interrupted_at->format('m/d/Y h:i A') : $lifeline->interrupted_at }}
                        </p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {{ $lifeline->restored_at instanceof \Carbon\CarbonInterface ? $lifeline->restored_at->format('m/d/Y h:i A') : $lifeline->restored_at }}
                        </p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($lifeline->remarks)) !!}</p>
                    </td>
                </tr>
            @empty
                    <tr>
                        <td colspan="4"
                            style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                            <p
                                style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                                &mdash;</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
