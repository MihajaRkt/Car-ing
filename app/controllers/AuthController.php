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

    public function formOubliPassword()
    {
        $this->ensureSessionStarted();
        Flight::render('auth/password-forgot', [
            'values' => ['email' => ''],
            'errors' => ['email' => '', '_global' => ''],
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function requestPasswordReset()
    {
        $this->ensureSessionStarted();
        $csrfToken = $this->csrfToken();
        $errors = ['email' => '', '_global' => ''];
        $values = ['email' => ''];

        $req = Flight::request();
        if ($req->getMethod() === 'POST') {
            if (!$this->hasValidCsrfToken($req->data->csrf_token ?? null)) {
                Flight::render('auth/password-forgot', [
                    'values' => $values,
                    'errors' => ['email' => '', '_global' => 'La session du formulaire a expiré. Veuillez réessayer.'],
                    'csrfToken' => $csrfToken,
                ]);
                return;
            }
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
                    $resetLink = $this->applicationUrl() . "/auth/reset-password?token=" . urlencode($token);
                    $this->sendPasswordResetEmail($email, $resetLink);
                }
            }

            Flight::render('auth/password-forgot-sent');
            return;
        }

        Flight::render('auth/password-forgot', [
            'values' => $values,
            'errors' => $errors,
            'csrfToken' => $csrfToken,
        ]);
    }

    private function sendPasswordResetEmail(string $email, string $resetLink): bool
    {
        return $this->sendAccountEmail(
            $email,
            'Réinitialisez votre mot de passe',
            "Pour choisir un nouveau mot de passe, ouvrez ce lien :\n\n"
                . $resetLink . "\n\nCe lien expire dans une heure."
        );
    }

    public function showResetPasswordForm()
    {
        $this->ensureSessionStarted();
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
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function processResetPassword()
    {
        $this->ensureSessionStarted();
        if (!$this->hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }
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
            'csrfToken' => $this->csrfToken(),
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
        if (isset($_GET['emailChangeMailError'])) {
            $errors['_global'] = "L'envoi du courriel a échoué. Vérifiez la configuration du serveur mail et réessayez dans une minute.";
        } elseif (isset($_GET['emailChangeRateLimited'])) {
            $errors['_global'] = 'Un lien vient déjà d’être envoyé. Réessayez dans une minute.';
        }
        if ($req->getMethod() === 'POST') {
            if (!$this->hasValidCsrfToken($req->data->csrf_token ?? null)) {
                $errors['_global'] = 'La session du formulaire a expiré. Veuillez réessayer.';
            }
            $newEmail = strtolower(trim((string)($req->data->email ?? '')));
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
            } elseif (strtolower($newEmail) === strtolower((string) $user['email'])) {
                $errors['email'] = "C'est déjà votre email actuel.";
            } elseif ($userModel->emailExists($newEmail)) {
                $errors['email'] = "Cet email est déjà utilisé.";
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
                if ($token === null) {
                    $errors['_global'] = 'Un lien vient déjà d’être envoyé. Réessayez dans une minute.';
                } else {
                    $user['new_email'] = $newEmail;
                    $_SESSION['user']['new_email'] = $newEmail;
                    $verifyLink = $this->applicationUrl() . "/auth/verify-email-change?token=" . urlencode($token);
                    if (!$this->sendEmailChangeConfirmationEmail($newEmail, $verifyLink)) {
                        $errors['_global'] = "La demande est enregistrée, mais l'envoi du courriel a échoué. Vous pourrez renvoyer le lien dans une minute.";
                    } else {
                        Flight::redirect('/profile?emailChangeSent=1');
                        return;
                    }
                }
            }
        }

        Flight::render('profile/email', [
            'user' => $user,
            'values' => $values,
            'errors' => $errors,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    private function sendEmailChangeConfirmationEmail(string $newEmail, string $verifyLink): bool
    {
        return $this->sendAccountEmail(
            $newEmail,
            'Confirmez votre nouvelle adresse e-mail',
            "Pour confirmer le changement d'adresse e-mail, ouvrez ce lien :\n\n"
                . $verifyLink . "\n\nCe lien expire dans 24 heures."
        );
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
                if ($userModel->confirmEmailChange((int)$userData['id'])) {
                    Flight::redirect('/login?emailChanged=1');
                    return;
                }
                $errors['token'] = 'Cette adresse ne peut plus être confirmée. Demandez un nouveau lien.';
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

        $request = Flight::request();
        if ($request->getMethod() !== 'POST' || !$this->hasValidCsrfToken($request->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }

        $userModel = new UserModel(Flight::db());
        $userModel->cancelEmailChange((int)$user['id']);

        Flight::redirect('/profile?emailChangeCancelled=1');
    }

    public function resendEmailChange()
    {
        $this->ensureSessionStarted();
        $user = $_SESSION['user'] ?? null;
        $request = Flight::request();
        if (!is_array($user)) {
            Flight::redirect('/login');
            return;
        }
        if ($request->getMethod() !== 'POST' || !$this->hasValidCsrfToken($request->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }

        $userModel = new UserModel(Flight::db());
        $token = $userModel->resendEmailChange((int) $user['id']);
        if ($token !== null) {
            $dbUser = $userModel->findById((int) $user['id']);
            if (is_array($dbUser) && !empty($dbUser['new_email'])) {
                $verifyLink = $this->applicationUrl() . "/auth/verify-email-change?token=" . urlencode($token);
                if (!$this->sendEmailChangeConfirmationEmail((string) $dbUser['new_email'], $verifyLink)) {
                    Flight::redirect('/profile/email?emailChangeMailError=1');
                    return;
                }
            } else {
                Flight::redirect('/profile/email?emailChangeRateLimited=1');
                return;
            }
        } else {
            Flight::redirect('/profile/email?emailChangeRateLimited=1');
            return;
        }

        Flight::redirect('/profile?emailChangeSent=1');
    }

    public function showLogin()
    {
        $this->ensureSessionStarted();
        $expired = !empty($_SESSION['auth_expired']);
        unset($_SESSION['auth_expired']);

        Flight::render('auth/login', [
            'values' => ['email' => '', 'password' => ''],
            'errors' => ['email' => '', 'password' => ''],
            'csrfToken' => $this->csrfToken(),
            'attemptsRemaining' => null,
            'authExpired' => $expired,
            'verificationResent' => isset($_GET['verificationResent']),
            'verificationRequired' => isset($_GET['verificationRequired']),
            'emailChanged' => isset($_GET['emailChanged']),
            'success' => false
        ]);
    }
    public function showRegister()
    {
        Flight::render('auth/register', [
            'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
            'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
            'csrfToken' => $this->csrfToken(),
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
        $this->ensureSessionStarted();
        $csrfToken = $this->csrfToken();
        $pdo  = Flight::db();
        $repo = new UserModel($pdo);
        $svc  = new UserService($pdo);

        $req = Flight::request();
        if (!$this->hasValidCsrfToken($req->data->csrf_token ?? null)) {
            Flight::render('auth/register', [
                'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
                'errors' => ['_global' => 'La session du formulaire a expiré. Veuillez réessayer.'],
                'csrfToken' => $csrfToken,
                'success' => false,
            ]);
            return;
        }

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
            $verificationSent = false;
            if ($token !== null) {
                $verifyLink = $this->applicationUrl() . "/auth/verify-email?token=" . urlencode($token);
                $verificationSent = $this->sendVerificationEmail($res['values']['email'], $verifyLink);
            }

            Flight::render('auth/register', [
                'values' => $res['values'],
                'errors' => $res['errors'],
                'csrfToken' => $csrfToken,
                'success' => true,
                'verificationSent' => $verificationSent,
            ]);
            return;
        }

        Flight::render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'csrfToken' => $csrfToken,
            'success' => false
        ]);
    }

    private function sendVerificationEmail(string $email, string $verifyLink): bool
    {
        return $this->sendAccountEmail(
            $email,
            'Vérifiez votre adresse e-mail',
            "Bienvenue sur Car-ing.\n\nPour vérifier votre adresse e-mail, ouvrez ce lien :\n\n"
                . $verifyLink . "\n\nCe lien expire dans 24 heures."
        );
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
                if ($userModel->markEmailAsVerified((int)$userData['id'])) {
                    Flight::redirect('/login?verified=1');
                    return;
                }
                $errors['token'] = 'Ce lien a déjà été utilisé ou a expiré.';
            }
        }

        Flight::render('auth/verify-email', [
            'errors' => $errors,
        ]);
    }

    public function resendVerificationEmail()
    {
        $this->ensureSessionStarted();
        $request = Flight::request();
        if ($request->getMethod() !== 'POST' || !$this->hasValidCsrfToken($request->data->csrf_token ?? null)) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }

        $email = strtolower(trim((string) ($request->data->email ?? '')));
        $userModel = new UserModel(Flight::db());
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $user = $userModel->findByEmail($email);
            if (is_array($user) && empty($user['email_verified_at'])) {
                $token = $userModel->resendEmailVerification((int) $user['id']);
                if ($token !== null) {
                    $verifyLink = $this->applicationUrl() . "/auth/verify-email?token=" . urlencode($token);
                    $this->sendVerificationEmail($email, $verifyLink);
                }
            }
        }

        Flight::redirect('/login?verificationResent=1');
    }

    public function postLogin()
    {
        $this->ensureSessionStarted();
        $csrfToken = $this->csrfToken();
        $req = Flight::request();
        if (!$this->hasValidCsrfToken($req->data->csrf_token ?? null)) {
            Flight::render('auth/login', [
                'values' => ['email' => '', 'password' => ''],
                'errors' => ['email' => '', 'password' => '', '_global' => 'La session du formulaire a expiré. Veuillez réessayer.'],
                'csrfToken' => $csrfToken,
                'attemptsRemaining' => null,
                'retryAfter' => 0,
                'authExpired' => false,
                'success' => false,
            ]);
            return;
        }
        $input = [
            'email' => $req->data->email ?? '',
            'password' => $req->data->password ?? '',
        ];
        $res = Validator::validateLogin($input);

        if (!$res['ok']) {
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => $res['errors'] + ['_global' => ''],
                'csrfToken' => $csrfToken,
                'attemptsRemaining' => null,
                'retryAfter' => 0,
                'authExpired' => false,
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
                'csrfToken' => $csrfToken,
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

        $userModel = new UserModel(Flight::db());
        $dbUser = $userModel->findByEmail($res['values']['email']);
        if (is_array($dbUser) && empty($dbUser['email_verified_at'])) {
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => [
                    'email' => '',
                    'password' => '',
                    '_global' => 'Veuillez vérifier votre adresse email avant de vous connecter.',
                ],
                'csrfToken' => $csrfToken,
                'attemptsRemaining' => null,
                'retryAfter' => 0,
                'authExpired' => false,
                'verificationRequired' => true,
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

        unset($_SESSION['csrf_token']);
        $this->csrfToken();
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
        unset($_SESSION['user'], $_SESSION['auth_token'], $_SESSION['auth_expires_at'], $_SESSION['csrf_token']);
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
        $freshUser = (new UserModel(Flight::db()))->findById((int) $user['id']);
        if (is_array($freshUser)) {
            unset($freshUser['password_hash']);
            $_SESSION['user'] = $user = $freshUser;
        }
        Flight::render('profile', [
            'user' => $user,
            'csrfToken' => $this->csrfToken(),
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
            if (!$this->hasValidCsrfToken($req->data->csrf_token ?? null)) {
                $errors['_global'] = 'La session du formulaire a expiré. Veuillez réessayer.';
            }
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

    private function csrfToken(): string
    {
        $this->ensureSessionStarted();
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

    private function applicationUrl(): string
    {
        $origin = rtrim((string) Flight::get('app.base_url'), '/');
        if ($origin === '') {
            $origin = 'http://localhost:8000';
        }
        $basePath = trim(defined('BASE_URL') ? (string) BASE_URL : '', '/');

        return $origin . ($basePath === '' ? '' : '/' . $basePath);
    }

    private function sendAccountEmail(string $email, string $subject, string $message): bool
    {
        $from = (string) Flight::get('mail.from');
        if (!function_exists('mail') || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || filter_var($from, FILTER_VALIDATE_EMAIL) === false) {
            error_log('Account email could not be sent: mail configuration is invalid or unavailable.');
            return false;
        }

        $headers = "From: Car-ing <{$from}>\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "X-Mailer: PHP/" . PHP_VERSION;
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        if (!mail($email, $encodedSubject, $message, $headers)) {
            error_log('Account email could not be queued by the configured mail transport.');
            return false;
        }

        return true;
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
