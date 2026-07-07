<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$folderId = '18Z2lKPqnl7vvW1euFza0yAj4dTwya5yU';
echo "Testing folder: $folderId\n";

try {
    $file = $service->files->get($folderId, ['fields' => 'id, name, mimeType, shared, permissions']);
    echo "Found! Name: {$file->name}\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
