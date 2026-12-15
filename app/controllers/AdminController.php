<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AppSettingModel;
use app\models\AuditLogModel;
use app\models\EntretienModel;
use app\models\StatutEntretienModel;
use app\models\TypeEntretienModel;
use app\models\UserModel;
use Flight;
use PDOException;
use PDO;

class AdminController
{
    public function dashboard(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $db = Flight::db();

        // Get revenue from completed and paid maintenances
        $stmt = $db->prepare(
            'SELECT COALESCE(SUM(p.montant), 0) as total_revenue
             FROM paiement p
             JOIN entretienVehicule ev ON ev.id = p.id_entretien
             JOIN statutEntretien s ON s.id = ev.statutEntretien
             WHERE p.statut = :statut AND s.libelle = :status_label'
        );
        $stmt->execute([
            ':statut' => 'paye',
            ':status_label' => 'Terminé',
        ]);
        $revenue = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalRevenue = (int) ($revenue['total_revenue'] ?? 0);

        // Count stats
        $stmt = $db->prepare('SELECT COUNT(*) FROM users');
        $stmt->execute();
        $totalUsers = (int) $stmt->fetchColumn();

        $stmt = $db->prepare('SELECT COUNT(*) FROM vehicule WHERE etat = "actif"');
        $stmt->execute();
        $totalVehicles = (int) $stmt->fetchColumn();

        $stmt = $db->prepare('SELECT COUNT(*) FROM entretienVehicule');
        $stmt->execute();
        $totalEntretiens = (int) $stmt->fetchColumn();

        $stmt = $db->prepare(
            'SELECT COUNT(*) 
             FROM entretienVehicule ev
             JOIN statutEntretien s ON s.id = ev.statutEntretien
             WHERE s.libelle = "Terminé"'
        );
        $stmt->execute();
        $completedEntretiens = (int) $stmt->fetchColumn();

        $statuts = (new StatutEntretienModel($db))->getAll();

        Flight::render('admin/dashboard', [
            'totalRevenue' => $totalRevenue,
            'totalUsers' => $totalUsers,
            'totalVehicles' => $totalVehicles,
            'totalEntretiens' => $totalEntretiens,
            'completedEntretiens' => $completedEntretiens,
            'statuts' => $statuts,
        ]);
    }

    public function users(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $db = Flight::db();
        $users = (new UserModel($db))->getAllWithRoles();

        Flight::render('admin/users', [
            'users' => $users,
        ]);
    }

    public function updateUserRole($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $userId = filter_var($id, FILTER_VALIDATE_INT);
        if ($userId === false || $userId < 1) {
            Flight::redirect('/admin/users');
            return;
        }

        $roleId = filter_var(Flight::request()->data->role_id ?? null, FILTER_VALIDATE_INT);
        if ($roleId === false || $roleId < 1) {
            $_SESSION['admin_message'] = ['type' => 'danger', 'text' => 'Rôle invalide.'];
            Flight::redirect('/admin/users');
            return;
        }

        $db = Flight::db();

        try {
            // Get current role before update
            $stmt = $db->prepare('SELECT idrole FROM users WHERE id = :id');
            $stmt->execute([':id' => $userId]);
            $currentRoleId = $stmt->fetchColumn();

            $stmt = $db->prepare('UPDATE users SET idrole = :role_id WHERE id = :id');
            $stmt->execute([':role_id' => $roleId, ':id' => $userId]);

            // Log role change
            $adminId = (int) ($_SESSION['user']['id'] ?? 0);
            $adminId = $adminId > 0 ? $adminId : null;
            $roleNames = [1 => 'ADMIN', 2 => 'CLIENT', 3 => 'GESTIONNAIRE'];
            $oldRole = $roleNames[(int)$currentRoleId] ?? 'Inconnu';
            $newRole = $roleNames[(int)$roleId] ?? 'Inconnu';
            $auditLog = new AuditLogModel($db);
            $auditLog->log($adminId, 'ROLE_CHANGED', 'user', $userId, "Rôle modifié de $oldRole vers $newRole");

            $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Rôle mis à jour avec succès.'];
        } catch (PDOException $e) {
            $_SESSION['admin_message'] = ['type' => 'danger', 'text' => 'Erreur lors de la mise à jour du rôle.'];
        }

        Flight::redirect('/admin/users');
    }

