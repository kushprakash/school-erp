<?php
$files = [
    'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\settings.blade.php',
    'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\print.blade.php',
    'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\bulk_print.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $content = str_replace('{{ $school->school_address }}', '{{ $schoolData[\'school_address\'] ?? \'\' }}', $content);
        $content = str_replace('{{$school->school_address}}', '{{ $schoolData[\'school_address\'] ?? \'\' }}', $content);
        $content = str_replace('{{ $school->address ?? \'School Address Here\' }}', '{{ $schoolData[\'school_address\'] ?? \'School Address Here\' }}', $content);
        
        // Ensure school_name and school_code are used
        $content = str_replace('{{ strtoupper($school->name ?? \'SCHOOL NAME\') }}', '{{ strtoupper($school->school_name ?? \'SCHOOL NAME\') }}', $content);
        $content = str_replace('{{ $school->name ?? \'SCHOOL NAME\' }}', '{{ $school->school_name ?? \'SCHOOL NAME\' }}', $content);
        
        // Ensure phone is used instead of mobile if possible, or fallback
        $content = str_replace('{{ $school->phone ?? \'N/A\' }}', '{{ $school->mobile ?? \'N/A\' }}', $content);
        
        file_put_contents($file, $content);
    }
}
echo 'Templates updated to use System Configuration.';
