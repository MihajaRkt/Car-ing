<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class AuditLogModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function log(?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void
    {
        try {
            $this->logRequired($userId, $action, $entityType, $entityId, $details);
        } catch (\Throwable $e) {
            // Silently fail to not break main flow
            error_log('AuditLog failed: ' . $e->getMessage());
        }
    }

    public function logRequired(?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO AuditLog (user_id, action, entity_type, entity_id, details)
             VALUES (:user_id, :action, :entity_type, :entity_id, :details)'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':action' => $action,
            ':entity_type' => $entityType,
            ':entity_id' => $entityId,
            ':details' => $details,
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(?string $action, ?int $userId, ?string $startDate, ?string $endDate, int $limit, int $offset): array
    {
        $conditions = [];
        $params = [];

        if ($action !== null && $action !== '') {
            $conditions[] = 'action = :action';
            $params[':action'] = $action;
        }
        if ($userId !== null) {
            $conditions[] = 'user_id = :user_id';
            $params[':user_id'] = $userId;
        }
        if ($startDate !== null && $startDate !== '') {
            $conditions[] = 'date(created_at) >= :start_date';
            $params[':start_date'] = $startDate;
        }
        if ($endDate !== null && $endDate !== '') {
            $conditions[] = 'date(created_at) <= :end_date';
            $params[':end_date'] = $endDate;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $stmt = $this->db->prepare(
            'SELECT a.*, u.prenom, u.nom, u.email
             FROM AuditLog a
             LEFT JOIN users u ON u.id = a.user_id' . $where . '
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $placeholder => $value) {
            $stmt->bindValue($placeholder, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(?string $action, ?int $userId, ?string $startDate, ?string $endDate): int
    {
        $conditions = [];
        $params = [];

        if ($action !== null && $action !== '') {
            $conditions[] = 'action = :action';
            $params[':action'] = $action;
        }
        if ($userId !== null) {
            $conditions[] = 'user_id = :user_id';
            $params[':user_id'] = $userId;
        }
        if ($startDate !== null && $startDate !== '') {
            $conditions[] = 'date(created_at) >= :start_date';
            $params[':start_date'] = $startDate;
        }
        if ($endDate !== null && $endDate !== '') {
            $conditions[] = 'date(created_at) <= :end_date';
            $params[':end_date'] = $endDate;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM AuditLog a' . $where
        );
        foreach ($params as $placeholder => $value) {
            $stmt->bindValue($placeholder, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** @return array<int, string> */
    public function getDistinctActions(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT action FROM AuditLog ORDER BY action');
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'action');
    }
}
