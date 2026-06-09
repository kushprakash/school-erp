<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\School;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class SyncBunnySettings extends Command
{
    protected $signature = 'tenants:sync-bunny';
    protected $description = 'Sync Bunny Stream and Storage configuration from .env into all tenant settings table';

    public function handle()
    {
        $schools = School::all();

        $bunnyKeys = [
            'bunny_stream_api_key' => env('BUNNY_STREAM_API_KEY'),
            'bunny_library_id' => env('BUNNY_LIBRARY_ID'),
            'bunny_stream_hostname' => env('BUNNY_STREAM_HOSTNAME'),
            'bunny_storage_api_key' => env('BUNNY_STORAGE_API_KEY'),
            'bunny_storage_zone' => env('BUNNY_STORAGE_ZONE'),
            'bunny_storage_region' => env('BUNNY_STORAGE_REGION'),
            'bunny_cdn_hostname' => env('BUNNY_CDN_HOSTNAME'),
        ];

        // Filter keys that are actually defined in .env
        $keysToSync = array_filter($bunnyKeys, function ($value) {
            return !is_null($value) && $value !== '';
        });

        if (empty($keysToSync)) {
            $this->warn('No Bunny Stream or Storage configuration values found in .env.');
            return;
        }

        $this->info('Found Bunny keys in .env:');
        foreach ($keysToSync as $key => $val) {
            $maskedVal = str_contains($key, 'key') ? substr($val, 0, 4) . '...' : $val;
            $this->line(" - {$key}: {$maskedVal}");
        }

        foreach ($schools as $school) {
            $this->info("Syncing settings for school ID {$school->id} ({$school->school_name}) on database: {$school->database_name}");

            // Switch connection context to the tenant
            config([
                'database.connections.tenant.host' => $school->database_host,
                'database.connections.tenant.database' => $school->database_name,
                'database.connections.tenant.username' => $school->database_username,
                'database.connections.tenant.password' => $school->database_password,
            ]);

            DB::purge('tenant');

            foreach ($keysToSync as $key => $value) {
                Setting::updateOrCreate(
                    ['school_id' => $school->id, 'key_name' => $key],
                    ['key_value' => $value]
                );
            }

            $this->info("Successfully synced Bunny config for: {$school->school_name}");
        }

        $this->info('All tenants Bunny configurations synced successfully.');
    }
}
