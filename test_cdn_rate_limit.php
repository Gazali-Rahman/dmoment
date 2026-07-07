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

echo "Total files: " . count($filesList) . "\n\n";

$guzzle = new \GuzzleHttp\Client();
$brokenCount = 0;
$rateLimited = 0;
$successCount = 0;

// Test the first 300 to save time, with a concurrency of 15
use GuzzleHttp\Pool;
use GuzzleHttp\Psr7\Request;

$requests = function ($filesList) {
    for ($i = 0; $i < min(300, count($filesList)); $i++) {
        $link = str_replace('=s220', '=s600', $filesList[$i]->thumbnailLink);
        yield new Request('GET', $link);
    }
};

$pool = new Pool($guzzle, $requests($filesList), [
    'concurrency' => 15,
    'fulfilled' => function ($response, $index) use (&$successCount) {
        if ($response->getStatusCode() == 200) {
            $successCount++;
        }
    },
    'rejected' => function ($reason, $index) use (&$brokenCount, &$rateLimited) {
        $brokenCount++;
        if (str_contains($reason->getMessage(), '429') || str_contains($reason->getMessage(), '403')) {
            $rateLimited++;
        }
    },
]);

$promise = $pool->promise();
$promise->wait();

echo "Success: $successCount\n";
echo "Broken: $brokenCount\n";
echo "Rate limited: $rateLimited\n";
