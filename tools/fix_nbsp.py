p='resources/views/sitrep/pdf.blade.php'
s=open(p,encoding='utf-8').read()
import re
# For each {{ $var->field }} in table cells, ensure empty values fall back to &nbsp;
# We'll replace {{ $x->y }} with {{ $x->y ?: '&nbsp;' }} but need {!! !!} for html
# Instead, a simpler approach: leave as is. The tr height attr maintains row height.
# Just report counts.
print('foreach count:', s.count('@foreach'))
print('nbsp count:', s.count('&nbsp;'))