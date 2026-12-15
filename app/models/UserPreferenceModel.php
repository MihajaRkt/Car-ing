<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class UserPreferenceModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM UserPreference WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function getLanguage(int $userId): string
    {
        $pref = $this->getByUserId($userId);
        return $pref['language'] ?? 'fr';
    }

    public function getNotificationsEnabled(int $userId): bool
    {
        $pref = $this->getByUserId($userId);
        return ($pref['notifications_enabled'] ?? 1) === 1;
    }

    public function setLanguage(int $userId, string $language): void
    {
        $this->ensureRecord($userId);
        $stmt = $this->db->prepare('UPDATE UserPreference SET language = :language, updated_at = CURRENT_TIMESTAMP WHERE user_id = :user_id');
        $stmt->execute([':language' => $language, ':user_id' => $userId]);
    }

    public function setNotificationsEnabled(int $userId, bool $enabled): void
    {
        $this->ensureRecord($userId);
        $stmt = $this->db->prepare('UPDATE UserPreference SET notifications_enabled = :enabled, updated_at = CURRENT_TIMESTAMP WHERE user_id = :user_id');
        $stmt->execute([':enabled' => $enabled ? 1 : 0, ':user_id' => $userId]);
    }

    public function getAll(int $userId): array
    {
        $pref = $this->getByUserId($userId);
        if ($pref === null) {
            return [
                'language' => 'fr',
                'notifications_enabled' => true,
            ];
        }
        return [
            'language' => $pref['language'],
            'notifications_enabled' => (bool) $pref['notifications_enabled'],
        ];
    }

    private function ensureRecord(int $userId): void
    {
        $stmt = $this->db->prepare('SELECT 1 FROM UserPreference WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $userId]);
        if ($stmt->fetchColumn() === false) {
            $stmt = $this->db->prepare('INSERT INTO UserPreference (user_id, language, notifications_enabled) VALUES (:user_id, \'fr\', 1)');
            $stmt->execute([':user_id' => $userId]);
        }
    }
}