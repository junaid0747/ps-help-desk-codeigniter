<?php

namespace App\Libraries;

use Config\Storage;
use DateTime;
use DateTimeZone;
use MicrosoftAzure\Storage\Blob\BlobRestProxy;
use MicrosoftAzure\Storage\Blob\BlobSharedAccessSignatureHelper;

//  use MicrosoftAzure\Storage\Common\Models\SharedAccessSignatureHelper;

class UploadService
{
    protected Storage $config; // ✅ Add type hint
    protected $request;

    public function __construct()
    {
        $this->config = config('Storage');
        $this->request = \Config\Services::request();
    }

    public function uploadImages(string $fieldName)
    {
        $storage = $this->config->type;

        return $storage === 'azure'
            ? $this->uploadToAzure($fieldName)
            : $this->uploadToLocal($fieldName);
    }

    protected function uploadToLocal($fieldName)
{
    $files = $this->request->getFiles();
    if (!isset($files[$fieldName])) return false;

    $fieldFiles = is_array($files[$fieldName]) ? $files[$fieldName] : [$files[$fieldName]];
    $uploadedFiles = [];

    // Allowed mime type prefixes
    $allowedMimePrefixes = ['image/', 'application/', 'video/', 'audio/', 'text/'];

    foreach ($fieldFiles as $file) {
        if (!$file->isValid()) continue;

        $mimeType  = $file->getClientMimeType();
        $extension = strtolower($file->getExtension());

        if ($mimeType === 'application/octet-stream') {
            $mimeType = $this->getMimeTypeFromExtension($extension);
        }

        // ✅ Check if mime type is in allowed categories
        $isAllowed = false;
        foreach ($allowedMimePrefixes as $prefix) {
            if (strpos($mimeType, $prefix) === 0) {
                $isAllowed = true;
                break;
            }
        }

        if (!$isAllowed) continue;

        // ✅ File size limit (e.g., 50 MB instead of 10 MB for docs/videos)
        if ($file->getSize() > 50 * 1024 * 1024) continue;

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads', $newName);

        $uploadedFiles[] = [
            'file_name'          => $newName,
            'file_type'          => $mimeType,
            'file_size'          => $file->getSize(),
            'file_original_name' => $file->getName(),
            'storage_type'       => 'local'
        ];
    }

    return $uploadedFiles ?: false;
}


    protected function uploadToAzure($fieldName)
    {
        $files = $this->request->getFiles();
        if (!isset($files[$fieldName])) return false;

        $fieldFiles = is_array($files[$fieldName]) ? $files[$fieldName] : [$files[$fieldName]];
        $uploadedFiles = [];

        foreach ($fieldFiles as $file) {
            if (!$file->isValid()) continue;

            $blobName = $file->getRandomName();
            $content = file_get_contents($file->getTempName());

            if ($this->uploadBlobToAzure($blobName, $content, $file->getClientMimeType())) {
                $uploadedFiles[] = [
                    'file_name' => $blobName,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'file_original_name' => $file->getName(),
                    'storage_type' => 'azure'
                ];
            }
        }

        return $uploadedFiles ?: false;
    }

    protected function uploadBlobToAzure($blobName, $content, $mimeType)
    {
        $connectionString = getenv('AZURE_STORAGE_CONNECTION_STRING');
        $containerName = getenv('AZURE_STORAGE_CONTAINER');

        try {
            $blobClient = BlobRestProxy::createBlobService($connectionString);
            $blobClient->createBlockBlob($containerName, $blobName, $content);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Azure upload failed: ' . $e->getMessage());
            return false;
        }
    }

