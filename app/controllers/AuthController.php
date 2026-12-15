<?php

namespace app\controllers;

use app\models\AppSettingModel;
use app\models\AuditLogModel;
use app\models\TypeEntretienModel;
use app\models\UserPreferenceModel;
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

    public function formOubliPassword() {
        Flight::render('auth/password-forgot');
    }

    public function requestPasswordReset()
    {
        $errors = ['email' => '', '_global' => ''];
        $values = ['email' => ''];

        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            $email = trim((string)($req->data->email ?? ''));
            $values['email'] = $email;

            if ($email === '') {
                $errors['email'] = t('email_obligatoire');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = t('email_invalide');
            } else {
                $userModel = new UserModel(Flight::db());
                $user = $userModel->findByEmail($email);
                if (is_array($user)) {
                    $token = $userModel->createPasswordResetToken((int)$user['id']);
                    $resetLink = (defined('BASE_URL') ? BASE_URL : '') . "/auth/reset-password?token=" . urlencode($token);

                    $this->sendPasswordResetEmail($email, $resetLink);

                    error_log("[PASSWORD RESET] Pour: $email | Lien: $resetLink");
                }
            }

            Flight::render('auth/password-forgot-sent', [
                'email' => $email,
            ]);
            return;
        }

        Flight::render('auth/password-forgot', [
            'values' => $values,
            'errors' => $errors,
        ]);
    }

    private function sendPasswordResetEmail(string $email, string $resetLink): void
    {
    }

    public function showResetPasswordForm()
    {
        $token = (string)($_GET['token'] ?? '');
        $errors = ['token' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];

        if ($token === '') {
            $errors['token'] = t('jeton_manquant');
        } else {
            $userModel = new UserModel(Flight::db());
            $tokenData = $userModel->validatePasswordResetToken($token);
            if (!$tokenData) {
                $errors['token'] = t('jeton_invalide');
            }
        }

        Flight::render('auth/reset-password', [
            'token' => $token,
            'errors' => $errors,
        ]);
    }

    public function processResetPassword()
    {
        $token = (string)($_POST['token'] ?? '');
        $errors = ['token' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
        $values = ['token' => $token];

        $password = (string)($_POST['password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if ($token === '') {
            $errors['token'] = t('jeton_manquant');
        }

        if (strlen($password) < 8) {
            $errors['password'] = t('mot_de_passe_trop_court');
        }
        if (strlen($confirmPassword) < 8) {
            $errors['confirm_password'] = t('confirmer_mot_de_passe_trop_court');
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = t('mots_de_passe_differents');
            if ($errors['password'] === '') {
                $errors['password'] = t('verifier_mot_de_passe_confirmation');
            }
        }

        $ok = true;
        foreach ($errors as $m) {
            if ($m !== '') {
                $ok = false;
                break;
            }
        }

        if ($ok) {
            $userModel = new UserModel(Flight::db());
            $tokenData = $userModel->validatePasswordResetToken($token);

            if ($tokenData) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $userModel->updatePassword((int)$tokenData['user_id'], $hash);
                $userModel->markPasswordResetTokenUsed((int)$tokenData['id']);

                Flight::redirect('/login?reset=1');
                return;
            } else {
                $errors['token'] = t('jeton_invalide');
            }
        }

        Flight::render('auth/reset-password', [
            'token' => $token,
            'errors' => $errors,
        ]);
    }

    public function changePassword()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }

        $errors = ['email' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
        $values = [];

        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            $oldPassword = (string)($req->data->old_password ?? '');
            $newPassword = (string)($req->data->password ?? '');
            $confirmPassword = (string)($req->data->confirm_password ?? '');

            $userModel = new UserModel(Flight::db());
            $dbUser = $userModel->findById((int)$user['id']);

            if (!is_array($dbUser) || !password_verify($oldPassword, $dbUser['password_hash'] ?? '')) {
                $errors['old_password'] = t('ancien_mot_de_passe_incorrect');
            }
            if (strlen($newPassword) < 8) {
                $errors['password'] = t('mot_de_passe_trop_court');
            }
            if (strlen($confirmPassword) < 8) {
                $errors['confirm_password'] = t('confirmer_mot_de_passe_trop_court');
            } elseif ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = t('mots_de_passe_differents');
                if ($errors['password'] === '') {
                    $errors['password'] = t('verifier_mot_de_passe_confirmation');
                }
            }

            $ok = true;
            foreach ($errors as $m) {
                if ($m !== '') {
                    $ok = false;
                    break;
                }
            }

            if ($ok) {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $userModel->updatePassword((int)$user['id'], $hash);

                Flight::redirect('/profile?passwordChanged=1');
                return;
            }

            $values = [
                'old_password' => $oldPassword,
                'password' => $newPassword,
                'confirm_password' => $confirmPassword,
            ];
        }

        Flight::render('profile/password', [
            'user' => $user,
            'values' => $values,
            'errors' => $errors,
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
                'errors' => ['_global' => t('erreur_serveur_validation')],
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
                'errors' => ['_global' => t('erreur_serveur_validation')],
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
            // Log failed login attempt
            $auditLog = new AuditLogModel(Flight::db());
            $email = strtolower(trim($res['values']['email'] ?? ''));
            $userModel = new UserModel(Flight::db());
            $existingUser = $userModel->findByEmail($email);
            $auditUserId = is_array($existingUser) ? (int)$existingUser['id'] : null;
            $auditLog->log($auditUserId, 'LOGIN_FAILED', 'user', $auditUserId, 'Email: ' . $email . ($login['locked'] ? ' (compte verrouillé)' : ''));

            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => [
                    'email' => '',
                    'password' => '',
                    '_global' => $login['locked']
                        ? t('trop_de_tentatives')
                        : t('email_ou_mot_de_passe_incorrect')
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

        $prefModel = new UserPreferenceModel(Flight::db());
        $prefs = $prefModel->getAll((int)$u['id']);

        $this->ensureSessionStarted();
        if (!session_regenerate_id(true)) {
            throw new RuntimeException("Impossible de renouveler l'identifiant de session.");
        }

        $_SESSION['user'] = $u;
        $_SESSION['user']['language'] = $prefs['language'] ?? 'fr';
        $_SESSION['user']['notifications'] = $prefs['notifications_enabled'] ?? true;
        $_SESSION['auth_token'] = bin2hex(random_bytes(32));
        $_SESSION['auth_expires_at'] = time()
            + (new AppSettingModel(Flight::db()))->getAuthExpiresDelay();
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

    public function editProfile()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }

        $prefModel = new UserPreferenceModel(Flight::db());
        $prefs = $prefModel->getAll((int)$user['id']);

        $errors = ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', '_global' => ''];
        $values = [
            'nom' => $user['nom'] ?? '',
            'prenom' => $user['prenom'] ?? '',
            'telephone' => $user['telephone'] ?? '',
            'email' => $user['email'] ?? '',
            'language' => $prefs['language'] ?? 'fr',
            'notifications' => $prefs['notifications_enabled'] ?? true,
        ];

        $userModel = new UserModel(Flight::db());
        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            $values['nom'] = trim((string)($req->data->nom ?? ''));
            $values['prenom'] = trim((string)($req->data->prenom ?? ''));
            $values['telephone'] = preg_replace('/\s+/', '', trim((string)($req->data->telephone ?? '')));
            $values['email'] = trim((string)($req->data->email ?? ''));
            $values['language'] = (string)($req->data->language ?? 'fr');
            $values['notifications'] = isset($req->data->notifications) ? (bool)$req->data->notifications : false;

            if (mb_strlen($values['nom']) < 2) {
                $errors['nom'] = t('nom_trop_court');
            }
            if (mb_strlen($values['prenom']) < 2) {
                $errors['prenom'] = t('prenom_trop_court');
            }
            if ($values['email'] === '') {
                $errors['email'] = t('email_obligatoire');
            } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = t('email_invalide');
            } elseif ($userModel->emailExistsExceptId($values['email'], (int)$user['id'])) {
                $errors['email'] = t('email_deja_utilise');
            }
            if (strlen($values['telephone']) < 8 || strlen($values['telephone']) > 15 || !preg_match('/^[0-9]+$/', $values['telephone'])) {
                $errors['telephone'] = t('telephone_invalide');
            }

            $ok = true;
            foreach ($errors as $m) {
                if ($m !== '') {
                    $ok = false;
                    break;
                }
            }

            if ($ok) {
                $language = in_array($values['language'], ['fr', 'en'], true) ? $values['language'] : 'fr';
                $userModel->updateProfile((int)$user['id'], $values['nom'], $values['prenom'], $values['telephone'], $values['email']);
                $prefModel->setLanguage((int)$user['id'], $language);
                $prefModel->setNotificationsEnabled((int)$user['id'], $values['notifications']);

                $_SESSION['user']['nom'] = $values['nom'];
                $_SESSION['user']['prenom'] = $values['prenom'];
                $_SESSION['user']['telephone'] = $values['telephone'];
                $_SESSION['user']['email'] = $values['email'];
                // Sans cela, la nouvelle langue ne s'appliquait qu'au prochain login.
                $_SESSION['user']['language'] = $language;
                $GLOBALS['current_lang'] = $language;
                $values['language'] = $language;

                Flight::redirect('/profile?updated=1');
                return;
            }
        }

        Flight::render('profile/edit', [
            'user' => $user,
            'values' => $values,
            'errors' => $errors,
            'current_lang' => $values['language'],
        ]);
    }

    public function reinitialiser()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }

        $errors = ['email' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
        $values = [];

        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            $email = (string)($req->data->email ?? '');
            $newPassword = (string)($req->data->password ?? '');
            $confirmPassword = (string)($req->data->confirm_password ?? '');

            $userModel = new UserModel(Flight::db());
            $dbUser = $userModel->findByEmail($email);

            if (!$dbUser || $dbUser == null) {
                $errors['email'] = t('email_lie_a_aucun_compte');
            }
            if (strlen($newPassword) < 8) {
                $errors['password'] = t('mot_de_passe_trop_court');
            }
            if (strlen($confirmPassword) < 8) {
                $errors['confirm_password'] = t('confirmer_mot_de_passe_trop_court');
            } elseif ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = t('mots_de_passe_differents');
                if ($errors['password'] === '') {
                    $errors['password'] = t('verifier_mot_de_passe_confirmation');
                }
            }

            $ok = true;
            foreach ($errors as $m) {
                if ($m !== '') {
                    $ok = false;
                    break;
                }
            }

            if ($ok) {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $userModel->updatePassword((int)$dbUser['id'], $hash);

                Flight::redirect('/profile?passwordChanged=1');
                return;
            }

            $values = [
                'email' => $email,
                'password' => $newPassword,
                'confirm_password' => $confirmPassword,
            ];
        }

        // Flight::render('auth/password', [
        //     'user' => $user,
        //     'values' => $values,
        //     'errors' => $errors,
        // ]);
        Flight::redirect('/auth/login');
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
                Flight::redirect('/admin');
                return;
            case 'visiteur':
            default:
                Flight::redirect('/');
        }
    }

    public function changeLanguage()
    {
        $this->ensureSessionStarted();

        $language = (string) (Flight::request()->data->language ?? 'fr');
        $allowedLanguages = ['fr', 'en'];
        if (!in_array($language, $allowedLanguages, true)) {
            $language = 'fr';
        }

        $user = $_SESSION['user'] ?? null;
        if (is_array($user)) {
            // Utilisateur connecté : la langue est persistée en base.
            $prefModel = new UserPreferenceModel(Flight::db());
            $prefModel->setLanguage((int)$user['id'], $language);
            $_SESSION['user']['language'] = $language;
        } else {
            // Invité : la langue est gardée pour la durée de la session.
            $_SESSION['language'] = $language;
        }
        $GLOBALS['current_lang'] = $language;

        // Le sélecteur recharge ensuite la page courante avec la nouvelle langue.
        Flight::json(['success' => true, 'language' => $language]);
    }
}
