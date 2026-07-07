<?php
require 'vendor/autoload.php';

echo "Testing the new drive image proxy route...\n";
$client = new GuzzleHttp\Client();
try {
    // The route is protected by auth middleware. 
    // We cannot easily test it with Guzzle without setting up a session cookie.
    // However, if we just want to test if the Service Account logic works:
    
    $app = require_once __DIR__.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    $service = app(App\Services\GoogleDriveService::class);
    $fileId = '1GsefIyir-yG8LAtinlk7sytOHm0FgQh3';
    
    echo "Fetching mime type...\n";
    $mime = $service->getFileMimeType($fileId);
    echo "Mime: " . $mime . "\n";
    
    echo "Fetching content...\n";
    $content = $service->getFileContent($fileId);
    echo "Success! Content length: " . strlen($content) . " bytes\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
