        <p
            style="margin:0 0 8pt 0;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:12pt">
            <span style="font-weight:bold;text-decoration:underline">MEMORANDUM FOR THE {{ $sitrep->addressee ?? 'CHAIRPERSON, MDRRMC' }}</span></p>
        <p
            style="margin:0 0 8pt 0;padding-left:113.4pt;text-indent:-113.4pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:12pt">
            <span class="tb" style="width:70.9pt">THRU</span><span class="tb" style="width:42.5pt">:</span><span
                style="font-weight:bold">{!! nl2br(e($sitrep->thru)) !!}</span></p>
        <p
            style="margin:0 0 8pt 0;padding-left:113.4pt;text-indent:-113.4pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:12pt">
            <span class="tb" style="width:70.9pt">FROM</span><span class="tb" style="width:42.5pt">:</span><span
                style="font-weight:bold">{!! nl2br(e($sitrep->from_name)) !!}</span></p>
        <p
            style="margin:0 0 8pt 0;padding-left:113.4pt;text-indent:-113.4pt;line-height:1.295;text-align:left;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:12pt">
            <span class="tb" style="width:71.4pt">SUBJECT</span><span class="tb" style="width:42pt">:</span><span
                style="font-weight:bold">Situational Report No. {{ $sitrep->report_no }} Re:
                {!! nl2br(e($sitrep->subject)) !!}</span></p>
        <p
            style="margin:0 0 8pt 0;padding-left:113.4pt;text-indent:-113.4pt;line-height:1.295;text-align:left;border-bottom:0.75pt solid #000000;padding-bottom:1pt;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:12pt">
            <span class="tb" style="width:70.9pt">DATE</span><span class="tb" style="width:42.5pt">:</span><span
                style="font-weight:bold">{{ optional($sitrep->as_of)->format('m/d/Y, \a\s \o\f h:i A') }}</span></p>
