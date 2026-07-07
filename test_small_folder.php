<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$folderId = '1gcM6NHsUQ8WSyAzHY9PyjWyXrxBPmu02';
echo "Testing folder: $folderId\n";

try {
    $results = $service->files->listFiles([
        'q' => "'$folderId' in parents and mimeType contains 'image/' and trashed=false",
        'fields' => 'files(id, name, mimeType, thumbnailLink, webContentLink)',
        'pageSize' => 50
    ]);

    $files = $results->getFiles();
    echo "Total files fetched: " . count($files) . "\n\n";

    $guzzle = new \GuzzleHttp\Client();
    $brokenCount = 0;
    $missingCount = 0;

    foreach ($files as $file) {
        if (!$file->thumbnailLink) {
            echo "[MISSING THUMBNAIL] {$file->name} ({$file->mimeType})\n";
            $missingCount++;
            continue;
        }
        
        $link = $file->thumbnailLink;
        $hdLink = str_replace('=s220', '=s600', $link);
        
        echo "File: {$file->name}\n";
        echo "ThumbLink: $link\n";
        echo "HDLink: $hdLink\n";
        
        $res = $guzzle->request('GET', $hdLink, ['http_errors' => false]);
        if ($res->getStatusCode() !== 200) {
            echo "-> [BROKEN HTTP " . $res->getStatusCode() . "]\n\n";
            $brokenCount++;
        } else {
            echo "-> [OK 200]\n\n";
        }
    }

    echo "\nSummary: $brokenCount broken, $missingCount missing out of " . count($files) . ".\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
