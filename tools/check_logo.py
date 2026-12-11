s=open('resources/views/sitrep/pdf.blade.php',encoding='utf-8').read()
i=s.find('class="logos"')
print(repr(s[i-20:i+40]))
print('count logos:', s.count('class="logos"'))