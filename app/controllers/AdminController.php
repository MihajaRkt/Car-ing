<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AppSettingModel;
use app\models\AuditLogModel;
use app\models\EntretienModel;
use app\models\StatutEntretienModel;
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
        $overdueEntretiens = (new EntretienModel($db))->countOverdueForAdmin();

        Flight::render('admin/dashboard', [
            'totalRevenue' => $totalRevenue,
            'totalUsers' => $totalUsers,
            'totalVehicles' => $totalVehicles,
            'totalEntretiens' => $totalEntretiens,
            'completedEntretiens' => $completedEntretiens,
            'overdueEntretiens' => $overdueEntretiens,
            'statuts' => $statuts,
        ]);
    }

    public function overdueEntretiens(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $request = Flight::request();
        $rawPage = $request->query->page ?? 1;
        $page = is_scalar($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT) : false;
        $page = $page === false || $page < 1 ? 1 : $page;

        $db = Flight::db();
        $entretiens = new EntretienModel($db);
        $perPage = (new AppSettingModel($db))->getPaginationPageSize();
        $totalResults = $entretiens->countOverdueForAdmin();
        $totalPages = max(1, (int) ceil($totalResults / $perPage));
        $page = min($page, $totalPages);

        Flight::render('admin/entretiens-en-retard', [
            'liste' => $entretiens->getOverdueForAdmin($perPage, ($page - 1) * $perPage),
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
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