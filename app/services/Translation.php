<?php

declare(strict_types=1);

namespace app\services;

class Translation
{
    private static array $translations = [];
    private static string $currentLanguage = 'fr';
    private static array $availableLanguages = ['fr', 'en'];

    public static function init(string $language = 'fr'): void
    {
        $language = in_array($language, self::$availableLanguages, true) ? $language : 'fr';
        self::$currentLanguage = $language;
        
        if (!isset(self::$translations[$language])) {
            $file = __DIR__ . '/../lang/' . $language . '.php';
            if (file_exists($file)) {
                self::$translations[$language] = require $file;
            } else {
                self::$translations[$language] = [];
            }
        }
    }

    public static function getCurrentLanguage(): string
    {
        return self::$currentLanguage;
    }

    public static function getAvailableLanguages(): array
    {
        return self::$availableLanguages;
    }

    public static function t(string $key): string
    {
        $lang = self::$currentLanguage;
        if (isset(self::$translations[$lang][$key])) {
            return self::$translations[$lang][$key];
        }
        // Fallback to French
        if ($lang !== 'fr' && isset(self::$translations['fr'][$key])) {
            return self::$translations['fr'][$key];
        }
        return $key;
    }

    public static function setLanguage(string $language): bool
    {
        if (!in_array($language, self::$availableLanguages, true)) {
            return false;
        }
        self::$currentLanguage = $language;
        if (!isset(self::$translations[$language])) {
            $file = __DIR__ . '/../lang/' . $language . '.php';
            if (file_exists($file)) {
                self::$translations[$language] = require $file;
            } else {
                self::$translations[$language] = [];
            }
        }
        return true;
    }
}