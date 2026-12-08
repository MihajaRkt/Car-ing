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

    public function getAll()
    {
        $stmt = $this->db->prepare("select * from typeEntretien");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM typeEntretien WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }
}
