        <p
            style="margin:8pt 0 0 18pt;padding-left:36pt;text-indent:-36pt;background:#bdd6ee;line-height:1.295;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            <span class="lb" style="min-width:36pt;font-weight:bold">III.</span>ACTIONS TAKEN</p>
        @foreach($sitrep->actions as $i => $action)
            <div style="page-break-inside:avoid">
                <p
                    style="margin:0 0 0 54pt;padding-left:36pt;text-indent:-36pt;line-height:1.2;text-align:justify;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                    <span class="lb" style="min-width:36pt;font-weight:bold">{{ $i + 1 }}.</span></p>
                <p
                    style="margin:0 0 6pt 72pt;line-height:1.2;text-align:justify;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt">
                    {!! nl2br(e($action->description)) !!}</p>
            </div>
        @endforeach
        <p
            style="margin:24pt 0 0 0;line-height:1.2;text-align:justify;font-family:'Century Gothic','CenturyGothic','Questrial','URW Gothic','Avant Garde',sans-serif;font-size:11pt;font-weight:bold;page-break-after:avoid">
            For the information of the Chairperson, MDRRMC, Municipal Administrator and MDRRMC Members</p>
