<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);

$service = new Google\Service\Drive($client);

// Use the folder ID from the user's booking
$folderId = '1vLQkXUV5D9OLtkzYyy_LGarr_TErivTD';

echo "=== Testing Google Drive API ===\n\n";

try {
    $results = $service->files->listFiles([
        'q' => "'$folderId' in parents and mimeType contains 'image/' and trashed=false",
        'fields' => 'files(id, name, thumbnailLink, webContentLink, size)',
        'pageSize' => 5
    ]);

    $files = $results->getFiles();
    echo "Found " . count($files) . " files.\n\n";

    foreach ($files as $i => $file) {
        echo "--- File " . ($i + 1) . " ---\n";
        echo "  ID: " . $file->id . "\n";
        echo "  Name: " . $file->name . "\n";
        echo "  Size: " . $file->size . "\n";
        echo "  thumbnailLink: " . ($file->thumbnailLink ?: 'NULL') . "\n";
        echo "  webContentLink: " . ($file->webContentLink ?: 'NULL') . "\n";
        
        // Test if thumbnailLink is accessible via Guzzle
        if ($file->thumbnailLink) {
            $httpClient = new GuzzleHttp\Client();
            $res = $httpClient->request('GET', $file->thumbnailLink, ['http_errors' => false]);
            echo "  Thumbnail HTTP Status: " . $res->getStatusCode() . "\n";
            echo "  Thumbnail Content-Type: " . $res->getHeaderLine('Content-Type') . "\n";
            echo "  Thumbnail Body Length: " . strlen($res->getBody()) . " bytes\n";
        }
        
        // Also test webContentLink
        if ($file->webContentLink) {
            $httpClient = new GuzzleHttp\Client();
            $res = $httpClient->request('GET', $file->webContentLink, [
                'http_errors' => false,
                'allow_redirects' => false
            ]);
            echo "  WebContent HTTP Status: " . $res->getStatusCode() . "\n";
        }
        
        echo "\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
