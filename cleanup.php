<?php

use App\Models\School;
use Illuminate\Support\Facades\DB;

$schools = School::all();

foreach ($schools as $school) {
    echo "Cleaning up tenant: {$school->database_name}\n";
    
    config([
        'database.connections.tenant.host' => $school->database_host,
        'database.connections.tenant.database' => $school->database_name,
        'database.connections.tenant.username' => $school->database_username,
        'database.connections.tenant.password' => $school->database_password,
    ]);
    
    DB::purge('tenant');
    DB::setDefaultConnection('tenant');

    Schema::dropIfExists('fee_refunds');
    Schema::dropIfExists('fine_rules');
    Schema::dropIfExists('fee_discounts');
    Schema::dropIfExists('fee_collection_details');
    Schema::dropIfExists('fee_collections');
    Schema::dropIfExists('student_status_logs');
    Schema::dropIfExists('fee_assignments');
    Schema::dropIfExists('fee_structure_types');
    Schema::dropIfExists('fee_structures');
    Schema::dropIfExists('fee_groups');
    Schema::dropIfExists('fee_types');
    
    DB::table('migrations')->where('migration', 'like', '%fee%')->delete();
    DB::table('migrations')->where('migration', 'like', '%fine%')->delete();
}

echo "Cleanup completed.\n";
