
<p
    style="margin:6pt 0 6pt 54pt;padding-left:18pt;text-indent:-18pt;background:#a8d08d;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
    <span class="lb" style="min-width:18pt;font-weight:bold">h.</span>Cost of Damages</p>

<table style="width:486pt;margin-left:53.75pt;margin-bottom:6pt">
    <colgroup>
        <col style="width:179pt">
        <col style="width:123pt">
        <col style="width:184pt">
    </colgroup>

    <thead style="display:table-header-group">
        <tr>
            <td style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                <p style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                    Damaged</p>
            </td>

            <td style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                <p style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                    Cost of Damages</p>
            </td>

            <td style="vertical-align:middle;border:0.5pt solid #000000;padding:4pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                <p style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:center;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold">
                    Remarks</p>
            </td>
        </tr>
    </thead>

    <tbody>
        @foreach(\App\Models\DamageCost::CATEGORIES as $category)

            @php
                $damageEntries = $sitrep->damageCosts
                    ->where('category', $category);

                $totalAmount = $damageEntries->sum('amount');

                $damageRemarks = $damageEntries
                    ->pluck('remarks')
                    ->filter()
                    ->implode("\n\n");
            @endphp

            <tr style="page-break-inside:avoid">
                <td style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt">
                    @if(in_array($category, [
                        'Crops',
                        'Livestock',
                        'HVCC',
                        'Fisheries',
                        'Other Agricultural Facilities / Equipment'
                    ]))
                        <p style="margin:0 0 0 18pt;padding-left:18pt;text-indent:-18pt;line-height:1.2;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            <span class="lb" style="min-width:18pt">-</span>{{ $category }}
                        </p>
                    @else
                        <p style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                            {{ $category }}
                        </p>
                    @endif
                </td>

                <td style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                    <p style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:right;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                        {{ number_format($totalAmount, 2) }}
                    </p>
                </td>

                <td style="vertical-align:top;border:0.5pt solid #000000;padding:0pt 5.4pt 0pt 5.4pt;overflow-wrap:break-word;word-break:break-word">
                    <p style="margin-top:0pt;margin-bottom:8pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                        {!! nl2br(e($damageRemarks)) !!}
                    </p>
                </td>
            </tr>

        @endforeach
    </tbody>
</table>

<p style="margin:0 0 10pt 72pt;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:10pt;font-weight:bold">
    <i>Source</i>/<i>s: {{ $sitrep->damage_source ?? 'DA Office' }}</i>
</p>
