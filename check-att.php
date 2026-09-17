<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Attendance;

$att = Attendance::latest()->first();
if ($att) {
    echo "=== Attendance Data ===\n";
    echo "ID: " . $att->id . "\n";
    echo "Working Minutes: " . $att->working_minutes . "\n";
    echo "Break Minutes: " . $att->break_minutes . "\n";
    echo "Check In Time: " . $att->check_in_time . " (Type: " . gettype($att->check_in_time) . ")\n";
    echo "Check Out Time: " . $att->check_out_time . "\n";
    echo "Breaks Count: " . $att->breaks->count() . "\n";
    echo "\n=== Attendance JSON ===\n";
    echo json_encode($att->load(['locations', 'breaks']), JSON_PRETTY_PRINT);
}

?>