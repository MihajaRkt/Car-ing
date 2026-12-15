<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AuditLogModel;
use app\models\TypeEntretienModel;
use Flight;
use PDOException;
use RuntimeException;
use Throwable;

final class TypeEntretienController
{
    public function index(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $model = new TypeEntretienModel(Flight::db());
        Flight::render('admin/type-entretien-list', [
            'types' => $model->getAll(),
            'trashCount' => $model->countDeleted(),
            'message' => $this->takeMessage(),
        ]);
    }

    public function createForm(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        Flight::render('admin/type-entretien-form', [
            'values' => ['libelle' => '', 'description' => '', 'temps_estimation' => '', 'prix' => ''],
            'errors' => [],
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function create(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }
        if (!$this->hasValidCsrfToken(Flight::request()->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }

        $data = Flight::request()->data;
        $values = [
            'libelle' => trim((string) ($data->libelle ?? '')),
            'description' => trim((string) ($data->description ?? '')),
            'temps_estimation' => trim((string) ($data->temps_estimation ?? '')),
            'prix' => (string) ($data->prix ?? ''),
        ];
        $errors = $this->validate($values);
        if ($errors !== []) {
            Flight::render('admin/type-entretien-form', [
                'values' => $values,
                'errors' => $errors,
                'csrfToken' => $this->csrfToken(),
            ]);
            return;
        }

        try {
            (new TypeEntretienModel(Flight::db()))->create([
                'libelle' => $values['libelle'],
                'description' => $values['description'],
                'temps_estimation' => $values['temps_estimation'],
                'prix' => (int) $values['prix'],
            ]);
        } catch (PDOException $error) {
            Flight::render('admin/type-entretien-form', [
                'values' => $values,
                'errors' => ['_global' => 'La création du type d’entretien a échoué.'],
                'csrfToken' => $this->csrfToken(),
            ]);
            return;
        }

        $this->setMessage('success', 'Type d’entretien créé avec succès.');
        Flight::redirect('/admin/types-entretien');
    }

    public function deleteConfirm($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $typeId = $this->validId($id);
        $type = $typeId === null ? null : (new TypeEntretienModel(Flight::db()))->getById($typeId);
        if ($type === null) {
            $this->setMessage('warning', 'Le type demandé est introuvable ou déjà dans la corbeille.');
            Flight::redirect('/admin/types-entretien');
            return;
        }

        Flight::render('admin/type-entretien-delete', [
            'type' => $type,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function moveToTrash($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }
        if (!$this->hasValidCsrfToken(Flight::request()->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }
        if ((string) (Flight::request()->data->confirm_delete ?? '') !== '1') {
            Flight::redirect('/admin/types-entretien');
            return;
        }

        $typeId = $this->validId($id);
        $model = new TypeEntretienModel(Flight::db());
        $type = $typeId === null ? null : $model->getById($typeId);
        if ($type === null) {
            $this->setMessage('warning', 'Le type demandé est introuvable ou déjà dans la corbeille.');
            Flight::redirect('/admin/types-entretien');
            return;
        }

        try {
            $moved = $this->performAuditedMutation(
                fn(): bool => $model->moveToTrash($typeId),
                $typeId,
                'TYPE_ENTRETIEN_TRASHED',
                'Type déplacé dans la corbeille : ' . $type['libelle']
            );
        } catch (PDOException $error) {
            $this->setMessage('danger', 'Le type n’a pas été déplacé et le journal n’a pas été modifié.');
            Flight::redirect('/admin/types-entretien');
            return;
        }

        $this->setMessage(
            $moved ? 'success' : 'warning',
            $moved ? 'Type déplacé dans la corbeille.' : 'Le type a déjà été supprimé ou déplacé.'
        );
        Flight::redirect('/admin/types-entretien');
    }

    public function trash(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        Flight::render('admin/type-entretien-trash', [
            'types' => (new TypeEntretienModel(Flight::db()))->getDeleted(),
            'message' => $this->takeMessage(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function restore($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }
        if (!$this->hasValidCsrfToken(Flight::request()->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }
        if ((string) (Flight::request()->data->confirm_restore ?? '') !== '1') {
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        $typeId = $this->validId($id);
        $model = new TypeEntretienModel(Flight::db());
        $type = $typeId === null ? null : $model->getDeletedById($typeId);
        if ($type === null) {
            $this->setMessage('warning', 'Le type demandé n’est pas dans la corbeille.');
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        try {
            $restored = $this->performAuditedMutation(
                fn(): bool => $model->restore($typeId),
                $typeId,
                'TYPE_ENTRETIEN_RESTORED',
                'Type restauré : ' . $type['libelle'] . '; les entretiens associés sont restés inchangés.'
            );
        } catch (PDOException $error) {
            $this->setMessage('danger', 'La restauration a échoué et le journal n’a pas été modifié.');
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        $this->setMessage(
            $restored ? 'success' : 'warning',
            $restored ? 'Type restauré. Les entretiens associés sont restés inchangés.' : 'Le type n’est plus dans la corbeille.'
        );
        Flight::redirect('/admin/types-entretien/corbeille');
    }

    public function permanentDeleteConfirm($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $typeId = $this->validId($id);
        $type = $typeId === null ? null : (new TypeEntretienModel(Flight::db()))->getDeletedById($typeId);
        if ($type === null) {
            $this->setMessage('warning', 'Le type demandé n’est pas dans la corbeille.');
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        Flight::render('admin/type-entretien-force-delete', [
            'type' => $type,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function permanentDelete($id): void
    {
        if (!$this->requireAdmin()) {
            return;
        }
        if (!$this->hasValidCsrfToken(Flight::request()->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }
        if ((string) (Flight::request()->data->confirm_delete ?? '') !== '1') {
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        $typeId = $this->validId($id);
        $model = new TypeEntretienModel(Flight::db());
        $type = $typeId === null ? null : $model->getDeletedById($typeId);
        if ($type === null) {
            $this->setMessage('warning', 'Le type demandé n’est pas dans la corbeille.');
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }
        if ((int) $type['linked_count'] > 0) {
            $this->setMessage('danger', 'Suppression définitive refusée : des entretiens utilisent encore ce type.');
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        try {
            $deleted = $this->performAuditedMutation(
                fn(): bool => $model->deletePermanently($typeId),
                $typeId,
                'TYPE_ENTRETIEN_PERMANENTLY_DELETED',
                'Type supprimé définitivement : ' . $type['libelle']
            );
        } catch (PDOException $error) {
            $this->setMessage('danger', 'La suppression définitive a échoué; aucune modification n’a été enregistrée.');
            Flight::redirect('/admin/types-entretien/corbeille');
            return;
        }

        $this->setMessage(
            $deleted ? 'success' : 'warning',
            $deleted ? 'Type supprimé définitivement.' : 'Le type a changé ou possède des entretiens associés.'
        );
        Flight::redirect('/admin/types-entretien/corbeille');
    }

    private function performAuditedMutation(callable $change, int $typeId, string $action, string $details): bool
    {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            if (!$change()) {
                $db->rollBack();
                return false;
            }

            $adminId = (int) ($_SESSION['user']['id'] ?? 0);
            (new AuditLogModel($db))->logRequired(
                $adminId > 0 ? $adminId : null,
                $action,
                'typeEntretien',
                $typeId,
                $details
            );
            $db->commit();

            return true;
        } catch (Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }

    private function requireAdmin(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
            throw new RuntimeException('Impossible de démarrer la session.');
        }

        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return false;
        }
        if (strtolower((string) ($user['role'] ?? '')) !== 'admin') {
            Flight::halt(403, 'Accès interdit.');
            return false;
        }

        return true;
    }

    private function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function hasValidCsrfToken($token): bool
    {
        $expected = $_SESSION['csrf_token'] ?? null;

        return is_string($token)
            && is_string($expected)
            && $expected !== ''
            && hash_equals($expected, $token);
    }

    private function validId($id): ?int
    {
        $typeId = filter_var($id, FILTER_VALIDATE_INT);

        return $typeId !== false && $typeId > 0 ? $typeId : null;
    }

    private function takeMessage(): ?array
    {
        $message = $_SESSION['admin_message'] ?? null;
        unset($_SESSION['admin_message']);

        return is_array($message) ? $message : null;
    }

    private function setMessage(string $type, string $text): void
    {
        $_SESSION['admin_message'] = ['type' => $type, 'text' => $text];
    }

    /** @param array{libelle:string, description:string, temps_estimation:string, prix:string} $values */
    private function validate(array $values): array
    {
        $errors = [];
        if ($values['libelle'] === '') {
            $errors['libelle'] = 'Le libellé est obligatoire.';
        }
        if ($values['description'] === '') {
            $errors['description'] = 'La description est obligatoire.';
        }
        if ($values['temps_estimation'] === '') {
            $errors['temps_estimation'] = 'Le temps d’estimation est obligatoire.';
        }
        if ($values['prix'] === '' || filter_var($values['prix'], FILTER_VALIDATE_INT) === false || (int) $values['prix'] < 0) {
            $errors['prix'] = 'Le prix doit être un nombre positif.';
        }

        return $errors;
    }
}
