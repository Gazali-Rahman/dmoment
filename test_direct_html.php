<?php
require 'vendor/autoload.php';

$client = new Google\Client();
$credentialsPath = __DIR__ . '/storage/app/google-service-account.json';
$client->setAuthConfig($credentialsPath);
$client->addScope(Google\Service\Drive::DRIVE);
$service = new Google\Service\Drive($client);

$results = $service->files->listFiles([
    'q' => "'1vLQkXUV5D9OLtkzYyy_LGarr_TErivTD' in parents and mimeType contains 'image/' and trashed=false",
    'fields' => 'files(id, name, thumbnailLink)',
    'pageSize' => 5
]);

$html = "<html><body><h1>Direct Image Test</h1>\n";
foreach ($results->getFiles() as $file) {
    $thumb = $file->thumbnailLink;
    $hd = str_replace('=s220', '=s600', $thumb);
    $html .= "<h3>" . $file->name . "</h3>\n";
    $html .= "<img src='" . $hd . "' style='border: 2px solid red;' />\n";
}
$html .= "</body></html>";

file_put_contents('public/test_direct.html', $html);
echo "HTML written to public/test_direct.html\n";
