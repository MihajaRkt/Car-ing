<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use RuntimeException;

final class AppSettingModel
{
    private const DEFAULT_PAGE_SIZE = 10;
    private const MAX_PAGE_SIZE = 100;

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
        $stmt = $this->db->prepare(
            'INSERT OR IGNORE INTO app_settings (setting_key, setting_value)
             VALUES (:setting_key, :setting_value)'
        );
        $stmt->execute([
            ':setting_key' => 'pagination_page_size',
            ':setting_value' => (string) self::DEFAULT_PAGE_SIZE,
        ]);
    }

    public function getPaginationPageSize(): int
    {
        $stmt = $this->db->prepare(
            'SELECT setting_value FROM app_settings WHERE setting_key = :setting_key'
        );
        $stmt->execute([':setting_key' => 'pagination_page_size']);
        $value = $stmt->fetchColumn();
        $pageSize = filter_var($value, FILTER_VALIDATE_INT);

        if ($pageSize === false || $pageSize < 1 || $pageSize > self::MAX_PAGE_SIZE) {
            throw new RuntimeException(
                'La configuration pagination_page_size doit être un entier entre 1 et '
                . self::MAX_PAGE_SIZE . '.'
            );
        }

        return $pageSize;
    }
}
