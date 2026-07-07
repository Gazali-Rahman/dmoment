<?php
require 'vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$thumbnailLink = 'https://lh3.googleusercontent.com/drive-storage/AJQWtBNghsnbqnYke2LHBZDZT7GsugT6BIKtHNYrk0U-rgqPaAMWb9qnKJjHEkudT1YUn-fPmjkcytAlowK3Enm3H1uUHFUFGhag7EC6klqn7xFnGsHg-eI=s220';
$base64 = base64_encode($thumbnailLink);

echo "Base64 encoded link: $base64\n\n";

// Test the route definition
echo "Route URL: " . route('drive.proxy', $base64) . "\n";
