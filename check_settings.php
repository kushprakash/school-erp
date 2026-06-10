<?php
require 'e:\xampp\htdocs\school-erp\vendor\autoload.php';
$app = require_once 'e:\xampp\htdocs\school-erp\bootstrap\app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$settings = \App\Models\Setting::pluck('key_value', 'key_name')->toArray();
echo 'Settings keys: ' . implode(', ', array_keys($settings)) . "\n";
$school = \App\Models\School::first();
if ($school) {
    echo 'School keys: ' . implode(', ', array_keys($school->toArray()));
}
