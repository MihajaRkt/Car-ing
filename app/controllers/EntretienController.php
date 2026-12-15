<?php

namespace app\controllers;

use DomainException;
use PDOException;
use app\models\AppSettingModel;
use app\models\CategorieModel;
use app\models\EntretienModel;
use app\models\MarqueModel;
use app\models\StatutEntretienModel;
use app\models\TypeEntretienModel;
use app\models\VehiculeModel;
use Flight;
use Throwable;

class EntretienController
{
    public function getAllForManager(): void
    {
        if ($this->currentUserId() === null) {
            Flight::redirect('/');
            return;
        }

        $request = Flight::request();
        $rawSearch = $request->query->q ?? '';
        $search = is_string($rawSearch) ? trim($rawSearch) : '';
        $rawStartDate = $request->query->date_debut ?? '';
        $rawEndDate = $request->query->date_fin ?? '';
        $rawStatus = $request->query->statut ?? '';

        $startDate = $this->validDate($rawStartDate);
        $endDate = $this->validDate($rawEndDate);
        $dateErrors = [];
        if ($rawStartDate !== '' && $startDate === null) {
            $dateErrors['date_debut'] = 'La date de début est invalide.';
        }
        if ($rawEndDate !== '' && $endDate === null) {
            $dateErrors['date_fin'] = 'La date de fin est invalide.';
        }
        if ($startDate !== null && $endDate !== null && $startDate > $endDate) {
            $dateErrors['date_fin'] = 'La date de fin doit être égale ou postérieure à la date de début.';
            $startDate = null;
            $endDate = null;
        }

        $statuts = (new StatutEntretienModel(Flight::db()))->getAll();
        $statusId = null;
        $statusError = null;
        if ($rawStatus !== '') {
            $candidate = is_scalar($rawStatus) ? filter_var($rawStatus, FILTER_VALIDATE_INT) : false;
            foreach ($statuts as $statut) {
                if ($candidate !== false && (int) $statut['id'] === $candidate) {
                    $statusId = $candidate;
                    break;
                }
            }
            if ($statusId === null) {
                $statusError = 'Le statut sélectionné est invalide.';
            }
        }
        $selectedStatus = $statusId === null ? '' : (string) $statusId;

        $rawPage = $request->query->page ?? 1;
        $page = is_scalar($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT) : false;
        $page = $page === false || $page < 1 ? 1 : $page;

        $db = Flight::db();
        $entretien = new EntretienModel($db);
        $perPage = (new AppSettingModel($db))->getPaginationPageSize();
        $filterErrors = $dateErrors + ($statusError === null ? [] : ['statut' => $statusError]);
        $filtersValid = $filterErrors === [];
        $totalResults = $filtersValid
            ? $entretien->countAllForManager($search, $startDate, $endDate, $statusId)
            : 0;
        $totalPages = max(1, (int) ceil($totalResults / $perPage));
        $page = min($page, $totalPages);
        $liste = $filtersValid
            ? $entretien->getAllForManager(
                $search,
                $startDate,
                $endDate,
                $statusId,
                $perPage,
                ($page - 1) * $perPage
            )
            : [];

        Flight::render('entretien/manager-list', [
            'liste' => $liste,
            'filters' => [
                'q' => $search,
                'date_debut' => is_string($rawStartDate) ? $rawStartDate : '',
                'date_fin' => is_string($rawEndDate) ? $rawEndDate : '',
                'statut' => $selectedStatus,
            ],
            'errors' => $filterErrors,
            'statuts' => $statuts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'managerMessage' => $_SESSION['manager_status_message'] ?? null,
        ]);
        unset($_SESSION['manager_status_message']);
    }

    public function findForManager($id): void
    {
        if ($this->currentUserId() === null) {
            Flight::redirect('/');
            return;
        }

        $entretienId = filter_var($id, FILTER_VALIDATE_INT);
        $db = Flight::db();
        $entretien = $entretienId !== false && $entretienId > 0
            ? (new EntretienModel($db))->getEntretienForManager((int) $entretienId)
            : null;

        if ($entretien === null) {
            Flight::response()->status(404);
        }

        Flight::render('entretien/manager-fiche', [
            'entretien' => $entretien,
            'statuts' => (new StatutEntretienModel($db))->getAll(),
            'historique' => $entretien === null ? [] : (new EntretienModel($db))->getStatusHistory((int) $entretienId),
            'managerMessage' => $_SESSION['manager_status_message'] ?? null,
        ]);
        unset($_SESSION['manager_status_message']);
    }

