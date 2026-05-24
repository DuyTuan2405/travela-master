<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

try {
    $db = \Illuminate\Support\Facades\DB::getFacadeRoot();
    
    // Execute ALTER TABLE
    \DB::statement('ALTER TABLE tbl_tours MODIFY images VARCHAR(255) NULL');
    \DB::statement('ALTER TABLE tbl_tours MODIFY itinerary VARCHAR(255) NULL');
    
    file_put_contents('alter_output.log', "ALTER TABLE executed successfully\n");
    echo "SUCCESS: Columns made nullable\n";
} catch (\Exception $e) {
    file_put_contents('alter_output.log', "Error: " . $e->getMessage() . "\n");
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>