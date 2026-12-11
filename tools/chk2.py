s=open('C:/Users/aljon/AppData/Local/Temp/opencode/pv2.html',encoding='utf-8').read()
print('logo present:', 'class="logos"' in s)
print('no fatal:', 'Fatal' not in s)