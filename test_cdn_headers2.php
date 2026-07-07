<?php
require 'vendor/autoload.php';

$link = 'https://lh3.googleusercontent.com/drive-storage/AJQWtBN5yK7PNN-z3Qbi48rNd5RkEeEhcH9uzIgpUqtBgKTHMrh8jC47fUXporkgmYwac_ECR7iLg7vbvrbMfglw-TiIIWhFdDqHNfdOPm7NsYdlJONWJA=s600';

$guzzle = new \GuzzleHttp\Client();
try {
    $res = $guzzle->request('GET', $link, [
        'headers' => [
        ],
        'http_errors' => false
    ]);
    
    echo "NO HEADERS - Status: " . $res->getStatusCode() . "\n";
} catch (\Exception $e) {}

try {
    $res = $guzzle->request('GET', $link, [
        'headers' => [
            'Referer' => 'http://localhost:8000/'
        ],
        'http_errors' => false
    ]);
    
    echo "WITH REFERER - Status: " . $res->getStatusCode() . "\n";
} catch (\Exception $e) {}

try {
    $res = $guzzle->request('GET', $link, [
        'headers' => [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
        ],
        'http_errors' => false
    ]);
    
    echo "WITH USER-AGENT - Status: " . $res->getStatusCode() . "\n";
} catch (\Exception $e) {}
