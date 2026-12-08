<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use RuntimeException;

final class AppSettingModel
{
    private const DEFAULT_PAGE_SIZE = 10;
    private const MAX_PAGE_SIZE = 100;
    private const DEFAULT_AUTH_EXPIRES_DELAY = 900;
    private const MIN_AUTH_EXPIRES_DELAY = 60;
    private const MAX_AUTH_EXPIRES_DELAY = 86400;

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS app_settings (
                setting_key TEXT PRIMARY KEY,
                setting_value TEXT NOT NULL
            )'
        );
    }

    public function getPaginationPageSize(): int
    {
        return $this->readIntegerSetting(
            'pagination_page_size',
            self::DEFAULT_PAGE_SIZE,
            1,
            self::MAX_PAGE_SIZE
        );
    }

    /**
     * Durée de validité d'une session authentifiée, en secondes.
     *
     * Clé de configuration : auth_expires_at.
     */
    public function getAuthExpiresDelay(): int
    {
        return $this->readIntegerSetting(
            'auth_expires_at',
            self::DEFAULT_AUTH_EXPIRES_DELAY,
            self::MIN_AUTH_EXPIRES_DELAY,
            self::MAX_AUTH_EXPIRES_DELAY
        );
    }

    /**
     * Lit un réglage entier ; crée la ligne avec la valeur par défaut si elle
     * n'existe pas encore (une seule écriture, puis lecture seule).
     *
     * @throws RuntimeException Si la valeur en base est absente du domaine valide.
     */
    private function readIntegerSetting(string $key, int $default, int $min, int $max): int
    {
        $stmt = $this->db->prepare(
            'SELECT setting_value FROM app_settings WHERE setting_key = :setting_key'
        );
        $stmt->execute([':setting_key' => $key]);
        $raw = $stmt->fetchColumn();

        if ($raw === false) {
            $insert = $this->db->prepare(
                'INSERT OR IGNORE INTO app_settings (setting_key, setting_value)
                 VALUES (:setting_key, :setting_value)'
            );
            $insert->execute([
                ':setting_key' => $key,
                ':setting_value' => (string) $default,
            ]);
            $raw = (string) $default;
        }

        $value = filter_var($raw, FILTER_VALIDATE_INT);

        if ($value === false || $value < $min || $value > $max) {
            throw new RuntimeException(
                sprintf('La configuration %s doit être un entier entre %d et %d.', $key, $min, $max)
            );
        }

        return $value;
    }
}
