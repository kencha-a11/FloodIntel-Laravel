        <p
            style="margin:6pt 0 6pt 54pt;padding-left:18pt;text-indent:-18pt;background:#a8d08d;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:18pt;font-weight:bold">e.</span>Affected Population</p>
        <table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt">
            <colgroup>
                <col style="width:84pt">
                <col style="width:55pt">
                <col style="width:96pt">
                <col style="width:101pt">
                <col style="width:73pt">
                <col style="width:77pt">
            </colgroup>
            <thead style="display:table-header-group">
                <tr>
                    <td rowspan="3"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Barangay</p>
                    </td>
                    <td rowspan="3"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            No. of Evac. Centers</p>
                    </td>
                    <td colspan="4"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            No. of Evacuees</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:normal">
                            Inside Evacuation Center</p>
                    </td>
                    <td colspan="2"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:normal">
                            Outside Evacuation Center</p>
                    </td>
                </tr>
                <tr>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:normal">
                            Families</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:normal">
                            Persons</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:normal">
                            Families</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:normal">
                            Persons</p>
                    </td>
                </tr>
            </thead>
            <tbody>@forelse($sitrep->populations as $population)
                <tr style="page-break-inside:avoid">
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->barangay)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->centers)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->inside_families)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->inside_persons)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->outside_families)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->outside_persons)) !!}</p>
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
        <table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt">
            <colgroup>
                <col style="width:82pt">
                <col style="width:135pt">
                <col style="width:135pt">
                <col style="width:134pt">
            </colgroup>
            <thead style="display:table-header-group">
                <tr>
                    <td rowspan="2"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Barangay</p>
                    </td>
                    <td colspan="3"
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            Affected Population</p>
                    </td>
                </tr>
                <tr>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            No. of HH</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            No. of Families</p>
                    </td>
                    <td
                        style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                            No. of Individuals</p>
                    </td>
                </tr>
            </thead>
            <tbody>@forelse($sitrep->populations as $population)
                <tr style="page-break-inside:avoid">
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->barangay)) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->households ?? 'N/A')) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->affected_families ?? 'N/A')) !!}</p>
                    </td>
                    <td
                        style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                        <p
                            style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {!! nl2br(e($population->affected_individuals ?? 'N/A')) !!}</p>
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
        <p
            style="margin:0 0 10pt 72pt;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
            <i>Source</i>/<i>s: {{ $sitrep->population_source ?? 'MSWD/BDRRMC' }}</i></p>
