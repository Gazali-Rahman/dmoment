<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$folderId = '1vLQkXUV5D9OLtkzYyy_LGarr_TErivTD';
echo "Testing folder: $folderId\n";

$results = $service->files->listFiles([
    'q' => "'$folderId' in parents and mimeType contains 'image/' and trashed=false",
    'fields' => 'files(id, name, mimeType, thumbnailLink)',
    'pageSize' => 50
]);

$files = $results->getFiles();
echo "Total files fetched: " . count($files) . "\n\n";

$guzzle = new \GuzzleHttp\Client();
$brokenCount = 0;
$missingCount = 0;

foreach ($files as $file) {
    if (!$file->thumbnailLink) {
        echo "[MISSING] {$file->name} ({$file->mimeType})\n";
        $missingCount++;
        continue;
    }
    
    $link = $file->thumbnailLink;
    $hdLink = str_replace('=s220', '=s600', $link);
    
    $res = $guzzle->request('GET', $hdLink, ['http_errors' => false]);
    if ($res->getStatusCode() !== 200) {
        echo "[BROKEN HTTP " . $res->getStatusCode() . "] {$file->name}: $hdLink\n";
        $brokenCount++;
    } else {
        echo "[OK] {$file->name}\n";
    }
}

echo "\nSummary: $brokenCount broken, $missingCount missing out of " . count($files) . ".\n";
