<?php

namespace app\models;

use Flight;
use PDO;

class TypeEntretienModel
{
    private const DEFAULT_PRICES = [
        1 => 150000,
        2 => 250000,
        3 => 450000,
        4 => 80000,
        5 => 350000,
        6 => 300000,
        7 => 180000,
    ];

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        $this->ensurePriceColumn();
        $this->ensureDeletedAtColumn();
    }

    private function ensurePriceColumn(): void
    {
        $columns = $this->db->query('PRAGMA table_info(typeEntretien)')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            if (($column['name'] ?? null) === 'prix') {
                return;
            }
        }

        $this->db->exec(
            'ALTER TABLE typeEntretien
             ADD COLUMN prix INTEGER NOT NULL DEFAULT 0 CHECK (prix >= 0)'
        );
        $stmt = $this->db->prepare('UPDATE typeEntretien SET prix = :prix WHERE id = :id');
        foreach (self::DEFAULT_PRICES as $id => $price) {
            $stmt->execute([':prix' => $price, ':id' => $id]);
        }
    }

    private function ensureDeletedAtColumn(): void
    {
        $columns = $this->db->query('PRAGMA table_info(typeEntretien)')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            if (($column['name'] ?? null) === 'deleted_at') {
                return;
            }
        }

        $this->db->exec('ALTER TABLE typeEntretien ADD COLUMN deleted_at INTEGER');
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM typeEntretien WHERE deleted_at IS NULL ORDER BY id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM typeEntretien WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    /** @return array<int, array<string, mixed>> */
    public function getDeleted(): array
    {
        $stmt = $this->db->query(
            'SELECT t.*,
                    (SELECT COUNT(*) FROM entretienVehicule ev WHERE ev.typeEntretien = t.id) AS linked_count
             FROM typeEntretien t
             WHERE t.deleted_at IS NOT NULL
             ORDER BY t.deleted_at DESC, t.id DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getDeletedById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*,
                    (SELECT COUNT(*) FROM entretienVehicule ev WHERE ev.typeEntretien = t.id) AS linked_count
             FROM typeEntretien t
             WHERE t.id = ? AND t.deleted_at IS NOT NULL'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $row;
    }

    public function countDeleted(): int
    {
        return (int) $this->db->query(
            'SELECT COUNT(*) FROM typeEntretien WHERE deleted_at IS NOT NULL'
        )->fetchColumn();
    }

    public function countLinkedEntretiens(int $id): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM entretienVehicule WHERE typeEntretien = ?'
        );
        $stmt->execute([$id]);

        return (int) $stmt->fetchColumn();
    }

    /** @param array{libelle:string, description:string, temps_estimation:string, prix:int} $values */
    public function create(array $values): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO typeEntretien (libelle, description, temps_estimation, prix)
             VALUES (:libelle, :description, :temps_estimation, :prix)'
        );
        $stmt->execute([
            ':libelle' => $values['libelle'],
            ':description' => $values['description'],
            ':temps_estimation' => $values['temps_estimation'],
            ':prix' => $values['prix'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function moveToTrash(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE typeEntretien SET deleted_at = ? WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([time(), $id]);

        return $stmt->rowCount() === 1;
    }

    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE typeEntretien SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL'
        );
        $stmt->execute([$id]);

        return $stmt->rowCount() === 1;
    }

    public function deletePermanently(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM typeEntretien
             WHERE id = ? AND deleted_at IS NOT NULL
               AND NOT EXISTS (
                   SELECT 1 FROM entretienVehicule ev WHERE ev.typeEntretien = typeEntretien.id
               )'
        );
        $stmt->execute([$id]);

        return $stmt->rowCount() === 1;
    }
}
