<?php

use App\Models\School;
use App\Services\PortalBirthdayService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('portal:send-birthday-wishes', function (PortalBirthdayService $birthdayService) {
    $schools = School::where('status', 'active')->get();
    $total = 0;

    foreach ($schools as $school) {
        try {
            config([
                'database.connections.tenant.host' => $school->database_host ?: '127.0.0.1',
                'database.connections.tenant.database' => $school->database_name,
                'database.connections.tenant.username' => $school->database_username ?: 'root',
                'database.connections.tenant.password' => $school->database_password ?? '',
            ]);
            DB::purge('tenant');
            DB::reconnect('tenant');

            $count = $birthdayService->dispatchTodayBirthdayWishes($school);
            $total += $count;
            $this->info("[{$school->school_code}] Dispatched {$count} birthday notifications.");
        } catch (\Throwable $e) {
            $this->warn("[{$school->school_code}] Skipped: {$e->getMessage()}");
        }
    }

    $this->info("Completed birthday automation. Total dispatched: {$total}");
})->purpose('Send daily automated student & parent birthday wishes across active schools');

Schedule::command('portal:send-birthday-wishes')->dailyAt('07:30');