    protected function getMimeTypeFromExtension($extension)
{
    $mimeTypes = [
        // Images
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'png'   => 'image/png',
        'gif'   => 'image/gif',
        'webp'  => 'image/webp',
        'jfif'  => 'image/jpeg',
        'bmp'   => 'image/bmp',
        'tiff'  => 'image/tiff',
        'heic'  => 'image/heic',
        'heif'  => 'image/heif',
        'dng'   => 'image/x-adobe-dng',

        // Documents
        'pdf'   => 'application/pdf',
        'doc'   => 'application/msword',
        'docx'  => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls'   => 'application/vnd.ms-excel',
        'xlsx'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt'   => 'application/vnd.ms-powerpoint',
        'pptx'  => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'txt'   => 'text/plain',
        'csv'   => 'text/csv',
        'rtf'   => 'application/rtf',

        // Archives
        'zip'   => 'application/zip',
        'rar'   => 'application/vnd.rar',
        '7z'    => 'application/x-7z-compressed',
        'tar'   => 'application/x-tar',
        'gz'    => 'application/gzip',

        // Audio
        'mp3'   => 'audio/mpeg',
        'wav'   => 'audio/wav',
        'ogg'   => 'audio/ogg',
        'm4a'   => 'audio/mp4',

        // Video
        'mp4'   => 'video/mp4',
        'mov'   => 'video/quicktime',
        'avi'   => 'video/x-msvideo',
        'mkv'   => 'video/x-matroska',
        'wmv'   => 'video/x-ms-wmv',
        'flv'   => 'video/x-flv',
        'webm'  => 'video/webm',
    ];

    $extension = strtolower($extension);

    return $mimeTypes[$extension] ?? 'application/octet-stream';
}


   

    public function generateAzureBlobSasUrl(string $blobName, int $expiryMinutes = 60): string
    {
        $accountName = env('AZURE_STORAGE_ACCOUNT_NAME');
        $accountKey  = env('AZURE_STORAGE_KEY');
        $container   = env('AZURE_STORAGE_CONTAINER');
        $sasVersion  = '2020-02-10';

        $this->validateBlobName($blobName);
        $currentTime = gmdate('Y-m-d\TH:i:s\Z');
        $startStr  = gmdate('Y-m-d\TH:i:s\Z', time() - 300); // 5 minutes ago
        $expiryStr = gmdate('Y-m-d\TH:i:s\Z', time() + ($expiryMinutes * 60));

        $sasHelper = new BlobSharedAccessSignatureHelper($accountName, $accountKey);

        $sasToken = $sasHelper->generateBlobServiceSharedAccessSignatureToken(
            'b',                         // resourceType: "blob"
            "$container/$blobName",     // resourceName
            'r',                         // permissions: read
            $expiryStr,                  // ✅ expiry time first!
        );


        return "https://$accountName.blob.core.windows.net/$container/$blobName?$sasToken";
    }




    protected function validateBlobName(string $blobName): void
    {
        if (preg_match('/\.\.|\/\/|^\/|\/$/', $blobName)) {
            throw new \InvalidArgumentException('Invalid blob name');
        }
    }

     // public function generateAzureBlobSasUrl(string $blobName, int $expiryMinutes = 60): string
    // {
    //     $this->validateBlobName($blobName);

    //     // ✅ Instead of returning a SAS URL, return your fixed local proxy path
    //     return base_url('storage/images/' . urlencode($blobName));
    // }

    // public function generateAzureBlobSasTemporaryUrl(string $blobName, int $expiryMinutes = 5): string
    // {
    //     $accountName = env('AZURE_STORAGE_ACCOUNT_NAME');
    //     $accountKey  = env('AZURE_STORAGE_KEY');
    //     $container   = env('AZURE_STORAGE_CONTAINER');

    //     $expiryStr = gmdate('Y-m-d\TH:i:s\Z', time() + ($expiryMinutes * 60));

    //     $sasHelper = new BlobSharedAccessSignatureHelper($accountName, $accountKey);

    //     $sasToken = $sasHelper->generateBlobServiceSharedAccessSignatureToken(
    //         'b',
    //         "$container/$blobName",
    //         'r',
    //         $expiryStr
    //     );

    //     return "https://$accountName.blob.core.windows.net/$container/$blobName?$sasToken";
    // }
}
