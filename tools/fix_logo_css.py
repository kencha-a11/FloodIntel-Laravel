p='resources/views/sitrep/pdf.blade.php'
s=open(p,encoding='utf-8').read()
old='''@if(!$preview)
<style>
.sheet { height: auto !important; min-height: 0 !important; overflow: visible !important; page-break-after: auto !important; }
</style>
@endif'''
new='''@if(!$preview)
<style>
.sheet { height: auto !important; min-height: 0 !important; overflow: visible !important; page-break-after: auto !important; }
.logos { position: static !important; display: block; margin: 0 auto 8pt auto; }
</style>
@endif'''
assert old in s
s=s.replace(old,new,1)
open(p,'w',encoding='utf-8').write(s)
print('done')