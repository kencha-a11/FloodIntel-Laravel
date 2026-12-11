s=open('resources/views/sitrep/pdf.blade.php',encoding='utf-8').read()
i=s.find('<div class="hdr">')
print(s[i:i+500])