    public function updateStatusForManager($id): void
    {
        $managerId = $this->currentUserId();
        if ($managerId === null) {
            Flight::redirect('/');
            return;
        }

        $entretienId = filter_var($id, FILTER_VALIDATE_INT);
        $rawStatusId = Flight::request()->data->target_status_id ?? null;
        $targetStatusId = is_scalar($rawStatusId)
            ? filter_var($rawStatusId, FILTER_VALIDATE_INT)
            : false;

        if ($entretienId === false || $entretienId < 1 || $targetStatusId === false || $targetStatusId < 1) {
            $_SESSION['manager_status_message'] = [
                'type' => 'danger',
                'text' => 'Le statut demandé est invalide.',
            ];
            Flight::redirect(
                $entretienId !== false && $entretienId > 0
                    ? '/gestionnaire/entretiens/' . (int) $entretienId
                    : '/gestionnaire/entretiens'
            );
            return;
        }

        try {
            (new EntretienModel(Flight::db()))->transitionStatusForManager(
                (int) $entretienId,
                $managerId,
                (int) $targetStatusId
            );
            $_SESSION['manager_status_message'] = [
                'type' => 'success',
                'text' => 'Le statut a été mis à jour. Le paiement a été enregistré si l’entretien est terminé.',
            ];
        } catch (DomainException $error) {
            $_SESSION['manager_status_message'] = [
                'type' => 'danger',
                'text' => $error->getMessage(),
            ];
        } catch (PDOException $error) {
            $_SESSION['manager_status_message'] = [
                'type' => 'danger',
                'text' => 'La mise à jour a échoué. Aucun changement n’a été enregistré.',
            ];
        }

        Flight::redirect('/gestionnaire/entretiens/' . (int) $entretienId);
    }

    public function getAll()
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
        $entretien = new EntretienModel($db);
        $perPage = (new AppSettingModel($db))->getPaginationPageSize();
        $totalResults = $entretien->countEntretiens($userId, $search);
        $totalPages = max(1, (int) ceil($totalResults / $perPage));
        $page = min($page, $totalPages);
        $liste = $entretien->getEntretiens($userId, $search, $perPage, ($page - 1) * $perPage);

