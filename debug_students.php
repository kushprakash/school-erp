<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    config(['database.connections.tenant.database' => 'school_gp001']);
    \DB::purge('tenant');
    
    // Check student_academics
    $academics = \DB::connection('tenant')->table('student_academics')->get();
    echo "=== STUDENT ACADEMICS ===\n";
    print_r($academics->toArray());
    
    // Check students
    $students = \DB::connection('tenant')->table('students')->where('status','active')->get();
    echo "\n=== ACTIVE STUDENTS ===\n";
    print_r($students->toArray());
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
