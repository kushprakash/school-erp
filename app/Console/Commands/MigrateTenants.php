<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\School;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class MigrateTenants extends Command
{
    protected $signature = 'tenants:migrate';
    protected $description = 'Run migrations for all tenant databases';

    public function handle()
    {
        $schools = School::all();
        
        foreach ($schools as $school) {
            $this->info("Migrating tenant database: {$school->database_name}");
            
            config([
                'database.connections.tenant.host' => $school->database_host,
                'database.connections.tenant.database' => $school->database_name,
                'database.connections.tenant.username' => $school->database_username,
                'database.connections.tenant.password' => $school->database_password,
            ]);
            
            DB::purge('tenant');

            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);
            
            $this->info(Artisan::output());

            // Run seeders for the tenant
            config(['tenant.current_school_id' => $school->id]);
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\TenantDatabaseSeeder',
                '--force' => true,
            ]);

            $this->info("Seeded tenant database: {$school->database_name}");
        }
        
        $this->info('All tenants migrated and seeded successfully.');
    }
}