        Flight::render('entretien/list', [
            'liste' => $liste,
            'search' => $search,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
        ]);
    }

    public function form()
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $rawVehicleId = Flight::request()->query->vehicule ?? '';
        $vehicleId = $rawVehicleId === '' ? null : filter_var($rawVehicleId, FILTER_VALIDATE_INT);
        if ($vehicleId !== null) {
            $vehicle = $vehicleId !== false && $vehicleId > 0
                ? (new VehiculeModel(Flight::db()))->findById((int) $vehicleId, $userId)
                : null;
            if ($vehicle === null) {
                Flight::redirect('/vehicules');
                return;
            }
        } else {
            $vehicle = null;
        }

        $this->renderForm([], [], $vehicle, $userId);
    }

    public function find($id)
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $e = new EntretienModel(Flight::db());

        $entretien = $e->getEntretienId((int) $id, $userId);
        Flight::render('entretien/fiche', [
            'entretien' => $entretien,
            'historique' => $entretien === null ? [] : $e->getStatusHistory((int) $id),
        ]);
    }

    public function findWithoutUser($id)
    {
        $e = new EntretienModel(Flight::db());

        $entretien = $e->getEntretienIdWithoutCurrentUser((int) $id);
        Flight::render('entretien/fiche', [
            'entretien' => $entretien,
            'historique' => $entretien === null ? [] : $e->getStatusHistory((int) $id),
        ]);
    }

    public function create()
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $request = Flight::request();
        $data = $request->data;

        $values = [
            'vehicule_id' => (string) ($data->vehicule_id ?? ''),
            'nom' => trim((string) ($data->nom ?? '')),
            'matricule' => trim((string) ($data->matricule ?? '')),
            'marque' => (string) ($data->marque ?? ''),
            'categorie' => (string) ($data->categorie ?? ''),
            'dateEntretien' => (string) ($data->dateEntretien ?? ''),
            'typeEntretien' => (string) ($data->typeEntretien ?? ''),
        ];
        $selectedVehicle = null;
        if ($values['vehicule_id'] !== '') {
            $vehicleId = filter_var($values['vehicule_id'], FILTER_VALIDATE_INT);
            if ($vehicleId !== false && $vehicleId > 0) {
                $selectedVehicle = (new VehiculeModel(Flight::db()))->findById((int) $vehicleId, $userId);
            }
            if ($selectedVehicle === null) {
                $this->renderForm($values, [
                    '_global' => 'Le véhicule sélectionné est introuvable ou ne vous appartient pas.',
                ], null, $userId);
                return;
            }
        }

        $errors = $this->validate($values, $selectedVehicle !== null);

        if ($errors !== []) {
            $this->renderForm($values, $errors, $selectedVehicle, $userId);
            return;
        }

        $db = Flight::db();

        try {
            $db->beginTransaction();

            if ($selectedVehicle !== null) {
                $vehiculeId = (int) $selectedVehicle['id'];
            } else {
                $vehicule = new VehiculeModel($db);
                $vehiculeId = $vehicule->create(
                    $values['nom'],
                    $values['matricule'],
                    (int) $values['categorie'],
                    (int) $values['marque'],
                    $userId
                );
            }

            $entretien = new EntretienModel($db);
            $entretien->create($vehiculeId, $values['dateEntretien'], (int) $values['typeEntretien'], $userId);

            $db->commit();
            Flight::redirect('/entretiens');
        } catch (DomainException $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $this->renderForm($values, [
                'typeEntretien' => $error->getMessage(),
            ], $selectedVehicle, $userId);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $this->renderForm($values, [
                '_global' => "L'enregistrement a échoué. Veuillez réessayer.",
            ], $selectedVehicle, $userId);
        }
    }

    private function validate(array $values, bool $vehicleIsSelected = false): array
    {
        $errors = [];

        if (!$vehicleIsSelected) {
            if ($values['nom'] === '') {
                $errors['nom'] = 'Le nom du véhicule est obligatoire.';
            }
            if (filter_var($values['marque'], FILTER_VALIDATE_INT) === false || (int) $values['marque'] < 1) {
                $errors['marque'] = 'Veuillez sélectionner une marque.';
            }
            if (filter_var($values['categorie'], FILTER_VALIDATE_INT) === false || (int) $values['categorie'] < 1) {
                $errors['categorie'] = 'Veuillez sélectionner une catégorie.';
            }
        }
        if ($values['dateEntretien'] === '') {
            $errors['dateEntretien'] = "La date d'entretien est obligatoire.";
        }
        if (filter_var($values['typeEntretien'], FILTER_VALIDATE_INT) === false || (int) $values['typeEntretien'] < 1) {
            $errors['typeEntretien'] = "Veuillez sélectionner un type d'entretien.";
        }

        return $errors;
    }

    private function renderForm(
        array $values = [],
        array $errors = [],
        ?array $selectedVehicle = null,
        ?int $userId = null
    ): void {
        $userId = $userId ?? $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $marques = new MarqueModel(Flight::db());
        $type = new TypeEntretienModel(Flight::db());
        $categorie = new CategorieModel(Flight::db());

        Flight::render('entretien/form', [
            'marques' => $marques->getAll(),
            'types' => $type->getAll(),
            'categories' => $categorie->getCategories(),
            'values' => $values,
            'errors' => $errors,
            'vehicule' => $selectedVehicle,
        ]);
    }

    public function services(): void
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            Flight::redirect('/');
            return;
        }

        $db = Flight::db();
        $typeModel = new \app\models\TypeEntretienModel($db);
        $types = $typeModel->getAll();

        Flight::render('entretien/services', [
            'types' => $types,
        ]);
    }

    private function currentUserId(): ?int
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            return null;
        }

        $userId = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
        return $userId !== false && $userId > 0 ? (int) $userId : null;
    }

    private function validDate($value): ?string
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $value));
        return checkdate($month, $day, $year) ? $value : null;
    }

    private function managerListUrl(): string
    {
        $query = Flight::request()->query;
        $params = [];
        foreach (['q', 'date_debut', 'date_fin', 'statut', 'page'] as $key) {
            $value = $query->$key ?? null;
            if (is_scalar($value) && (string) $value !== '') {
                $params[$key] = (string) $value;
            }
        }

        return '/gestionnaire/entretiens' . ($params === [] ? '' : '?' . http_build_query($params));
    }
}
