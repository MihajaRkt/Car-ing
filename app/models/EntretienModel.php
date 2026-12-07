<?php

namespace app\models;

use Flight;
use PDO;

class EntretienModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getEntretiens(int $userId, string $search, int $limit, int $offset): array
    {
        $params = [':user_id' => $userId];
        $searchClause = $this->searchClause($search, $params);
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, s.libelle AS statut, t.libelle AS type
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             WHERE ev.id_user = :user_id' . $searchClause . '
             ORDER BY ev.dateEntretien DESC, ev.id DESC'
            . ' LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        foreach ($params as $placeholder => $value) {
            if ($placeholder !== ':user_id') {
                $stmt->bindValue($placeholder, $value, PDO::PARAM_STR);
            }
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countEntretiens(int $userId, string $search): int
    {
        $params = [':user_id' => $userId];
        $searchClause = $this->searchClause($search, $params);
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             WHERE ev.id_user = :user_id' . $searchClause
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        foreach ($params as $placeholder => $value) {
            if ($placeholder !== ':user_id') {
                $stmt->bindValue($placeholder, $value, PDO::PARAM_STR);
            }
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function getEntretienId(int $id, int $userId)
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, c.libelle AS categorie,
                    m.libelle AS marque, s.libelle AS statut, t.libelle AS type
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             WHERE ev.id = :id AND ev.id_user = :user_id'
        );
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function create(int $vehicule, string $dateEntretien, int $typeEntretien, int $userId, int $statutEntretien = 1): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO entretienVehicule (vehicule, dateEntretien, typeEntretien, statutEntretien, id_user)
             VALUES (:vehicule, :dateEntretien, :typeEntretien, :statutEntretien, :id_user)'
        );
        $stmt->execute([
            ':vehicule' => $vehicule,
            ':dateEntretien' => $dateEntretien,
            ':typeEntretien' => $typeEntretien,
            ':statutEntretien' => $statutEntretien,
            ':id_user' => $userId,
        ]);

        return (int) $this->db->lastInsertId();
    }

    private function searchClause(string $search, array &$params): string
    {
        $search = trim($search);
        if ($search === '') {
            return '';
        }

        $pattern = '%' . $search . '%';
        $params[':search_vehicle'] = $pattern;
        $params[':search_type'] = $pattern;
        $params[':search_status'] = $pattern;
        $params[':search_date'] = $pattern;

        return ' AND (
            v.nom LIKE :search_vehicle
            OR t.libelle LIKE :search_type
            OR s.libelle LIKE :search_status
            OR ev.dateEntretien LIKE :search_date
        )';
    }
}
