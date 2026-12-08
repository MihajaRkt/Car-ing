<?php

namespace app\controllers;

use app\models\TypeEntretienModel;
use app\services\UserService;
use app\services\Validator;
use app\models\UserModel;

use Flight;
use RuntimeException;
use Throwable;

class AuthController
{

    public function home()
    {
        $types = new TypeEntretienModel(Flight::db());
        Flight::render('accueil', [
            'list' => $types->getAll(),
        ]);
    }

    public function showLogin()
    {
        $this->ensureSessionStarted();
        $expired = !empty($_SESSION['auth_expired']);
        unset($_SESSION['auth_expired']);

        Flight::render('auth/login', [
            'values' => ['email' => '', 'password' => ''],
            'errors' => ['email' => '', 'password' => ''],
            'attemptsRemaining' => null,
            'authExpired' => $expired,
            'success' => false
        ]);
    }
    public static function showRegister()
    {
        Flight::render('auth/register', [
            'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
            'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
            'success' => false
        ]);
    }

    public static function validateRegisterAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $pdo  = Flight::db();
            $repo = new UserModel($pdo);

            $req = Flight::request();

            $input = [
                'nom' => $req->data->nom,
                'prenom' => $req->data->prenom,
                'email' => $req->data->email,
                'password' => $req->data->password,
                'confirm_password' => $req->data->confirm_password,
                'telephone' => $req->data->telephone,
            ];

            $res = Validator::validateRegister($input, $repo);

            Flight::json([
                'ok' => $res['ok'],
                'errors' => $res['errors'],
                'values' => $res['values'],
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            Flight::json([
                'ok' => false,
                'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
                'values' => []
            ]);
        }
    }

    public static function validateLoginAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $req = Flight::request();
            $input = [
                'email' => $req->data->email ?? '',
                'password' => $req->data->password ?? '',
            ];
            $res = Validator::validateLogin($input);

            Flight::json([
                'ok' => $res['ok'],
                'errors' => $res['errors'],
                'values' => $res['values'],
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            Flight::json([
                'ok' => false,
                'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
                'values' => []
            ]);
        }
    }

    public function postRegister()
    {
        $pdo  = Flight::db();
        $repo = new UserModel($pdo);
        $svc  = new UserService($pdo);

        $req = Flight::request();

        $input = [
            'nom' => $req->data->nom,
            'prenom' => $req->data->prenom,
            'email' => $req->data->email,
            'password' => $req->data->password,
            'confirm_password' => $req->data->confirm_password,
            'telephone' => $req->data->telephone,
        ];

        $res = Validator::validateRegister($input, $repo);

        if ($res['ok']) {
            $svc->register($res['values'], (string)$input['password']);

            $this->startSession($res['values']['email']);
            $this->redirectionByRole($_SESSION['user']);
            return;
        }

        Flight::render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function postLogin()
    {
        $req = Flight::request();
        $input = [
            'email' => $req->data->email ?? '',
            'password' => $req->data->password ?? '',
        ];
        $res = Validator::validateLogin($input);

        if (!$res['ok']) {
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => $res['errors'] + ['_global' => ''],
                'success' => false
            ]);
            return;
        }

        $svc = new UserService(Flight::db());
        $login = $svc->login($res['values']['email'], (string)$input['password']);
        if (!$login['success']) {
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => [
                    'email' => '',
                    'password' => '',
                    '_global' => $login['locked']
                        ? 'Trop de tentatives.'
                        : 'Email ou mot de passe incorrect.'
                ],
                'attemptsRemaining' => $login['attempts_remaining'] <= 3 && !$login['locked']
                    ? $login['attempts_remaining']
                    : null,
                'retryAfter' => $login['locked'] ? $login['retry_after'] : 0,
                'authExpired' => false,
                'success' => false
            ]);
            return;
        }

        $this->startSession($res['values']['email']);
        $this->redirectionByRole($_SESSION['user']);
    }

    public function startSession($email)
    {
        $user = new UserModel(Flight::db());
        $u = $user->findByEmail($email);

        if (!is_array($u)) {
            throw new RuntimeException('Utilisateur introuvable lors de la création de la session.');
        }

        $this->ensureSessionStarted();
        if (!session_regenerate_id(true)) {
            throw new RuntimeException("Impossible de renouveler l'identifiant de session.");
        }

        $_SESSION['user'] = $u;
        $_SESSION['auth_token'] = bin2hex(random_bytes(32));
        $_SESSION['auth_expires_at'] = time() + 900;
    }

    public function logout()
    {
        $this->ensureSessionStarted();
        unset($_SESSION['user'], $_SESSION['auth_token'], $_SESSION['auth_expires_at']);
        if (!session_regenerate_id(true)) {
            throw new RuntimeException("Impossible de renouveler l'identifiant de session.");
        }
        Flight::redirect('/');
    }

    public function profile()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }
        Flight::render('profile', [
            'user' => $user,
        ]);
    }

    private function ensureSessionStarted(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
            throw new RuntimeException('Impossible de démarrer la session.');
        }
    }

    private function redirectionByRole(array $user): void
    {
        $role = strtolower(trim((string) ($user['role'] ?? '')));

        switch ($role) {
            case 'gestionnaire':
                Flight::redirect('/gestionnaire/entretiens');
                return;
            case 'client':
                Flight::redirect('/entretiens');
                return;
            case 'admin':
            case 'visiteur':
            default:
                Flight::redirect('/');
        }
    }
}
