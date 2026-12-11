<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AppSettingModel;
use app\models\AuditLogModel;
use app\models\CategorieModel;
use app\models\MarqueModel;
use app\models\VehiculeModel;
use Flight;
use PDOException;

class VehiculeController
{
    public function liste(): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $request = Flight::request();
        $rawSearch = $request->query->q ?? '';
        $search = is_string($rawSearch) ? trim($rawSearch) : '';
        $rawPage = $request->query->page ?? 1;
        $page = is_scalar($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT) : false;
        $page = $page === false || $page < 1 ? 1 : $page;

        $db = Flight::db();
        $vehicules = new VehiculeModel($db);
        $perPage = (new AppSettingModel($db))->getPaginationPageSize();
        $totalResults = $vehicules->countVehicules($userId, $search);
        $totalPages = max(1, (int) ceil($totalResults / $perPage));
        $page = min($page, $totalPages);

        Flight::render('vehicules/list', [
            'liste' => $vehicules->getVehicules($userId, $search, $perPage, ($page - 1) * $perPage),
            'search' => $search,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
        ]);
    }

    public function form(): void
    {
        if ($this->currentUserId() === null) {
            Flight::redirect('/');
            return;
        }

        $this->renderForm();
    }

    public function create(): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $values = $this->requestValues();
        $errors = $this->validate($values);
        if ($errors !== []) {
            $this->renderForm($values, $errors);
            return;
        }

        try {
            $id = (new VehiculeModel(Flight::db()))->create(
                $values['nom'],
                $values['matricule'],
                (int) $values['categorie'],
                (int) $values['marque'],
                $userId
            );
            Flight::redirect('/vehicules/' . $id);
        } catch (PDOException $e) {
            $this->renderForm($values, [
                '_global' => "L'enregistrement du véhicule a échoué. Veuillez réessayer.",
            ]);
        }
    }

    public function find($id): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $vehicule = $this->findOwnedVehicle($id, $userId);
        if ($vehicule === null) {
            Flight::redirect('/vehicules');
            return;
        }

        $this->renderFiche($vehicule, $userId);
    }

    public function editForm($id): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $vehicule = $this->findOwnedVehicle($id, $userId);
        if ($vehicule === null) {
            Flight::redirect('/vehicules');
            return;
        }

        $this->renderForm($this->formValues($vehicule), [], (int) $vehicule['id']);
    }

    public function update($id): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $vehicule = $this->findOwnedVehicle($id, $userId);
        if ($vehicule === null) {
            Flight::redirect('/vehicules');
            return;
        }

        $values = $this->requestValues();
        $errors = $this->validate($values);
        if ($errors !== []) {
            $this->renderForm($values, $errors, (int) $vehicule['id']);
            return;
        }

        try {
            (new VehiculeModel(Flight::db()))->update(
                (int) $vehicule['id'],
                $userId,
                $values['nom'],
                $values['matricule'],
                (int) $values['categorie'],
                (int) $values['marque']
            );
            Flight::redirect('/vehicules/' . (int) $vehicule['id']);
        } catch (PDOException $e) {
            $this->renderForm($values, [
                '_global' => "La modification du véhicule a échoué. Veuillez réessayer.",
            ], (int) $vehicule['id']);
        }
    }

    public function delete($id): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $vehiculeId = filter_var($id, FILTER_VALIDATE_INT);
        if ($vehiculeId === false || $vehiculeId < 1) {
            Flight::redirect('/vehicules');
            return;
        }

        $vehicule = $this->findOwnedVehicle($vehiculeId, $userId);
        if ($vehicule === null) {
            Flight::redirect('/vehicules');
            return;
        }

        if ((string) (Flight::request()->data->confirm_delete ?? '') !== '1') {
            Flight::redirect('/vehicules/' . (int) $vehicule['id'] . '/supprimer');
            return;
        }

        try {
            (new VehiculeModel(Flight::db()))->softDelete((int) $vehicule['id'], $userId);
            // Log vehicle deletion
            $auditLog = new AuditLogModel(Flight::db());
            $auditLog->log($userId, 'VEHICLE_DELETED', 'vehicule', (int) $vehicule['id'], 'Véhicule: ' . ($vehicule['nom'] ?? '') . ' (' . ($vehicule['matricule'] ?? '') . ')');
            Flight::redirect('/vehicules');
        } catch (PDOException $e) {
            $this->renderDeleteConfirmation($vehicule, 'La suppression du véhicule a échoué. Veuillez réessayer.');
        }
    }

    public function confirmDelete($id): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $vehicule = $this->findOwnedVehicle($id, $userId);
        if ($vehicule === null) {
            Flight::redirect('/vehicules');
            return;
        }

        $this->renderDeleteConfirmation($vehicule);
    }

    /** @param array<string, string> $values */
    private function renderForm(array $values = [], array $errors = [], ?int $id = null): void
    {
        Flight::render('vehicules/form', [
            'values' => $values,
            'errors' => $errors,
            'vehiculeId' => $id,
            'marques' => (new MarqueModel(Flight::db()))->getAll(),
            'categories' => (new CategorieModel(Flight::db()))->getCategories(),
        ]);
    }

    /** @param array<string, mixed> $vehicule */
    private function renderFiche(array $vehicule, int $userId): void
    {
        $model = new VehiculeModel(Flight::db());
        Flight::render('vehicules/fiche', [
            'vehicule' => $vehicule,
            'historiqueEntretiens' => $model->getEntretienHistory((int) $vehicule['id'], $userId),
        ]);
    }

    /** @param array<string, mixed> $vehicule */
    private function renderDeleteConfirmation(array $vehicule, ?string $error = null): void
    {
        Flight::render('vehicules/confirm-delete', [
            'vehicule' => $vehicule,
            'error' => $error,
        ]);
    }

    /** @return array<string, string> */
    private function requestValues(): array
    {
        $data = Flight::request()->data;

        $nom = trim((string) ($data->nom ?? ''));
        $matriculeNumber = trim((string) ($data->matriculeNumber ?? ''));
        $matriculeLettres = trim((string) ($data->matriculeLettres ?? ''));
        $matricule = '';
        if ($matriculeNumber !== '' && $matriculeLettres !== '') {
            $matricule = str_pad($matriculeNumber, 4, '0', STR_PAD_LEFT) . ' ' . strtoupper($matriculeLettres);
        }

        return [
            'nom' => $nom,
            'matricule' => $matricule,
            'matriculeNumber' => $matriculeNumber,
            'matriculeLettres' => $matriculeLettres,
            'categorie' => (string) ($data->categorie ?? ''),
            'marque' => (string) ($data->marque ?? ''),
        ];
    }

    /** @param array<string, string> $values
     *  @return array<string, string>
     */
    private function validate(array $values): array
    {
        $errors = ['nom' => '', 'matricule' => '', 'matriculeNumber' => '', 'matriculeLettres' => '', 'categorie' => '', 'marque' => ''];

        // Validate nom (vehicle name)
        if ($values['nom'] === '') {
            $errors['nom'] = 'Le nom du véhicule est obligatoire.';
        }

        // Validate matricule (combined from matriculeNumber and matriculeLettres)
        if ($values['matricule'] === '') {
            $errors['matricule'] = 'L\'immatriculation est obligatoire.';
            if ($values['matriculeNumber'] === '') {
                $errors['matriculeNumber'] = 'Le numéro (4 chiffres) est obligatoire.';
            }
            if ($values['matriculeLettres'] === '') {
                $errors['matriculeLettres'] = 'La série (province) est obligatoire.';
            }
        } else {
            // Validate format: 4 digits + space + 2-3 letters
            if (!preg_match('/^\d{4} [A-Z]{2,3}$/', $values['matricule'])) {
                $errors['matricule'] = 'Format d\'immatriculation invalide (ex: 1234 TAB).';
            }
        }

        $categoryIds = array_column((new CategorieModel(Flight::db()))->getCategories(), 'id');
        if (
            filter_var($values['categorie'], FILTER_VALIDATE_INT) === false
            || !in_array((int) $values['categorie'], array_map('intval', $categoryIds), true)
        ) {
            $errors['categorie'] = 'Veuillez sélectionner une catégorie valide.';
        }

        $brandIds = array_column((new MarqueModel(Flight::db()))->getAll(), 'id');
        if (
            filter_var($values['marque'], FILTER_VALIDATE_INT) === false
            || !in_array((int) $values['marque'], array_map('intval', $brandIds), true)
        ) {
            $errors['marque'] = 'Veuillez sélectionner une marque valide.';
        }

        return array_filter($errors, static fn(string $error): bool => $error !== '');
    }

    /** @param array<string, mixed> $vehicule
     *  @return array<string, string>
     */
    private function formValues(array $vehicule): array
    {
        $nom = (string) ($vehicule['nom'] ?? '');
        $matricule = (string) ($vehicule['matricule'] ?? '');
        $matriculeNumber = '';
        $matriculeLettres = '';
        if (preg_match('/^(\d{1,4})\s*([A-Z]{2,3})$/i', $matricule, $matches)) {
            $matriculeNumber = (int)$matches[1];
            $matriculeLettres = strtoupper($matches[2]);
        }

        return [
            'nom' => $nom,
            'matricule' => $matricule,
            'matriculeNumber' => (string) $matriculeNumber,
            'matriculeLettres' => $matriculeLettres,
            'categorie' => (string) $vehicule['categorie_id'],
            'marque' => (string) $vehicule['marque_id'],
        ];
    }

    /** @return array<string, mixed>|null */
    private function findOwnedVehicle($id, int $userId): ?array
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            return null;
        }

        return (new VehiculeModel(Flight::db()))->findById((int) $id, $userId);
    }

    private function currentUserId(): ?int
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            return null;
        }

        $id = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
        return $id !== false && $id > 0 ? (int) $id : null;
    }
}
