<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

class GoogleDriveService
{
    protected $client;
    protected $service;

    public function __construct()
    {
        $this->client = new Client();

        // Cek jika kredensial di set di env
        $credentialsPath = storage_path('app/google-service-account.json');

        if (file_exists($credentialsPath)) {
            $this->client->setAuthConfig($credentialsPath);
        }

        $this->client->addScope(Drive::DRIVE);

        $this->service = new Drive($this->client);
    }

    /**
     * Dapatkan daftar file gambar dalam folder
     */
    public function getFilesInFolder($folderId)
    {
        $optParams = [
            'q' => "'$folderId' in parents and mimeType contains 'image/' and trashed=false",
            'fields' => 'nextPageToken, files(id, name, thumbnailLink, webContentLink, size)',
            'pageSize' => 1000
        ];

        try {
            $files = [];
            $pageToken = null;
            
            do {
                if ($pageToken) {
                    $optParams['pageToken'] = $pageToken;
                }
                
                $results = $this->service->files->listFiles($optParams);
                
                foreach ($results->getFiles() as $file) {
                    $files[] = [
                        'id' => $file->id,
                        'name' => $file->name,
                        'thumbnailLink' => $file->thumbnailLink,
                        'webContentLink' => $file->webContentLink,
                        'size' => $file->size,
                    ];
                }
                
                $pageToken = $results->getNextPageToken();
            } while ($pageToken != null);

            return $files;
        } catch (\Exception $e) {
            // Tangani error, misal jika folder tidak ditemukan atau tidak ada akses
            throw new \Exception("Gagal mengakses folder Google Drive. Pastikan folder dibagikan ke Service Account. Error: " . $e->getMessage());
        }
    }

    /**
     * Membuat folder baru di dalam parent folder
     */
    public function createFolder($folderName, $parentFolderId)
    {
        $fileMetadata = new DriveFile([
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => [$parentFolderId]
        ]);

        try {
            $folder = $this->service->files->create($fileMetadata, [
                'fields' => 'id'
            ]);
            return $folder->id;
        } catch (\Exception $e) {
            throw new \Exception("Gagal membuat folder di Google Drive. Error: " . $e->getMessage());
        }
    }

    /**
     * Membuat shortcut (pintasan) file ke folder tujuan untuk menghemat kuota
     */
    public function createShortcut($fileId, $fileName, $destinationFolderId)
    {
        $fileMetadata = new DriveFile([
            'name' => $fileName,
            'mimeType' => 'application/vnd.google-apps.shortcut',
            'shortcutDetails' => [
                'targetId' => $fileId
            ],
            'parents' => [$destinationFolderId]
        ]);

        try {
            $shortcut = $this->service->files->create($fileMetadata, [
                'fields' => 'id'
            ]);
            return $shortcut->id;
        } catch (\Exception $e) {
            throw new \Exception("Gagal membuat shortcut untuk file $fileId. Error: " . $e->getMessage());
        }
    }
}
