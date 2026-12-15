<?php

/**
 * Système de traduction de l'application.
 *
 * Source de vérité : fr.php et en.php (mêmes clés dans les deux fichiers).
 * Ce fichier ne contient que la logique : il est chargé une fois par requête
 * depuis app/config/bootstrap.php, donc t() est disponible partout
 * (vues, contrôleurs, middlewares).
 */

declare(strict_types=1);

if (!function_exists('available_languages')) {
    /**
     * Langues supportées => libellé affiché dans le sélecteur.
     */
    function available_languages(): array
    {
        return ['fr' => 'Français', 'en' => 'English'];
    }
}

if (!function_exists('current_language')) {
    /**
     * Langue courante de la requête : préférence utilisateur en session,
     * puis choix invité en session, puis global, sinon français.
     */
    function current_language(): string
    {
        $lang = $_SESSION['user']['language']
            ?? $_SESSION['language']
            ?? ($GLOBALS['current_lang'] ?? null)
            ?? 'fr';

        $lang = is_string($lang) ? strtolower(trim($lang)) : 'fr';

        return array_key_exists($lang, available_languages()) ? $lang : 'fr';
    }
}

if (!function_exists('translation_catalogue')) {
    /**
     * Catalogue d'une langue, chargé une seule fois par requête.
     */
    function translation_catalogue(string $language): array
    {
        static $catalogues = [];

        if (!isset($catalogues[$language])) {
            $file = __DIR__ . DIRECTORY_SEPARATOR . $language . '.php';
            $catalogues[$language] = is_file($file) ? (array) require $file : [];
        }

        return $catalogues[$language];
    }
}

if (!function_exists('t')) {
    /**
     * Traduit une clé dans la langue courante.
     *
     * Repli : clé absente de la langue courante => français => clé elle-même.
     */
    function t(string $key): string
    {
        $language = current_language();
        $catalogue = translation_catalogue($language);

        if (array_key_exists($key, $catalogue)) {
            return (string) $catalogue[$key];
        }

        if ($language !== 'fr') {
            $french = translation_catalogue('fr');
            if (array_key_exists($key, $french)) {
                return (string) $french[$key];
            }
        }

        return $key;
    }
}
