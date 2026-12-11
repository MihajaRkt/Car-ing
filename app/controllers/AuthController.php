<?php

namespace app\controllers;

use app\models\AppSettingModel;
use app\models\AuditLogModel;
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
                $errors['email'] = "L'email est obligatoire.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "L'email n'est pas valide.";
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
            $errors['token'] = 'Jeton manquant.';
        } else {
            $userModel = new UserModel(Flight::db());
            $tokenData = $userModel->validatePasswordResetToken($token);
            if (!$tokenData) {
                $errors['token'] = 'Jeton invalide ou expiré.';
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
            $errors['token'] = 'Jeton manquant.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if (strlen($confirmPassword) < 8) {
            $errors['confirm_password'] = 'Veuillez confirmer le mot de passe (min 8 caractères).';
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';
            if ($errors['password'] === '') {
                $errors['password'] = 'Vérifiez le mot de passe et sa confirmation.';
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
                $errors['token'] = 'Jeton invalide ou expiré.';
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
                $errors['old_password'] = 'L\'ancien mot de passe est incorrect.';
            }
            if (strlen($newPassword) < 8) {
                $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            if (strlen($confirmPassword) < 8) {
                $errors['confirm_password'] = 'Veuillez confirmer le mot de passe (min 8 caractères).';
            } elseif ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';
                if ($errors['password'] === '') {
                    $errors['password'] = 'Vérifiez le mot de passe et sa confirmation.';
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

    public function changeEmail()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }

        $errors = ['email' => '', 'password' => '', '_global' => ''];
        $values = ['email' => ''];

        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            $newEmail = trim((string)($req->data->email ?? ''));
            $password = (string)($req->data->password ?? '');
            $values['email'] = $newEmail;

            $userModel = new UserModel(Flight::db());
            $dbUser = $userModel->findById((int)$user['id']);

            if (!is_array($dbUser) || !password_verify($password, $dbUser['password_hash'] ?? '')) {
                $errors['password'] = 'Mot de passe actuel incorrect.';
            }
            if ($newEmail === '') {
                $errors['email'] = "L'email est obligatoire.";
            } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "L'email n'est pas valide.";
            } elseif ($userModel->emailExists($newEmail)) {
                $errors['email'] = "Cet email est déjà utilisé.";
            } elseif ($newEmail === $user['email']) {
                $errors['email'] = "C'est déjà votre email actuel.";
            }

            $ok = true;
            foreach ($errors as $m) {
                if ($m !== '') {
                    $ok = false;
                    break;
                }
            }

            if ($ok) {
                $token = $userModel->initiateEmailChange((int)$user['id'], $newEmail);
                $verifyLink = (defined('BASE_URL') ? BASE_URL : '') . "/auth/verify-email-change?token=" . urlencode($token);

                $this->sendEmailChangeConfirmationEmail($newEmail, $verifyLink);
                error_log("[EMAIL CHANGE] Pour: {$user['email']} -> {$newEmail} | Lien: $verifyLink");

                Flight::redirect('/profile?emailChangeSent=1');
                return;
            }
        }

        Flight::render('profile/email', [
            'user' => $user,
            'values' => $values,
            'errors' => $errors,
        ]);
    }

    private function sendEmailChangeConfirmationEmail(string $newEmail, string $verifyLink): void
    {
    }

    public function verifyEmailChange()
    {
        $token = (string)($_GET['token'] ?? '');
        $errors = ['token' => '', '_global' => ''];

        if ($token === '') {
            $errors['token'] = 'Jeton manquant.';
        } else {
            $userModel = new UserModel(Flight::db());
            $userData = $userModel->validateEmailChangeToken($token);
            if (!$userData) {
                $errors['token'] = 'Jeton invalide ou expiré.';
            } else {
                $userModel->confirmEmailChange((int)$userData['id']);
                Flight::redirect('/profile?emailChanged=1');
                return;
            }
        }

        Flight::render('auth/verify-email-change', [
            'errors' => $errors,
        ]);
    }

    public function cancelEmailChange()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }

        $userModel = new UserModel(Flight::db());
        $userModel->cancelEmailChange((int)$user['id']);

        Flight::redirect('/profile?emailChangeCancelled=1');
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
            $userId = $svc->register($res['values'], (string)$input['password']);

            $token = $repo->createEmailVerificationToken((int)$userId);
            $verifyLink = (defined('BASE_URL') ? BASE_URL : '') . "/auth/verify-email?token=" . urlencode($token);

            $this->sendVerificationEmail($res['values']['email'], $verifyLink);

            error_log("[EMAIL VERIFICATION] Pour: {$res['values']['email']} | Lien: $verifyLink");

            Flight::render('auth/register', [
                'values' => $res['values'],
                'errors' => $res['errors'],
                'success' => true,
                'verificationSent' => true,
            ]);
            return;
        }

        Flight::render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    private function sendVerificationEmail(string $email, string $verifyLink): void
    {
    }

    public function verifyEmail()
    {
        $token = (string)($_GET['token'] ?? '');
        $errors = ['token' => '', '_global' => ''];

        if ($token === '') {
            $errors['token'] = 'Jeton manquant.';
        } else {
            $userModel = new UserModel(Flight::db());
            $userData = $userModel->validateEmailVerificationToken($token);
            if (!$userData) {
                $errors['token'] = 'Jeton invalide ou expiré.';
            } else {
                $userModel->markEmailAsVerified((int)$userData['id']);
                Flight::redirect('/login?verified=1');
                return;
            }
        }

        Flight::render('auth/verify-email', [
            'errors' => $errors,
        ]);
    }

    public function resendVerificationEmail()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }

        if (!empty($user['email_verified_at'])) {
            Flight::redirect('/profile?alreadyVerified=1');
            return;
        }

        $userModel = new UserModel(Flight::db());
        $token = $userModel->resendEmailVerification((int)$user['id']);
        $verifyLink = (defined('BASE_URL') ? BASE_URL : '') . "/auth/verify-email?token=" . urlencode($token);

        $this->sendVerificationEmail($user['email'], $verifyLink);
        error_log("[EMAIL VERIFICATION RESEND] Pour: {$user['email']} | Lien: $verifyLink");

        Flight::redirect('/profile?verificationResent=1');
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

        $userModel = new UserModel(Flight::db());
        $dbUser = $userModel->findByEmail($res['values']['email']);
        if (is_array($dbUser) && empty($dbUser['email_verified_at'])) {
            $resendLink = (defined('BASE_URL') ? BASE_URL : '') . '/auth/verify-email/resend';
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => [
                    'email' => '',
                    'password' => '',
                    '_global' => 'Veuillez vérifier votre adresse email avant de vous connecter.',
                ],
                'resendLink' => $resendLink,
                'attemptsRemaining' => null,
                'retryAfter' => 0,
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

        $errors = ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', '_global' => ''];
        $values = [
            'nom' => $user['nom'] ?? '',
            'prenom' => $user['prenom'] ?? '',
            'telephone' => $user['telephone'] ?? '',
            'email' => $user['email'] ?? '',
        ];

        $userModel = new UserModel(Flight::db());
        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            $values['nom'] = trim((string)($req->data->nom ?? ''));
            $values['prenom'] = trim((string)($req->data->prenom ?? ''));
            $values['telephone'] = preg_replace('/\s+/', '', trim((string)($req->data->telephone ?? '')));
            $values['email'] = trim((string)($req->data->email ?? ''));

            if (mb_strlen($values['nom']) < 2) {
                $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
            }
            if (mb_strlen($values['prenom']) < 2) {
                $errors['prenom'] = 'Le prénom doit contenir au moins 2 caractères.';
            }
            if ($values['email'] === '') {
                $errors['email'] = "L'email est obligatoire.";
            } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";
            } elseif ($userModel->emailExistsExceptId($values['email'], (int)$user['id'])) {
                $errors['email'] = "Cet email est déjà utilisé.";
            }
            if (strlen($values['telephone']) < 8 || strlen($values['telephone']) > 15 || !preg_match('/^[0-9]+$/', $values['telephone'])) {
                $errors['telephone'] = 'Le téléphone doit contenir entre 8 et 15 chiffres.';
            }

            $ok = true;
            foreach ($errors as $m) {
                if ($m !== '') {
                    $ok = false;
                    break;
                }
            }

            if ($ok) {
                $userModel->updateProfile((int)$user['id'], $values['nom'], $values['prenom'], $values['telephone'], $values['email']);

                $_SESSION['user']['nom'] = $values['nom'];
                $_SESSION['user']['prenom'] = $values['prenom'];
                $_SESSION['user']['telephone'] = $values['telephone'];
                $_SESSION['user']['email'] = $values['email'];

                Flight::redirect('/profile?updated=1');
                return;
            }
        }

        Flight::render('profile/edit', [
            'user' => $user,
            'values' => $values,
            'errors' => $errors,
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
                $errors['email'] = 'L\'email n\'est lie a aucune compte .';
            }
            if (strlen($newPassword) < 8) {
                $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            if (strlen($confirmPassword) < 8) {
                $errors['confirm_password'] = 'Veuillez confirmer le mot de passe (min 8 caractères).';
            } elseif ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';
                if ($errors['password'] === '') {
                    $errors['password'] = 'Vérifiez le mot de passe et sa confirmation.';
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
}
