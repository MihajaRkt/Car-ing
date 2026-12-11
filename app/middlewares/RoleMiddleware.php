<?php

declare(strict_types=1);

namespace app\middlewares;

use Flight;
use app\models\AppSettingModel;
use app\models\UserModel;
use RuntimeException;

final class RoleMiddleware
{
    /** @var string[] */
    private array $allowedRoles;

    /** @param string[] $allowedRoles */
    public function __construct(array $allowedRoles)
    {
        $this->allowedRoles = \array_map('strtolower', $allowedRoles);
    }

    public function before(array $params): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
            throw new RuntimeException('Impossible de démarrer la session.');
        }

        $user = $_SESSION['user'] ?? null;
        $token = $_SESSION['auth_token'] ?? null;
        $expiresAt = $_SESSION['auth_expires_at'] ?? null;

        if (
            !\is_array($user)
            || !\is_string($token)
            || $token === ''
            || !\is_int($expiresAt)
            || $expiresAt <= time()
        ) {
            unset($_SESSION['user'], $_SESSION['auth_token'], $_SESSION['auth_expires_at']);
            if (\is_int($expiresAt) && $expiresAt <= time()) {
                $_SESSION['auth_expired'] = true;
            }
            Flight::redirect('/');
            return false;
        }

        $freshUser = (new UserModel(Flight::db()))->findById((int) ($user['id'] ?? 0));
        if (!is_array($freshUser)) {
            unset($_SESSION['user'], $_SESSION['auth_token'], $_SESSION['auth_expires_at']);
            Flight::redirect('/login');
            return false;
        }
        if (empty($freshUser['email_verified_at'])) {
            unset($_SESSION['user'], $_SESSION['auth_token'], $_SESSION['auth_expires_at']);
            $_SESSION['verification_required'] = true;
            Flight::redirect('/login?verificationRequired=1');
            return false;
        }

        unset($freshUser['password_hash']);
        $_SESSION['user'] = $freshUser;
        $role = strtolower((string) ($freshUser['role'] ?? ''));
        if (!\in_array($role, $this->allowedRoles, true)) {
            \ob_start();
            Flight::render('errors/error', [
                'statusCode' => 403,
                'title' => 'Accès interdit',
                'message' => "Vous n'avez pas les autorisations nécessaires pour accéder à cette page.",
                'baseUrl' => \defined('BASE_URL') ? BASE_URL . '/' : '/',
                'nonce' => (string) Flight::get('csp_nonce'),
            ]);
            $html = (string) \ob_get_clean();

            Flight::halt(403, $html);
            return false;
        }

        $_SESSION['auth_expires_at'] = time()
            + (new AppSettingModel(Flight::db()))->getAuthExpiresDelay();

        return true;
    }
}
