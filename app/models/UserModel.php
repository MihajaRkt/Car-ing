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
    }

    public function emailExists($email)
    {
        $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
        $st->execute([(string)$email]);
        return (bool)$st->fetchColumn();
    }

    public function findByEmail($email)
    {
        $st = $this->pdo->prepare("
            SELECT users.id, users.nom, users.prenom, users.email, users.telephone, role.nom AS role
            FROM users
            LEFT JOIN role ON role.id = users.idrole
            WHERE users.email = ?
            LIMIT 1
        ");
        $st->execute([(string)$email]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $st = $this->pdo->prepare("
            SELECT users.id, users.nom, users.prenom, users.email, users.telephone, role.nom AS role, users.password_hash
            FROM users
            LEFT JOIN role ON role.id = users.idrole
            WHERE users.id = ?
            LIMIT 1
        ");
        $st->execute([(int)$id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($id, $nom, $prenom, $telephone, $email)
    {
        $st = $this->pdo->prepare("
            UPDATE users
            SET nom = ?, prenom = ?, telephone = ?, email = ?
            WHERE id = ?
        ");
        return $st->execute([(string)$nom, (string)$prenom, (string)$telephone, (string)$email, (int)$id]);
    }

    public function emailExistsExceptId($email, $id)
    {
        $st = $this->pdo->prepare("
            SELECT 1 FROM users WHERE email = ? AND id != ? LIMIT 1
        ");
        $st->execute([(string)$email, (int)$id]);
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
