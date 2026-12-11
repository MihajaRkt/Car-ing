<?php

namespace app\models;

use PDO;
use RuntimeException;

class UserModel
{

    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS login_attempts (
                email TEXT PRIMARY KEY,
                failed_attempts INTEGER NOT NULL DEFAULT 0,
                locked_until INTEGER
            )
        ");
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS email_send_limits (
                user_id INTEGER NOT NULL,
                purpose TEXT NOT NULL,
                last_sent_at INTEGER NOT NULL,
                PRIMARY KEY (user_id, purpose)
            )
        ");
    }

    public function emailExists($email)
    {
        $st = $this->pdo->prepare("
            SELECT 1 FROM users
            WHERE lower(email) = lower(?) OR lower(new_email) = lower(?)
            LIMIT 1
        ");
        $normalizedEmail = trim((string) $email);
        $st->execute([$normalizedEmail, $normalizedEmail]);
        return (bool)$st->fetchColumn();
    }

    public function findByEmail($email)
    {
        $st = $this->pdo->prepare("
            SELECT users.id, users.nom, users.prenom, users.email, users.email_verified_at,
                   users.new_email, users.telephone, role.nom AS role
            FROM users
            LEFT JOIN role ON role.id = users.idrole
            WHERE lower(users.email) = lower(?)
            LIMIT 1
        ");
        $st->execute([(string)$email]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $st = $this->pdo->prepare("
            SELECT users.id, users.nom, users.prenom, users.email, users.email_verified_at,
                   users.new_email, users.telephone, role.nom AS role, users.password_hash
            FROM users
            LEFT JOIN role ON role.id = users.idrole
            WHERE users.id = ?
            LIMIT 1
        ");
        $st->execute([(int)$id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($id, $nom, $prenom, $telephone)
    {
        $st = $this->pdo->prepare("
            UPDATE users
            SET nom = ?, prenom = ?, telephone = ?
            WHERE id = ?
        ");
        return $st->execute([(string)$nom, (string)$prenom, (string)$telephone, (int)$id]);
    }

    public function emailExistsExceptId($email, $id)
    {
        $st = $this->pdo->prepare("
            SELECT 1 FROM users
            WHERE id != ? AND (lower(email) = lower(?) OR lower(new_email) = lower(?))
            LIMIT 1
        ");
        $st->execute([(int)$id, (string)$email, (string)$email]);
        return (bool)$st->fetchColumn();
    }

    public function updatePassword($id, $hash)
    {
        $st = $this->pdo->prepare("
            UPDATE users
            SET password_hash = ?
            WHERE id = ?
        ");
        return $st->execute([(string)$hash, (int)$id]);
    }

    public function create(string $nom, string $prenom, string $email, string $hash, string $telephone)
    {
        $roleId = $this->pdo->query("SELECT id FROM role WHERE lower(nom) = 'client' LIMIT 1")->fetchColumn();
        if ($roleId === false) {
            throw new RuntimeException("Le rôle Client n'existe pas.");
        }

        $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone, idrole)
      VALUES(?,?,?,?,?,?)
    ");
        $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone, (int)$roleId]);
        return $this->pdo->lastInsertId();
    }

    /**
     * @return array{success:bool,locked:bool,attempts_remaining:int,retry_after:int}
     */
    public function login($email, $passw): array
    {
        $email = strtolower(trim((string) $email));
        $now = time();

        $attempt = $this->pdo->prepare("SELECT failed_attempts, locked_until FROM login_attempts WHERE email = ?");
        $attempt->execute([$email]);
        $attemptState = $attempt->fetch(PDO::FETCH_ASSOC);

        if (\is_array($attemptState) && $attemptState['locked_until'] !== null) {
            $lockedUntil = (int) $attemptState['locked_until'];
            if ($lockedUntil > $now) {
                return [
                    'success' => false,
                    'locked' => true,
                    'attempts_remaining' => 0,
                    'retry_after' => $lockedUntil - $now,
                ];
            }

            if ($lockedUntil <= $now) {
                $reset = $this->pdo->prepare("UPDATE login_attempts SET failed_attempts = 0, locked_until = NULL WHERE email = ?");
                $reset->execute([$email]);
            }
        }

        $st = $this->pdo->prepare("SELECT password_hash FROM users WHERE lower(email) = ? LIMIT 1");
        $st->execute([$email]);
        $passwordHash = $st->fetchColumn();

        if (\is_string($passwordHash) && password_verify((string) $passw, $passwordHash)) {
            $reset = $this->pdo->prepare("DELETE FROM login_attempts WHERE email = ?");
            $reset->execute([$email]);

            return [
                'success' => true,
                'locked' => false,
                'attempts_remaining' => 8,
                'retry_after' => 0,
            ];
        }

        $lockUntil = $now + 60;
        $record = $this->pdo->prepare("
            INSERT INTO login_attempts (email, failed_attempts, locked_until)
            VALUES (?, 1, NULL)
            ON CONFLICT(email) DO UPDATE SET
                failed_attempts = MIN(login_attempts.failed_attempts + 1, 8),
                locked_until = CASE
                    WHEN login_attempts.failed_attempts + 1 >= 8 THEN ?
                    ELSE NULL
                END
        ");
        $record->execute([$email, $lockUntil]);

        $attempt->execute([$email]);
        $attemptState = $attempt->fetch(PDO::FETCH_ASSOC);
        $failedAttempts = \is_array($attemptState) ? (int) $attemptState['failed_attempts'] : 1;
        $lockedUntil = \is_array($attemptState) && $attemptState['locked_until'] !== null
            ? (int) $attemptState['locked_until']
            : null;

        return [
            'success' => false,
            'locked' => $lockedUntil !== null && $lockedUntil > $now,
            'attempts_remaining' => max(0, 8 - $failedAttempts),
            'retry_after' => $lockedUntil !== null ? max(0, $lockedUntil - $now) : 0,
        ];
    }

    public function createPasswordResetToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = time() + 3600;

        $this->pdo->prepare("DELETE FROM password_reset_tokens WHERE user_id = ?")->execute([$userId]);

        $st = $this->pdo->prepare("
            INSERT INTO password_reset_tokens (user_id, token_hash, expires_at)
            VALUES (?, ?, ?)
        ");
        $st->execute([$userId, $tokenHash, $expiresAt]);

        return $token;
    }

    public function validatePasswordResetToken(string $token): ?array
    {
        $now = time();
        $st = $this->pdo->prepare("
            SELECT prt.id, prt.user_id, prt.token_hash, prt.expires_at, prt.used
            FROM password_reset_tokens prt
            WHERE prt.expires_at > ? AND prt.used = 0
        ");
        $st->execute([$now]);
        $tokens = $st->fetchAll(PDO::FETCH_ASSOC);

        foreach ($tokens as $row) {
            if (password_verify($token, $row['token_hash'])) {
                return $row;
            }
        }
        return null;
    }

    public function markPasswordResetTokenUsed(int $tokenId): void
    {
        $this->pdo->prepare("UPDATE password_reset_tokens SET used = 1 WHERE id = ?")->execute([$tokenId]);
    }

    public function deletePasswordResetToken(int $userId): void
    {
        $this->pdo->prepare("DELETE FROM password_reset_tokens WHERE user_id = ?")->execute([$userId]);
    }

    public function createEmailVerificationToken(int $userId): ?string
    {
        if (!$this->claimEmailSend($userId, 'verification')) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = time() + 86400;

        $st = $this->pdo->prepare("
            UPDATE users
            SET new_email_token_hash = ?, new_email_token_expires_at = ?
            WHERE id = ? AND email_verified_at IS NULL AND new_email IS NULL
        ");
        $st->execute([$tokenHash, $expiresAt, $userId]);

        return $st->rowCount() === 1 ? $token : null;
    }

    public function validateEmailVerificationToken(string $token): ?array
    {
        $now = time();
        $st = $this->pdo->prepare("
            SELECT id, email_verified_at, new_email_token_hash, new_email_token_expires_at
            FROM users
            WHERE new_email_token_expires_at > ? AND new_email_token_hash IS NOT NULL
              AND email_verified_at IS NULL AND new_email IS NULL
        ");
        $st->execute([$now]);
        $users = $st->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users as $row) {
            if (password_verify($token, $row['new_email_token_hash'])) {
                return $row;
            }
        }
        return null;
    }

    public function markEmailAsVerified(int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET email_verified_at = ?, new_email_token_hash = NULL, new_email_token_expires_at = NULL
            WHERE id = ? AND email_verified_at IS NULL AND new_email IS NULL
              AND new_email_token_hash IS NOT NULL AND new_email_token_expires_at > ?
        ");
        $now = time();
        $stmt->execute([$now, $userId, $now]);

        return $stmt->rowCount() === 1;
    }

    public function initiateEmailChange(int $userId, string $newEmail): ?string
    {
        if (!$this->claimEmailSend($userId, 'email_change')) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = time() + 86400;

        $stmt = $this->pdo->prepare("
            UPDATE users
            SET new_email = ?, new_email_token_hash = ?, new_email_token_expires_at = ?
            WHERE id = ? AND email_verified_at IS NOT NULL
              AND NOT EXISTS (
                  SELECT 1 FROM users other
                  WHERE other.id != users.id
                    AND (lower(other.email) = lower(?) OR lower(other.new_email) = lower(?))
              )
        ");
        $stmt->execute([$newEmail, $tokenHash, $expiresAt, $userId, $newEmail, $newEmail]);

        return $stmt->rowCount() === 1 ? $token : null;
    }

    public function resendEmailChange(int $userId): ?string
    {
        if (!$this->claimEmailSend($userId, 'email_change')) {
            return null;
        }

        $user = $this->findById($userId);
        if (!is_array($user) || empty($user['new_email']) || empty($user['email_verified_at'])) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = time() + 86400;
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET new_email_token_hash = ?, new_email_token_expires_at = ?
            WHERE id = ? AND new_email IS NOT NULL AND email_verified_at IS NOT NULL
        ");
        $stmt->execute([$tokenHash, $expiresAt, $userId]);

        return $stmt->rowCount() === 1 ? $token : null;
    }

    public function validateEmailChangeToken(string $token): ?array
    {
        $now = time();
        $st = $this->pdo->prepare("
            SELECT id, new_email, new_email_token_hash, new_email_token_expires_at
            FROM users
            WHERE new_email_token_expires_at > ? AND new_email IS NOT NULL AND new_email_token_hash IS NOT NULL
        ");
        $st->execute([$now]);
        $users = $st->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users as $row) {
            if (password_verify($token, $row['new_email_token_hash'])) {
                return $row;
            }
        }
        return null;
    }

    public function confirmEmailChange(int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET email = new_email, email_verified_at = ?, new_email = NULL, new_email_token_hash = NULL, new_email_token_expires_at = NULL
            WHERE id = ? AND new_email IS NOT NULL AND new_email_token_hash IS NOT NULL
              AND new_email_token_expires_at > ?
              AND NOT EXISTS (
                  SELECT 1 FROM users other
                  WHERE other.id != users.id AND lower(other.email) = lower(users.new_email)
              )
        ");
        $now = time();
        $stmt->execute([$now, $userId, $now]);

        return $stmt->rowCount() === 1;
    }

    public function cancelEmailChange(int $userId): void
    {
        $this->pdo->prepare("
            UPDATE users
            SET new_email = NULL, new_email_token_hash = NULL, new_email_token_expires_at = NULL
            WHERE id = ?
        ")->execute([$userId]);
    }

    public function resendEmailVerification(int $userId): ?string
    {
        return $this->createEmailVerificationToken($userId);
    }

    private function claimEmailSend(int $userId, string $purpose): bool
    {
        $now = time();
        $stmt = $this->pdo->prepare("
            INSERT INTO email_send_limits (user_id, purpose, last_sent_at)
            VALUES (?, ?, ?)
            ON CONFLICT(user_id, purpose) DO UPDATE
            SET last_sent_at = excluded.last_sent_at
            WHERE email_send_limits.last_sent_at <= excluded.last_sent_at - 60
        ");
        $stmt->execute([$userId, $purpose, $now]);

        return $stmt->rowCount() === 1;
    }

    /** @return array<int, array<string, mixed>> */
    public function getAllWithRoles(): array
    {
        $stmt = $this->pdo->query("
            SELECT u.id, u.nom, u.prenom, u.email, u.telephone, u.idrole, r.nom AS role
            FROM users u
            LEFT JOIN role r ON r.id = u.idrole
            ORDER BY u.id
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
