<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Test addTours
try {
    $controller = new \App\Http\Controllers\admin\ToursManagementController();
    $request = new \Illuminate\Http\Request();
    $request->merge([
        'name' => 'Test Tour',
        'destination' => 'Da Nang',
        'domain' => 'b',
        'number' => 10,
        'price_adult' => 100,
        'price_child' => 50,
        'start_date' => '01/04/2026',
        'end_date' => '05/04/2026',
        'description' => 'Test description'
    ]);
    
    $result = $controller->addTours($request);
    file_put_contents('test_output.log', "Result: " . $result->getContent() . "\n");
} catch (\Exception $e) {
    file_put_contents('test_output.log', "Error: " . $e->getMessage() . "\n", FILE_APPEND);
    file_put_contents('test_output.log', "File: " . $e->getFile() . ":" . $e->getLine() . "\n", FILE_APPEND);
    file_put_contents('test_output.log', "Trace: " . $e->getTraceAsString() . "\n", FILE_APPEND);
}
?>