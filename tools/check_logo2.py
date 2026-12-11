s=open('resources/views/sitrep/pdf.blade.php',encoding='utf-8').read()
i=s.find('class="logos"')
# find the img tag start
start=s.rfind('<img', 0, i)
# find end of img tag
end=s.find('>', i)+1
print(repr(s[start:start+80]))
print('...')
print(repr(s[end-20:end+10]))
print('img tag length:', end-start)