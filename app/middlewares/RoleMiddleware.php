<?php

declare(strict_types=1);

namespace app\middlewares;

use Flight;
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

        $role = strtolower((string) ($user['role'] ?? ''));
        if (!\in_array($role, $this->allowedRoles, true)) {
            Flight::halt(403, 'Accès interdit.');
        }

        return true;
    }
}
