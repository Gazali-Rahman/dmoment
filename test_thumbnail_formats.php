<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$results = $service->files->listFiles([
    'q' => "'1vLQkXUV5D9OLtkzYyy_LGarr_TErivTD' in parents and mimeType contains 'image/' and trashed=false",
    'fields' => 'files(id, name, mimeType, thumbnailLink)',
    'pageSize' => 50
]);

$files = $results->getFiles();
echo "Total files fetched: " . count($files) . "\n\n";

$missingThumbnails = 0;
$weirdThumbnails = 0;

foreach ($files as $file) {
    if (!$file->thumbnailLink) {
        echo "[MISSING THUMBNAIL] {$file->name} ({$file->mimeType})\n";
        $missingThumbnails++;
        continue;
    }
    
    $link = $file->thumbnailLink;
    if (!str_ends_with($link, '=s220')) {
        echo "[WEIRD FORMAT] {$file->name}: $link\n";
        $weirdThumbnails++;
    }
}

echo "\nSummary: $missingThumbnails missing, $weirdThumbnails weird formats out of " . count($files) . ".\n";
