<?php
require 'vendor/autoload.php';

$link = 'https://lh3.googleusercontent.com/drive-storage/AJQWtBN5yK7PNN-z3Qbi48rNd5RkEeEhcH9uzIgpUqtBgKTHMrh8jC47fUXporkgmYwac_ECR7iLg7vbvrbMfglw-TiIIWhFdDqHNfdOPm7NsYdlJONWJA=s600';

$guzzle = new \GuzzleHttp\Client();
try {
    $res = $guzzle->request('GET', $link, [
        'headers' => [
            'Referer' => '' // Empty referer
        ],
        'http_errors' => false
    ]);
    
    echo "EMPTY REFERER - Status: " . $res->getStatusCode() . "\n";
} catch (\Exception $e) {}
