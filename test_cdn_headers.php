<?php
require 'vendor/autoload.php';

$link = 'https://lh3.googleusercontent.com/drive-storage/AJQWtBN5yK7PNN-z3Qbi48rNd5RkEeEhcH9uzIgpUqtBgKTHMrh8jC47fUXporkgmYwac_ECR7iLg7vbvrbMfglw-TiIIWhFdDqHNfdOPm7NsYdlJONWJA=s600';

$guzzle = new \GuzzleHttp\Client();
try {
    $res = $guzzle->request('GET', $link, [
        'headers' => [
            'Referer' => 'http://localhost:8000/',
            'Origin' => 'http://localhost:8000',
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
        ],
        'http_errors' => false
    ]);
    
    echo "Status: " . $res->getStatusCode() . "\n";
    echo "Content-Type: " . $res->getHeaderLine('Content-Type') . "\n";
    echo "Content-Length: " . $res->getHeaderLine('Content-Length') . "\n";
    if ($res->getStatusCode() != 200) {
        echo "Body: " . substr($res->getBody(), 0, 500) . "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