    public function typeEntretienList(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $types = (new TypeEntretienModel(Flight::db()))->getAll();

        Flight::render('admin/type-entretien-list', [
            'types' => $types,
            'message' => $_SESSION['admin_message'] ?? null,
        ]);
        unset($_SESSION['admin_message']);
    }

    public function typeEntretienForm(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        Flight::render('admin/type-entretien-form', [
            'values' => ['libelle' => '', 'description' => '', 'temps_estimation' => '', 'prix' => ''],
            'errors' => [],
        ]);
    }

    public function typeEntretienCreate(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $data = Flight::request()->data;

        $values = [
            'libelle' => trim((string) ($data->libelle ?? '')),
            'description' => trim((string) ($data->description ?? '')),
            'temps_estimation' => trim((string) ($data->temps_estimation ?? '')),
            'prix' => (string) ($data->prix ?? ''),
        ];

        $errors = $this->validateTypeEntretien($values);

        if ($errors !== []) {
            Flight::render('admin/type-entretien-form', [
                'values' => $values,
                'errors' => $errors,
            ]);
            return;
        }

        $db = Flight::db();

        try {
            $stmt = $db->prepare(
                'INSERT INTO typeEntretien (libelle, description, temps_estimation, prix)
                 VALUES (:libelle, :description, :temps_estimation, :prix)'
            );
            $stmt->execute([
                ':libelle' => $values['libelle'],
                ':description' => $values['description'],
                ':temps_estimation' => $values['temps_estimation'],
                ':prix' => (int) $values['prix'],
            ]);

            $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Type d\'entretien créé avec succès.'];
            Flight::redirect('/admin/types-entretien');
        } catch (PDOException $e) {
            Flight::render('admin/type-entretien-form', [
                'values' => $values,
                'errors' => ['_global' => 'Erreur lors de la création.'],
            ]);
        }
    }

    public function typeEntretienDeleteConfirm($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $typeId = filter_var($id, FILTER_VALIDATE_INT);
        if ($typeId === false || $typeId < 1) {
            Flight::redirect('/admin/types-entretien');
            return;
        }

        $type = (new TypeEntretienModel(Flight::db()))->getById($typeId);
        if ($type === null) {
            Flight::redirect('/admin/types-entretien');
            return;
        }

        Flight::render('admin/type-entretien-delete', [
            'type' => $type,
        ]);
    }

    public function typeEntretienDelete($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $typeId = filter_var($id, FILTER_VALIDATE_INT);
        if ($typeId === false || $typeId < 1) {
            Flight::redirect('/admin/types-entretien');
            return;
        }

        $confirm = Flight::request()->data->confirm_delete ?? '';
        if ($confirm !== '1') {
            Flight::redirect('/admin/types-entretien/' . $typeId . '/supprimer');
            return;
        }

        $db = Flight::db();

        try {
            // Get type info before deletion
            $stmt = $db->prepare('SELECT libelle FROM typeEntretien WHERE id = :id');
            $stmt->execute([':id' => $typeId]);
            $typeLibelle = $stmt->fetchColumn();

            $stmt = $db->prepare('DELETE FROM typeEntretien WHERE id = :id');
            $stmt->execute([':id' => $typeId]);

            if ($stmt->rowCount() > 0) {
                // Log deletion
                $adminId = (int) ($_SESSION['user']['id'] ?? 0);
                $adminId = $adminId > 0 ? $adminId : null;
                $auditLog = new AuditLogModel($db);
                $auditLog->log($adminId, 'TYPE_ENTRETIEN_DELETED', 'typeEntretien', $typeId, 'Type supprimé: ' . ($typeLibelle ?: ''));

                $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Type d\'entretien supprimé avec succès.'];
            } else {
                $_SESSION['admin_message'] = ['type' => 'danger', 'text' => 'Type d\'entretien introuvable.'];
            }
        } catch (PDOException $e) {
            $_SESSION['admin_message'] = ['type' => 'danger', 'text' => 'Erreur lors de la suppression.'];
        }

        Flight::redirect('/admin/types-entretien');
    }

    public function journal(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $request = Flight::request();
        $rawAction = $request->query->action ?? '';
        $action = is_string($rawAction) ? trim($rawAction) : '';
        $rawUserId = $request->query->user_id ?? '';
        $userId = $rawUserId === '' ? null : filter_var($rawUserId, FILTER_VALIDATE_INT);
        if ($userId === false) {
            $userId = null;
        }
        $rawStartDate = $request->query->date_debut ?? '';
        $rawEndDate = $request->query->date_fin ?? '';

        $startDate = $this->validDate($rawStartDate);
        $endDate = $this->validDate($rawEndDate);

        $rawPage = $request->query->page ?? 1;
        $page = is_scalar($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT) : false;
        $page = $page === false || $page < 1 ? 1 : $page;

        $db = Flight::db();
        $auditLog = new AuditLogModel($db);
        $perPage = (new AppSettingModel($db))->getPaginationPageSize();
        $totalResults = $auditLog->countAll($action !== '' ? $action : null, $userId, $startDate, $endDate);
        $totalPages = max(1, (int) ceil($totalResults / $perPage));
        $page = min($page, $totalPages);
        $liste = $auditLog->getAll($action !== '' ? $action : null, $userId, $startDate, $endDate, $perPage, ($page - 1) * $perPage);
        $actions = $auditLog->getDistinctActions();

        // Get users for filter dropdown
        $stmt = $db->query('SELECT id, prenom, nom, email FROM users ORDER BY nom, prenom');
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        Flight::render('admin/journal', [
            'liste' => $liste,
            'actions' => $actions,
            'users' => $users,
            'filters' => [
                'action' => $action,
                'user_id' => $userId === null ? '' : (string) $userId,
                'date_debut' => is_string($rawStartDate) ? $rawStartDate : '',
                'date_fin' => is_string($rawEndDate) ? $rawEndDate : '',
            ],
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
        ]);
    }

    public function corbeille(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $db = Flight::db();
        $request = Flight::request();
        $search = is_string($request->query->search ?? '') ? $request->query->search : '';
        $rawPage = $request->query->page ?? 1;
        $page = is_scalar($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT) : false;
        $page = $page === false || $page < 1 ? 1 : $page;

        $vehiculeModel = new \app\models\VehiculeModel($db);
        $appSettingModel = new \app\models\AppSettingModel($db);
        $perPage = $appSettingModel->getPaginationPageSize();

        // Get all deleted vehicles across all users (admin sees all)
        $stmt = $db->prepare(
            'SELECT v.id, v.nom, v.matricule, c.libelle AS categorie, m.libelle AS marque, u.prenom, u.nom AS user_nom, u.email
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN users u ON u.id = v.id_proprietaire
             WHERE v.etat = :etat
               AND (
                    :search = \'\'
                    OR v.nom LIKE :search_nom
                    OR v.matricule LIKE :search_matricule
                    OR c.libelle LIKE :search_categorie
                    OR m.libelle LIKE :search_marque
                    OR u.prenom LIKE :search_user
                    OR u.nom LIKE :search_user
                    OR u.email LIKE :search_user
               )
             ORDER BY v.id DESC
             LIMIT :limit OFFSET :offset'
        );
        $pattern = '%' . $search . '%';
        $stmt->bindValue(':etat', 'supprime', PDO::PARAM_STR);
        $stmt->bindValue(':search', $search, PDO::PARAM_STR);
        $stmt->bindValue(':search_nom', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_matricule', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_categorie', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_marque', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_user', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();
        $liste = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count total
        $stmt = $db->prepare(
            'SELECT COUNT(*)
             FROM vehicule v
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN users u ON u.id = v.id_proprietaire
             WHERE v.etat = :etat
               AND (
                    :search = \'\'
                    OR v.nom LIKE :search_nom
                    OR v.matricule LIKE :search_matricule
                    OR c.libelle LIKE :search_categorie
                    OR m.libelle LIKE :search_marque
                    OR u.prenom LIKE :search_user
                    OR u.nom LIKE :search_user
                    OR u.email LIKE :search_user
               )'
        );
        $stmt->bindValue(':etat', 'supprime', PDO::PARAM_STR);
        $stmt->bindValue(':search', $search, PDO::PARAM_STR);
        $stmt->bindValue(':search_nom', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_matricule', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_categorie', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_marque', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':search_user', $pattern, PDO::PARAM_STR);
        $stmt->execute();
        $totalResults = (int) $stmt->fetchColumn();

        $totalPages = max(1, (int) ceil($totalResults / $perPage));
        $page = min($page, $totalPages);

        Flight::render('admin/corbeille', [
            'liste' => $liste,
            'search' => $search,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
        ]);
    }

    public function corbeilleRestaurer(int $id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $db = Flight::db();
        $user = $_SESSION['user'] ?? null;
        $adminId = is_array($user) ? (int) $user['id'] : 0;

        // Get vehicle info before restore for audit log
        $stmt = $db->prepare(
            'SELECT v.*, u.prenom, u.nom AS user_nom FROM vehicule v
             LEFT JOIN users u ON u.id = v.id_proprietaire
             WHERE v.id = :id AND v.etat = \'supprime\''
        );
        $stmt->execute([':id' => $id]);
        $vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($vehicule === false) {
            Flight::redirect('/admin/corbeille?error=not_found');
            return;
        }

        $vehiculeModel = new \app\models\VehiculeModel($db);
        $success = $vehiculeModel->restore($id, (int) $vehicule['id_proprietaire']);

        if ($success) {
            // Log restoration
            $auditLog = new AuditLogModel($db);
            $auditLog->log($adminId, 'VEHICLE_RESTORED', 'vehicule', $id, 'Véhicule restauré: ' . ($vehicule['nom'] ?? '') . ' (' . ($vehicule['matricule'] ?? '') . ') par ' . ($vehicule['prenom'] ?? '') . ' ' . ($vehicule['user_nom'] ?? ''));
            Flight::redirect('/admin/corbeille?restored=1');
        } else {
            Flight::redirect('/admin/corbeille?error=restore_failed');
        }
    }

    public function corbeilleSupprimerDefinitif(int $id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $db = Flight::db();
        $user = $_SESSION['user'] ?? null;
        $adminId = is_array($user) ? (int) $user['id'] : 0;

        // Get vehicle info before permanent delete for audit log
        $stmt = $db->prepare(
            'SELECT v.*, u.prenom, u.nom AS user_nom FROM vehicule v
             LEFT JOIN users u ON u.id = v.id_proprietaire
             WHERE v.id = :id AND v.etat = \'supprime\''
        );
        $stmt->execute([':id' => $id]);
        $vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($vehicule === false) {
            Flight::redirect('/admin/corbeille?error=not_found');
            return;
        }

        $vehiculeModel = new \app\models\VehiculeModel($db);
        $success = $vehiculeModel->permanentDelete($id, (int) $vehicule['id_proprietaire']);

        if ($success) {
            // Log permanent deletion
            $auditLog = new AuditLogModel($db);
            $auditLog->log($adminId, 'VEHICLE_PERMANENTLY_DELETED', 'vehicule', $id, 'Véhicule supprimé définitivement: ' . ($vehicule['nom'] ?? '') . ' (' . ($vehicule['matricule'] ?? '') . ') par ' . ($vehicule['prenom'] ?? '') . ' ' . ($vehicule['user_nom'] ?? ''));
            Flight::redirect('/admin/corbeille?deleted=1');
        } else {
            Flight::redirect('/admin/corbeille?error=delete_failed');
        }
    }

    private function validateTypeEntretien(array $values): array
    {
        $errors = [];
        if ($values['libelle'] === '') {
            $errors['libelle'] = 'Le libellé est obligatoire.';
        }
        if ($values['description'] === '') {
            $errors['description'] = 'La description est obligatoire.';
        }
        if ($values['temps_estimation'] === '') {
            $errors['temps_estimation'] = 'Le temps d\'estimation est obligatoire.';
        }
        if ($values['prix'] === '' || filter_var($values['prix'], FILTER_VALIDATE_INT) === false || (int) $values['prix'] < 0) {
            $errors['prix'] = 'Le prix doit être un nombre positif.';
        }
        return $errors;
    }

    private function validDate($value): ?string
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $value));
        return checkdate($month, $day, $year) ? $value : null;
    }

    private function requireAdmin(): bool
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return false;
        }
        $role = strtolower((string) ($user['role'] ?? ''));
        if ($role !== 'admin') {
            Flight::redirect('/');
            return false;
        }
        return true;
    }
}