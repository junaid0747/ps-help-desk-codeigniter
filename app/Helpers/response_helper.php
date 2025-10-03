<?php

use App\Services\LanguageService;

if (!function_exists('apiResponse')) {
    function apiResponse($status, string $message, $data = null, int $code = 200 ,$params = [])
    {
        $languageService = new LanguageService();
        
        // Translate the message
        $translatedMessage = $languageService->translate($message, $params);

        return \Config\Services::response()
            ->setStatusCode($code)
            ->setJSON([
                'status' => $status,
                'message' => $translatedMessage,
                'data' => $data
            ]);
    }
}
