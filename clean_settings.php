<?php
$file = 'e:/xampp/htdocs/school-erp/resources/views/school/id_cards/settings.blade.php';
$content = file_get_contents($file);

// Remove the HTML doctype and head stuff
$content = preg_replace('/<!DOCTYPE html>[\s\S]*?<style>/', '<style>', $content);

// Remove the wildcard and body resets in style
$content = preg_replace('/\*\s*\{[\s\S]*?\}/', '', $content);
$content = preg_replace('/body\s*\{[\s\S]*?\}/', '', $content);

// Fix the closing html body tags at the end of the col-lg-6 if they exist
$content = str_replace(['</body>', '</html>'], '', $content);

// Replace {{\$school->school_address}} with {{\$schoolData['school_address'] ?? 'School Address Here'}}
$content = str_replace('{{$school->school_address}}', '{{ $schoolData[\'school_address\'] ?? \'School Address Here\' }}', $content);

// Remove the print_r
$content = preg_replace('/<\?php\s*echo \'<pre>\';\s*print_r\(\$schoolData\);\s*echo \'<\/pre>\';\s*\?>/', '', $content);

file_put_contents($file, $content);
echo 'settings.blade.php cleaned up.';
