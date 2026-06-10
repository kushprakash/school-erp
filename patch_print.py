import re

with open(r'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\print.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Add @if / @elseif / @endif around styles
content = content.replace('<!-- Style 1: Sky Blue -->', '@if(!isset($templateId) || $templateId == \'1\')\n        <!-- Style 1: Sky Blue -->')
content = content.replace('<!-- Style 2: Green -->', '@elseif(isset($templateId) && $templateId == \'2\')\n        <!-- Style 2: Green -->')
content = content.replace('<!-- Style 3: Purple -->', '@elseif(isset($templateId) && $templateId == \'3\')\n        <!-- Style 3: Purple -->')
content = content.replace('<!-- Style 4: Orange -->', '@elseif(isset($templateId) && $templateId == \'4\')\n        <!-- Style 4: Orange -->')
content = content.replace('    </div>\n\n</body>', '        @endif\n    </div>\n\n</body>')

# 2. Replace static names
content = re.sub(r'<div class="banner">.*?</div>', '<div class="banner">{{ $holderName }}</div>', content)

# 3. Replace photo src
content = re.sub(r'src="\./student\d\.png"', r'src="{{ $photo ?? \'https://via.placeholder.com/130\' }}"', content)

# 4. Replace static labels and values
content = re.sub(r'<div class="info-row"><span class="label">Father</span><span class="colon">:</span><span\s+class="value">Mr\. Raj Kumar</span></div>', '<div class="info-row"><span class="label">{{ $lbl1 }}</span><span class="colon">:</span><span class="value">{{ $val1 }}</span></div>', content)
content = re.sub(r'<div class="info-row"><span class="label">Class</span><span class="colon">:</span><span\s+class="value">VIII-A</span></div>', '<div class="info-row"><span class="label">{{ $lbl2 }}</span><span class="colon">:</span><span class="value">{{ $val2 }}</span></div>', content)
content = re.sub(r'<div class="info-row"><span class="label">Roll</span><span class="colon">:</span><span\s+class="value">23</span></div>', '<div class="info-row"><span class="label">{{ $lbl3 }}</span><span class="colon">:</span><span class="value">{{ $val3 }}</span></div>', content)
content = re.sub(r'<div class="info-row"><span class="label">DOB</span><span class="colon">:</span><span\s+class="value">12/04/2012</span></div>', '<div class="info-row"><span class="label">{{ $lbl4 }}</span><span class="colon">:</span><span class="value">{{ $val4 }}</span></div>', content)
content = re.sub(r'<div class="info-row"><span class="label">Blood</span><span class="colon">:</span><span\s+class="value">B\+</span></div>', '<div class="info-row"><span class="label">{{ $lbl5 }}</span><span class="colon">:</span><span class="value">{{ $val5 }}</span></div>', content)
content = re.sub(r'<div class="info-row"><span class="label">Contact</span><span class="colon">:</span><span\s+class="value">\+91 9876543210</span></div>', '<div class="info-row"><span class="label">{{ $lbl6 }}</span><span class="colon">:</span><span class="value">{{ $val6 }}</span></div>', content)
content = re.sub(r'<div class="info-row"><span class="label">Address</span><span class="colon">:</span><span\s+class="value" style="font-size: 9\.5px;">123, Education St, Delhi - 110001</span></div>', '<div class="info-row"><span class="label">{{ $lbl7 }}</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">{{ $val7 }}</span></div>', content)

with open(r'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\print.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("Replaced successfully")
