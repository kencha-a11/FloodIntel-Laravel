p='resources/views/sitrep/pdf.blade.php'
s=open(p,encoding='utf-8').read()
old='''@if($preview)
<img
                src="data:image/png;base64,'''
# find the @if($preview)\n<img...class="logos"> block
import re
# find start of @if($preview) immediately before the img
marker='@if($preview)\n<img\n                src="data:image/png;base64,'
start=s.find(marker)
assert start!=-1
end=s.find('class="logos">', start)+len('class="logos">')
# find the @endif after
endif=s.find('@endif', end)
assert endif!=-1
# remove @if line and @endif, keep img tag
new_img=s[start+len('@if($preview)\n'):end]
s=s[:start]+new_img+s[endif+len('@endif'):]
open(p,'w',encoding='utf-8').write(s)
print('done')