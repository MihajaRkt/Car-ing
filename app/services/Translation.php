<?php

declare(strict_types=1);

namespace app\services;

/**
 * Façade de compatibilité : tout passe par t() / current_language()
 * définis dans app/lang/translations.php (chargé par le bootstrap).
 */
class Translation
{
    private static array $availableLanguages = ['fr', 'en'];

    public static function init(string $language = 'fr'): void
    {
        self::setLanguage($language);
    }

    public static function getCurrentLanguage(): string
    {
        return \current_language();
    }

    public static function getAvailableLanguages(): array
    {
        return self::$availableLanguages;
    }

    public static function t(string $key): string
    {
        return \t($key);
    }

    public static function setLanguage(string $language): bool
    {
        if (!in_array($language, self::$availableLanguages, true)) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
                $_SESSION['user']['language'] = $language;
            } else {
                $_SESSION['language'] = $language;
            }
        }

        $GLOBALS['current_lang'] = $language;

        return true;
    }
}
