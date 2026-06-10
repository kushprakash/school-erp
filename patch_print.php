<?php
$file = 'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\print.blade.php';
$content = file_get_contents($file);

// 1. Add @if / @elseif / @endif around styles
$content = str_replace('<!-- Style 1: Sky Blue -->', '@if(!isset($templateId) || $templateId == \'1\')
        <!-- Style 1: Sky Blue -->', $content);
$content = str_replace('<!-- Style 2: Green -->', '@elseif(isset($templateId) && $templateId == \'2\')
        <!-- Style 2: Green -->', $content);
$content = str_replace('<!-- Style 3: Purple -->', '@elseif(isset($templateId) && $templateId == \'3\')
        <!-- Style 3: Purple -->', $content);
$content = str_replace('<!-- Style 4: Orange -->', '@elseif(isset($templateId) && $templateId == \'4\')
        <!-- Style 4: Orange -->', $content);
$content = str_replace('    </div>

</body>', '        @endif
    </div>

</body>', $content);

// 2. Replace static names
$content = preg_replace('/<div class="banner">.*?<\/div>/', '<div class="banner">{{ $holderName }}</div>', $content);

// 3. Replace photo src
$content = preg_replace('/src="\.\/student\d\.png"/', 'src="{{ $photo ?? \'https://via.placeholder.com/130\' }}"', $content);

// 4. Replace static labels and values
$content = preg_replace('/<div class="info-row"><span class="label">Father<\/span><span class="colon">:<\/span><span\s+class="value">Mr\. Raj Kumar<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl1 }}</span><span class="colon">:</span><span class="value">{{ $val1 }}</span></div>', $content);
$content = preg_replace('/<div class="info-row"><span class="label">Class<\/span><span class="colon">:<\/span><span\s+class="value">VIII-A<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl2 }}</span><span class="colon">:</span><span class="value">{{ $val2 }}</span></div>', $content);
$content = preg_replace('/<div class="info-row"><span class="label">Roll<\/span><span class="colon">:<\/span><span\s+class="value">23<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl3 }}</span><span class="colon">:</span><span class="value">{{ $val3 }}</span></div>', $content);
$content = preg_replace('/<div class="info-row"><span class="label">DOB<\/span><span class="colon">:<\/span><span\s+class="value">12\/04\/2012<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl4 }}</span><span class="colon">:</span><span class="value">{{ $val4 }}</span></div>', $content);
$content = preg_replace('/<div class="info-row"><span class="label">Blood<\/span><span class="colon">:<\/span><span\s+class="value">B\+<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl5 }}</span><span class="colon">:</span><span class="value">{{ $val5 }}</span></div>', $content);
$content = preg_replace('/<div class="info-row"><span class="label">Contact<\/span><span class="colon">:<\/span><span\s+class="value">\+91 9876543210<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl6 }}</span><span class="colon">:</span><span class="value">{{ $val6 }}</span></div>', $content);
$content = preg_replace('/<div class="info-row"><span class="label">Address<\/span><span class="colon">:<\/span><span\s+class="value" style="font-size: 9\.5px;">123, Education St, Delhi - 110001<\/span><\/div>/', '<div class="info-row"><span class="label">{{ $lbl7 }}</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">{{ $val7 }}</span></div>', $content);

file_put_contents($file, $content);
echo "Replaced successfully\n";
