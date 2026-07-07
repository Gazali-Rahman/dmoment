<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$folderId = '18Z2lKPqnl7vvW1euFza0yAj4dTwya5yU';
echo "Testing folder: $folderId\n";

$filesList = [];
$pageToken = null;

do {
    $results = $service->files->listFiles([
        'q' => "'$folderId' in parents and mimeType contains 'image/' and trashed=false",
        'fields' => 'nextPageToken, files(id, name, mimeType, thumbnailLink)',
        'pageSize' => 1000,
        'pageToken' => $pageToken
    ]);
    
    foreach ($results->getFiles() as $f) {
        $filesList[] = $f;
    }
    $pageToken = $results->getNextPageToken();
} while ($pageToken != null);

echo "Total files in folder: " . count($filesList) . "\n\n";

$guzzle = new \GuzzleHttp\Client();
$brokenCount = 0;
$missingCount = 0;
$weirdCount = 0;

foreach ($filesList as $file) {
    if (!$file->thumbnailLink) {
        $missingCount++;
        continue;
    }
    
    $link = $file->thumbnailLink;
    if (!str_contains($link, '=s220')) {
        echo "[WEIRD FORMAT] {$file->name}: $link\n";
        $weirdCount++;
    }
}

echo "\nSummary: $weirdCount weird formats, $missingCount missing out of " . count($filesList) . ".\n";
