<?php

use App\Services\LanguageService;

if (!function_exists('validateMaxUploadSize')) {
    /**
     * Validate uploaded file(s) against max size from env.
     *
     * @param string $fieldName The input field name
     * @param int|null $maxSizeMb Optional override in MB (default: from env MEDIA_SIZE)
     * @return array|null Returns ['error' => true, 'message' => string] if invalid, or null if valid
     */
    function validateMaxUploadSize(string $fieldName, ?int $maxSizeMb = null): ?array
    {
        $maxSizeMb = $maxSizeMb ?? (int) env('MEDIA_SIZE', 2);
        $maxSize   = $maxSizeMb * 1024 * 1024;

        $request = \Config\Services::request();
        $files   = $request->getFileMultiple($fieldName);

        if (!empty($files)) {
            foreach ($files as $file) {
                if ($file->getSize() > $maxSize) {
                    // Return translation key and parameters instead of final message
                    return [
                        'error'   => true,
                        'message_key' => 'errors.file_size_exceeded',
                        'params' => [
                            'file->getClientName()' => $file->getClientName(),
                            'maxSizeMb' => $maxSizeMb
                        ]
                    ];
                }
            }
        }

        return null; // all good
    }
}