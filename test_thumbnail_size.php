<?php
require 'vendor/autoload.php';

// Generate a fresh thumbnail link
$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$results = $service->files->listFiles([
    'q' => "'1vLQkXUV5D9OLtkzYyy_LGarr_TErivTD' in parents and mimeType contains 'image/' and trashed=false",
    'fields' => 'files(id, name, thumbnailLink)',
    'pageSize' => 1
]);

$file = $results->getFiles()[0];
$thumbnailLink = $file->thumbnailLink;
echo "Original link: $thumbnailLink\n\n";

$guzzle = new GuzzleHttp\Client();

// Test 1: Original
$res1 = $guzzle->request('GET', $thumbnailLink, ['http_errors' => false]);
echo "Original (220px) - Status: " . $res1->getStatusCode() . ", Size: " . strlen($res1->getBody()) . "\n";

// Test 2: Replace =s220 with =s600
$modLink = str_replace('=s220', '=s600', $thumbnailLink);
$res2 = $guzzle->request('GET', $modLink, ['http_errors' => false]);
echo "Modified (=s600) - Status: " . $res2->getStatusCode() . ", Size: " . strlen($res2->getBody()) . "\n";

// Test 3: Replace =s220 with =w600
$modLink2 = str_replace('=s220', '=w600', $thumbnailLink);
$res3 = $guzzle->request('GET', $modLink2, ['http_errors' => false]);
echo "Modified (=w600) - Status: " . $res3->getStatusCode() . ", Size: " . strlen($res3->getBody()) . "\n";
