<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class VehiculeModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->ensureEtatColumn();
    }

    private function ensureEtatColumn(): void
    {
        $columns = $this->db->query('PRAGMA table_info(vehicule)')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            if (($column['name'] ?? null) === 'etat') {
                return;
            }
        }

        $this->db->exec(
            "ALTER TABLE vehicule
             ADD COLUMN etat TEXT NOT NULL DEFAULT 'actif'
             CHECK (etat IN ('actif', 'supprime'))"
        );
    }

    private function ensureMatriculeColumn(): void
    {
        $columns = $this->db->query('PRAGMA table_info(vehicule)')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            if (($column['name'] ?? null) === 'matricule') {
                return;
            }
        }

        $this->db->exec(
            "ALTER TABLE vehicule
             ADD COLUMN matricule TEXT DEFAULT ''"
        );
    }

    public function create(string $nom, string $matricule, int $categorie, int $marque, int $proprietaireId): int
    {
        $this->ensureMatriculeColumn();

        $stmt = $this->db->prepare(
            'INSERT INTO vehicule (nom, matricule, categorie, marque, id_proprietaire)
             VALUES (:nom, :matricule, :categorie, :marque, :proprietaire_id)'
        );
        $stmt->execute([
            ':nom' => $nom,
            ':matricule' => $matricule,
            ':categorie' => $categorie,
            ':marque' => $marque,
            ':proprietaire_id' => $proprietaireId,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** @return array<int, array<string, mixed>> */
    public function getVehicules(int $proprietaireId, string $search, int $limit, int $offset): array
    {
        $stmt = $this->db->prepare(
            'SELECT v.id, v.nom, v.matricule, c.libelle AS categorie, m.libelle AS marque
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             WHERE v.id_proprietaire = :proprietaire_id
               AND v.etat = :etat
               AND (
                    :search = \'\'
                    OR v.nom LIKE :search_nom
                    OR v.matricule LIKE :search_matricule
                    OR c.libelle LIKE :search_categorie
                    OR m.libelle LIKE :search_marque
               )
             ORDER BY v.id DESC
             LIMIT :limit OFFSET :offset'
        );
        $pattern = '%' . $search . '%';
        $stmt->bindValue(':proprietaire_id', $proprietaireId, PDO::PARAM_INT);
        $stmt->bindValue(':etat', 'actif', PDO::PARAM_STR);
        $stmt->bindValue(':search', $search, PDO::PARAM_STR);
        $stmt->bindValue(':search_nom', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_matricule', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_categorie', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_marque', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countVehicules(int $proprietaireId, string $search): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             WHERE v.id_proprietaire = :proprietaire_id
               AND v.etat = :etat
               AND (
                    :search = \'\'
                    OR v.nom LIKE :search_nom
                    OR c.libelle LIKE :search_categorie
                    OR m.libelle LIKE :search_marque
               )'
        );
        $pattern = '%' . $search . '%';
        $stmt->execute([
            ':proprietaire_id' => $proprietaireId,
            ':etat' => 'actif',
            ':search' => $search,
            ':search_nom' => $pattern,
            ':search_categorie' => $pattern,
            ':search_marque' => $pattern,
        ]);

        return (int) $stmt->fetchColumn();
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id, int $proprietaireId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT v.id, v.nom, v.matricule, v.etat, v.categorie AS categorie_id, c.libelle AS categorie,
                    v.marque AS marque_id, m.libelle AS marque
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             WHERE v.id = :id
               AND v.id_proprietaire = :proprietaire_id
               AND v.etat = \'actif\''
        );
        $stmt->execute([
            ':id' => $id,
            ':proprietaire_id' => $proprietaireId,
        ]);
        $vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

        return $vehicule === false ? null : $vehicule;
    }

    public function update(int $id, int $proprietaireId, string $nom, string $matricule, int $categorie, int $marque): bool
    {
        $this->ensureMatriculeColumn();

        $stmt = $this->db->prepare(
            'UPDATE vehicule
             SET nom = :nom, matricule = :matricule, categorie = :categorie, marque = :marque
             WHERE id = :id
               AND id_proprietaire = :proprietaire_id
               AND etat = \'actif\''
        );
        $stmt->execute([
            ':nom' => $nom,
            ':matricule' => $matricule,
            ':categorie' => $categorie,
            ':marque' => $marque,
            ':id' => $id,
            ':proprietaire_id' => $proprietaireId,
        ]);

        return $stmt->rowCount() > 0;
    }

    /** @return array<int, array<string, mixed>> */
    public function getEntretienHistory(int $vehiculeId, int $proprietaireId): array
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, t.libelle AS type, s.libelle AS statut
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             WHERE v.id = :vehicule_id
               AND v.id_proprietaire = :proprietaire_id
             ORDER BY ev.dateEntretien DESC, ev.id DESC'
        );
        $stmt->execute([
            ':vehicule_id' => $vehiculeId,
            ':proprietaire_id' => $proprietaireId,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function softDelete(int $id, int $proprietaireId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE vehicule
             SET etat = 'supprime'
             WHERE id = :id
               AND id_proprietaire = :proprietaire_id
               AND etat = 'actif'"
        );
        $stmt->execute([
            ':id' => $id,
            ':proprietaire_id' => $proprietaireId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function restore(int $id, int $proprietaireId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE vehicule
             SET etat = 'actif'
             WHERE id = :id
               AND id_proprietaire = :proprietaire_id
               AND etat = 'supprime'"
        );
        $stmt->execute([
            ':id' => $id,
            ':proprietaire_id' => $proprietaireId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function permanentDelete(int $id, int $proprietaireId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM vehicule
             WHERE id = :id
               AND id_proprietaire = :proprietaire_id
               AND etat = 'supprime'"
        );
        $stmt->execute([
            ':id' => $id,
            ':proprietaire_id' => $proprietaireId,
        ]);

        return $stmt->rowCount() > 0;
    }

    /** @return array<int, array<string, mixed>> */
    public function getDeletedVehicules(int $proprietaireId, string $search, int $limit, int $offset): array
    {
        $stmt = $this->db->prepare(
            'SELECT v.id, v.nom, v.matricule, c.libelle AS categorie, m.libelle AS marque
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             WHERE v.id_proprietaire = :proprietaire_id
               AND v.etat = :etat
               AND (
                    :search = \'\'
                    OR v.nom LIKE :search_nom
                    OR v.matricule LIKE :search_matricule
                    OR c.libelle LIKE :search_categorie
                    OR m.libelle LIKE :search_marque
               )
             ORDER BY v.id DESC
             LIMIT :limit OFFSET :offset'
        );
        $pattern = '%' . $search . '%';
        $stmt->bindValue(':proprietaire_id', $proprietaireId, PDO::PARAM_INT);
        $stmt->bindValue(':etat', 'supprime', PDO::PARAM_STR);
        $stmt->bindValue(':search', $search, PDO::PARAM_STR);
        $stmt->bindValue(':search_nom', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_matricule', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_categorie', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_marque', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countDeletedVehicules(int $proprietaireId, string $search): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             WHERE v.id_proprietaire = :proprietaire_id
               AND v.etat = :etat
               AND (
                    :search = \'\'
                    OR v.nom LIKE :search_nom
                    OR c.libelle LIKE :search_categorie
                    OR m.libelle LIKE :search_marque
               )'
        );
        $pattern = '%' . $search . '%';
        $stmt->execute([
            ':proprietaire_id' => $proprietaireId,
            ':etat' => 'supprime',
            ':search' => $search,
            ':search_nom' => $pattern,
            ':search_categorie' => $pattern,
            ':search_marque' => $pattern,
        ]);

        return (int) $stmt->fetchColumn();
    }
}
