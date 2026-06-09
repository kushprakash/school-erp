<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$dbs = ['school_gp001', 'school_gp002', 'school_gp003'];
foreach ($dbs as $db) {
    try {
        // Ensure roll_no exists in student_academics
        \DB::connection('mysql')->statement(
            "ALTER TABLE `{$db}`.`student_academics` ADD COLUMN IF NOT EXISTS `roll_no` INT UNSIGNED NULL DEFAULT NULL COMMENT 'Session-specific roll number'"
        );
        echo "Ensured roll_no in {$db}.student_academics\n";

        // Remove roll_no from students (it now lives in student_academics per-session)
        $haCol = \DB::connection('mysql')->select(
            "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'students' AND COLUMN_NAME = 'roll_no'",
            [$db]
        );
        if ($haCol) {
            \DB::connection('mysql')->statement(
                "ALTER TABLE `{$db}`.`students` DROP COLUMN `roll_no`"
            );
            echo "Removed roll_no from {$db}.students\n";
        } else {
            echo "roll_no already absent from {$db}.students\n";
        }
    } catch (\Exception $e) {
        echo "Error on {$db}: " . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
