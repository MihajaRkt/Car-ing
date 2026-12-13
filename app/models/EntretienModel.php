<?php

namespace app\models;

use DomainException;
use Flight;
use PDO;
use Throwable;

class EntretienModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        new TypeEntretienModel($db);
        $this->ensurePaymentTable();
        $this->ensureHistoryTable();
    }

    private function ensureHistoryTable(): void
    {
        $columns = $this->db->query('PRAGMA table_info(entretienVehiculeHistorique)')->fetchAll(PDO::FETCH_COLUMN, 1);
        if ($columns === []) {
            return;
        }
        foreach (['identretien', 'idancienstatut', 'idnouveaustatut', 'idutilisateur'] as $column) {
            if (!in_array($column, $columns, true)) {
                $this->db->exec('ALTER TABLE entretienVehiculeHistorique ADD COLUMN ' . $column . ' INTEGER');
            }
        }
    }

    private function ensurePaymentTable(): void
    {
        $stmt = $this->db->prepare(
            "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'paiement'"
        );
        $stmt->execute();
        $tableExists = $stmt->fetchColumn() !== false;

        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS paiement (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                id_entretien INTEGER NOT NULL UNIQUE,
                montant INTEGER NOT NULL CHECK (montant > 0),
                devise TEXT NOT NULL DEFAULT \'MGA\',
                statut TEXT NOT NULL DEFAULT \'paye\' CHECK (statut IN (\'a_payer\', \'paye\')),
                date_paiement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (id_entretien) REFERENCES entretienVehicule (id)
            )'
        );

        if (!$tableExists) {
            $this->db->exec(
                "INSERT INTO paiement (id_entretien, montant, devise, statut, date_paiement)
                 SELECT ev.id, t.prix, 'MGA', 'paye', COALESCE(ev.dateEntretien, CURRENT_TIMESTAMP)
                 FROM entretienVehicule ev
                 JOIN typeEntretien t ON t.id = ev.typeEntretien
                 JOIN statutEntretien s ON s.id = ev.statutEntretien
                 WHERE s.libelle = 'Terminé' AND t.prix > 0"
            );
        }
    }

    public function getEntretiens(int $userId, string $search, int $limit, int $offset): array
    {
        $params = [':user_id' => $userId];
        $searchClause = $this->searchClause($search, $params);
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, s.libelle AS statut, t.libelle AS type,
                    t.prix, p.montant AS montant_paye, p.devise AS devise_paiement,
                    p.statut AS statut_paiement
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN paiement p ON p.id_entretien = ev.id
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

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllForManager(
        string $search,
        ?string $startDate,
        ?string $endDate,
        ?int $statusId,
        int $limit,
        int $offset
    ): array {
        [$where, $params] = $this->managerFilters($search, $startDate, $endDate, $statusId);
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, ev.statutEntretien AS statut_id,
                    s.libelle AS statut, t.libelle AS type,
                    t.prix, p.montant AS montant_paye, p.devise AS devise_paiement,
                    p.statut AS statut_paiement,
                    client.nom AS client_nom, client.prenom AS client_prenom,
                    gestionnaire.nom AS gestionnaire_nom, gestionnaire.prenom AS gestionnaire_prenom
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN users client ON client.id = ev.id_user
             LEFT JOIN users gestionnaire ON gestionnaire.id = ev.id_gestionnaire
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN paiement p ON p.id_entretien = ev.id'
                . $where
                . ' ORDER BY ev.dateEntretien DESC, ev.id DESC LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $placeholder => $value) {
            $stmt->bindValue(
                $placeholder,
                $value,
                is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
            );
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAllForManager(
        string $search,
        ?string $startDate,
        ?string $endDate,
        ?int $statusId
    ): int {
        [$where, $params] = $this->managerFilters($search, $startDate, $endDate, $statusId);
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule'
                . $where
        );
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function countOverdueForAdmin(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*)
             FROM entretienVehicule ev
             JOIN statutEntretien s ON s.id = ev.statutEntretien
             WHERE ev.dateEntretien < date('now')
               AND lower(trim(s.libelle)) IN ('en attente', 'en cours')"
        );

        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getOverdueForAdmin(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare(
            "SELECT ev.id, ev.dateEntretien, v.nom,
                    s.libelle AS statut, t.libelle AS type,
                    client.nom AS client_nom, client.prenom AS client_prenom
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN users client ON client.id = ev.id_user
             WHERE ev.dateEntretien < date('now')
               AND lower(trim(s.libelle)) IN ('en attente', 'en cours')
             ORDER BY ev.dateEntretien ASC, ev.id ASC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEntretienId(int $id, int $userId)
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, c.libelle AS categorie,
                    m.libelle AS marque, s.libelle AS statut, t.libelle AS type,
                    t.prix, p.montant AS montant_paye, p.devise AS devise_paiement,
                    p.statut AS statut_paiement
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN paiement p ON p.id_entretien = ev.id
             WHERE ev.id = :id AND ev.id_user = :user_id'
        );
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function getEntretienIdWithoutCurrentUser(int $id)
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, c.libelle AS categorie,
                    m.libelle AS marque, s.libelle AS statut, t.libelle AS type,
                    t.prix, p.montant AS montant_paye, p.devise AS devise_paiement,
                    p.statut AS statut_paiement
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN paiement p ON p.id_entretien = ev.id
             WHERE ev.id = :id'
        );
        $stmt->execute([
            ':id' => $id,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }


    public function getStatusHistory(int $entretienId): array
    {
        $stmt = $this->db->prepare(
            'SELECT h.dateDebut AS date_changement,
                    old_status.libelle AS ancien_statut,
                    new_status.libelle AS nouveau_statut,
                    u.nom, u.prenom
             FROM entretienVehiculeHistorique h
             LEFT JOIN statutEntretien old_status ON old_status.id = h.idancienstatut
             LEFT JOIN statutEntretien new_status ON new_status.id = COALESCE(h.idnouveaustatut, h.idstatutEntretien)
             LEFT JOIN users u ON u.id = h.idutilisateur
             WHERE h.identretien = :entretien_id
             ORDER BY h.dateDebut ASC, h.id ASC'
        );
        $stmt->execute([':entretien_id' => $entretienId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEntretienForManager(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, ev.statutEntretien AS statut_id,
                    v.nom, c.libelle AS categorie, m.libelle AS marque,
                    s.libelle AS statut, t.libelle AS type, t.prix,
                    p.montant AS montant_paye, p.devise AS devise_paiement,
                    p.statut AS statut_paiement,
                    client.nom AS client_nom, client.prenom AS client_prenom,
                    gestionnaire.nom AS gestionnaire_nom, gestionnaire.prenom AS gestionnaire_prenom
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             LEFT JOIN paiement p ON p.id_entretien = ev.id
             LEFT JOIN users client ON client.id = ev.id_user
             LEFT JOIN users gestionnaire ON gestionnaire.id = ev.id_gestionnaire
             WHERE ev.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $row;
    }

    public function create(int $vehicule, string $dateEntretien, int $typeEntretien, int $userId, int $statutEntretien = 1): int
    {
        $typeStmt = $this->db->prepare(
            'SELECT 1 FROM typeEntretien WHERE id = ? AND deleted_at IS NULL'
        );
        $typeStmt->execute([$typeEntretien]);
        if ($typeStmt->fetchColumn() === false) {
            throw new DomainException("Ce type d'entretien n'est plus disponible.");
        }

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

    public function transitionStatusForManager(int $id, int $managerId, int $targetStatusId): void
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'SELECT ev.vehicule, ev.statutEntretien, ev.typeEntretien,
                        current_status.libelle AS current_status,
                        target_status.libelle AS target_status,
                        t.prix
                 FROM entretienVehicule ev
                 JOIN statutEntretien current_status ON current_status.id = ev.statutEntretien
                 JOIN statutEntretien target_status ON target_status.id = :target_status_id
                 LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
                 WHERE ev.id = :id'
            );
            $stmt->execute([
                ':id' => $id,
                ':target_status_id' => $targetStatusId,
            ]);
            $entretien = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($entretien === false) {
                throw new DomainException("Cet entretien ou le statut demandé n'existe pas.");
            }

            $currentStatus = mb_strtolower(trim((string) $entretien['current_status']));
            $targetStatus = mb_strtolower(trim((string) $entretien['target_status']));
            $allowedTransitions = [
                'en attente' => ['en cours'],
                'en cours' => ['terminé', 'annulé'],
            ];
            if (!in_array($targetStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
                throw new DomainException('Transition de statut invalide. Respectez les étapes autorisées.');
            }

            if ($targetStatus === 'terminé' && (int) ($entretien['prix'] ?? 0) <= 0) {
                throw new DomainException('Aucun prix valide n’est défini pour cet entretien.');
            }

            $update = $this->db->prepare(
                'UPDATE entretienVehicule
                 SET statutEntretien = :target_status_id, id_gestionnaire = :manager_id
                 WHERE id = :id AND statutEntretien = :current_status_id'
            );
            $update->execute([
                ':target_status_id' => $targetStatusId,
                ':manager_id' => $managerId,
                ':id' => $id,
                ':current_status_id' => $entretien['statutEntretien'],
            ]);
            if ($update->rowCount() !== 1) {
                throw new DomainException('Le statut a déjà été modifié. Rechargez la liste puis réessayez.');
            }

            $history = $this->db->prepare(
                'INSERT INTO entretienVehiculeHistorique
                    (identretien, idvehicule, idancienstatut, idnouveaustatut, idutilisateur, dateDebut)
                 VALUES (:entretien_id, :vehicule_id, :old_status_id, :new_status_id, :user_id, CURRENT_TIMESTAMP)'
            );
            $history->execute([
                ':entretien_id' => $id,
                ':vehicule_id' => $entretien['vehicule'],
                ':old_status_id' => $entretien['statutEntretien'],
                ':new_status_id' => $targetStatusId,
                ':user_id' => $managerId,
            ]);

            $statusHistory = $this->db->prepare(
                'INSERT INTO historiqueStatut
                    (identretien, idancienstatut, idnouveaustatut, idutilisateur, date)
                 VALUES (:entretien_id, :old_status_id, :new_status_id, :user_id, CURRENT_TIMESTAMP)'
            );
            $statusHistory->execute([
                ':entretien_id' => $id,
                ':old_status_id' => $entretien['statutEntretien'],
                ':new_status_id' => $targetStatusId,
                ':user_id' => $managerId,
            ]);

            if ($targetStatus === 'terminé') {
                $payment = $this->db->prepare(
                    'INSERT INTO paiement (id_entretien, montant, devise, statut)
                     VALUES (:entretien_id, :montant, \'MGA\', \'paye\')'
                );
                $payment->execute([
                    ':entretien_id' => $id,
                    ':montant' => (int) $entretien['prix'],
                ]);
            }

            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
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

    /**
     * @return array{0: string, 1: array<string, int|string>}
     */
    private function managerFilters(
        string $search,
        ?string $startDate,
        ?string $endDate,
        ?int $statusId
    ): array {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = 'v.nom LIKE :vehicle_name';
            $params[':vehicle_name'] = '%' . $search . '%';
        }
        if ($startDate !== null) {
            $conditions[] = 'ev.dateEntretien >= :start_date';
            $params[':start_date'] = $startDate;
        }
        if ($endDate !== null) {
            $conditions[] = 'ev.dateEntretien <= :end_date';
            $params[':end_date'] = $endDate;
        }
        if ($statusId !== null) {
            $conditions[] = 'ev.statutEntretien = :status_id';
            $params[':status_id'] = $statusId;
        }

        return [
            $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions),
            $params,
        ];
    }
}
