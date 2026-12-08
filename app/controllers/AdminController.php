<?php

declare(strict_types=1);

namespace app\controllers;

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
            $stmt = $db->prepare('UPDATE users SET idrole = :role_id WHERE id = :id');
            $stmt->execute([':role_id' => $roleId, ':id' => $userId]);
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
            $stmt = $db->prepare('DELETE FROM typeEntretien WHERE id = :id');
            $stmt->execute([':id' => $typeId]);

            if ($stmt->rowCount() > 0) {
                $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Type d\'entretien supprimé avec succès.'];
            } else {
                $_SESSION['admin_message'] = ['type' => 'danger', 'text' => 'Type d\'entretien introuvable.'];
            }
        } catch (PDOException $e) {
            $_SESSION['admin_message'] = ['type' => 'danger', 'text' => 'Erreur lors de la suppression.'];
        }

        Flight::redirect('/admin/types-entretien');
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