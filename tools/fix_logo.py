p='resources/views/sitrep/pdf.blade.php'
s=open(p,encoding='utf-8').read()
start=s.find('<img\n                src="data:image/png;base64,')
end=s.find('class="logos">', start)+len('class="logos">')
assert start!=-1 and end>start
tag=s[start:end]
new='@if($preview)\n'+tag+'\n@endif'
s=s.replace(tag, new, 1)
open(p,'w',encoding='utf-8').write(s)
print('done')