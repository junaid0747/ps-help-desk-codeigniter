<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ImageController extends Controller
{
    // public function serveImage($blobName)
    // {
    //     // Decode and validate
    //     $blobName = urldecode($blobName);

    //     if (preg_match('/\.\.|\/\/|^\/|\/$/', $blobName)) {
    //         return $this->response->setStatusCode(400)->setBody('Invalid image path.');
    //     }

    //     // 👇 Here is where you call it
    //     $uploadService = new \App\Libraries\UploadService();
    //     $sasUrl = $uploadService->generateAzureBlobSasTemporaryUrl($blobName, 5); // ⏱ 5-minute expiry

    //     $imageContent = @file_get_contents($sasUrl);

    //     if (!$imageContent) {
    //         return $this->response->setStatusCode(404)->setBody('Image not found.');
    //     }

    //     // Optional: infer mime type
    //     $mime = $this->guessMime($blobName);

    //     return $this->response
    //         ->setHeader('Content-Type', $mime)
    //         ->setHeader('Cache-Control', 'public, max-age=31536000') // browser cache for 1 year
    //         ->setBody($imageContent);
    // }

    // protected function guessMime($filename): string
    // {
    //     $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    //     return match ($ext) {
    //         'jpg', 'jpeg' => 'image/jpeg',
    //         'png'         => 'image/png',
    //         'gif'         => 'image/gif',
    //         'webp'        => 'image/webp',
    //         'svg'         => 'image/svg+xml',
    //         default       => 'application/octet-stream',
    //     };
    // }
}
