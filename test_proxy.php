<?php
// Quick test: generate the proxy URL that Blade would produce
require 'vendor/autoload.php';

// Simulate what the Blade template does
$thumbnailLink = 'https://lh3.googleusercontent.com/drive-storage/AJQWtBNghsnbqnYke2LHBZDZT7GsugT6BIKtHNYrk0U-rgqPaAMWb9qnKJjHEkudT1YUn-fPmjkcytAlowK3Enm3H1uUHFUFGhag7EC6klqn7xFnGsHg-eI=s220';

// This is what route('drive.proxy', ['url' => ...]) would produce:
$proxyUrl = 'http://localhost:8000/drive-proxy?url=' . urlencode($thumbnailLink);

echo "Generated proxy URL:\n";
echo $proxyUrl . "\n\n";

// Now test if Guzzle can fetch the thumbnail from the original URL
$client = new GuzzleHttp\Client();
$res = $client->request('GET', $thumbnailLink, ['http_errors' => false]);
echo "Direct fetch status: " . $res->getStatusCode() . "\n";
echo "Direct fetch content-type: " . $res->getHeaderLine('Content-Type') . "\n";
echo "Direct fetch body size: " . strlen($res->getBody()) . " bytes\n\n";

// Now test the proxy endpoint itself
echo "Testing proxy endpoint...\n";
try {
    $res2 = $client->request('GET', $proxyUrl, ['http_errors' => false]);
    echo "Proxy fetch status: " . $res2->getStatusCode() . "\n";
    echo "Proxy fetch content-type: " . $res2->getHeaderLine('Content-Type') . "\n";
    echo "Proxy fetch body size: " . strlen($res2->getBody()) . " bytes\n";
} catch (Exception $e) {
    echo "Proxy fetch error: " . $e->getMessage() . "\n";
}
