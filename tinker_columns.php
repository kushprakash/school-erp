<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
Config::set('database.connections.tenant.database', 'school_gp001');
DB::purge('tenant');
DB::reconnect('tenant');
var_dump(DB::connection('tenant')->getSchemaBuilder()->getColumnListing('student_status_histories'));
