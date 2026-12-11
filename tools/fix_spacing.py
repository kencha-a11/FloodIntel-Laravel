p='resources/views/sitrep/pdf.blade.php'
s=open(p,encoding='utf-8').read()
# Align CSS values with original template
s=s.replace('padding:2pt 5.4pt', 'padding:0pt 5.4pt 0pt 5.4pt')
s=s.replace('margin:0;line-height:1.2;', 'margin-top:0pt;margin-bottom:8pt;line-height:1.295;')
s=s.replace('page-break-inside:avoid;\n', '')
s=s.replace('page-break-inside: avoid;', '')
open(p,'w',encoding='utf-8').write(s)
print('done')