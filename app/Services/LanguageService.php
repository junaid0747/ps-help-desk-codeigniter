<?php

namespace App\Services;

use Config\Services;

class LanguageService
{
    protected $supportedLanguages = ['en', 'pt', 'de', 'es', 'fr', 'it', 'nl', 'ru'];
    protected $defaultLanguage = 'en';

    /**
     * Get language (priority: passed param > header > default)
     */
    public function getLanguage(?string $userLang = null): string
    {
        // If explicitly provided (e.g., from DB)
        if (!empty($userLang) && in_array($userLang, $this->supportedLanguages)) {
            return $userLang;
        }

        // Try from request header
        $request = Services::request();
        $langHeader = $request->getHeader('Accept-Language');
        if (!empty($langHeader) && !empty($langHeader->getValue())) {
            $headerLang = substr($langHeader->getValue(), 0, 2);
            if (in_array($headerLang, $this->supportedLanguages)) {
                return $headerLang;
            }
        }

        // Fallback
        return $this->defaultLanguage;
    }

    /**
     * Translate given key into the proper language
     */
    public function translate(string $key, array $params = [], ?string $userLang = null): string
    {
        $lang = $this->getLanguage($userLang);

        $langFile = lang('App.' . $key, [], $lang);

        // If translation not found, try default language
        if ($langFile === $key && $lang !== $this->defaultLanguage) {
            $langFile = lang('App.' . $key, [], $this->defaultLanguage);
        }

        // If still not found, return the key
        if ($langFile === 'App.' . $key) {
            return $key;
        }

        // Replace parameters if any
        if (!empty($params)) {
            foreach ($params as $param => $value) {
                $langFile = str_replace('{$' . $param . '}', $value, $langFile);
            }
        }

        return $langFile;
    }

    public function getSupportedLanguages(): array
    {
        return $this->supportedLanguages;
    }
}
