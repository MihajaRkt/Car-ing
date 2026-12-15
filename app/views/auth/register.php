<?php

/** @var array<string,string> $values */
/** @var array<string,string> $errors */
/** @var bool $success */
/** @var string $csrfToken */
/** @var string $baseUrl */
/** @var bool $verificationSent */
$values = $values ?? ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
$errors = $errors ?? ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => '', '_global' => ''];
$success = $success ?? false;
$verificationSent = $verificationSent ?? false;
$csrfToken = $csrfToken ?? '';
$baseUrl = $baseUrl ?? (defined('BASE_URL') ? BASE_URL . '/' : '/');
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('inscription'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container auth-shell auth-shell--wide">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card auth-card">
                    <div class="card-header text-center py-3">
                        <h4><?= t('creer_compte') ?></h4>
                        <p class="mb-0"><?= t('renseignez_informations') ?></p>
                    </div>
                    <div class="card-body p-4">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert <?= $verificationSent ? 'alert-success' : 'alert-warning' ?>">
                                Compte créé. <?= $verificationSent ? 'Consultez votre boîte e-mail pour vérifier votre adresse avant de vous connecter.' : 'Le courriel de vérification n’a pas pu être envoyé. Vous pourrez demander un nouveau lien depuis la page de connexion.' ?>
                            </div>
                        <?php endif; ?>

                        <form id="registerForm" method="post" action="<?= $escape($appBaseUrl) ?>register">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                            <div id="formStatus" class="alert d-none" role="status" aria-live="polite"></div>

                            <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label"><?= t('nom') ?></label>
                                <input id="nom" name="nom" class="form-control <?= $invalidClass($errors, 'nom') ?>" value="<?= $escape($values['nom'] ?? '') ?>" autocomplete="family-name" required>
                                <div class="invalid-feedback" id="nomError"><?= $escape($errors['nom'] ?? '') ?></div>
                            </div>

                            <div class="col-md-6">
                                <label for="prenom" class="form-label"><?= t('prenom') ?></label>
                                <input id="prenom" name="prenom" class="form-control <?= $invalidClass($errors, 'prenom') ?>" value="<?= $escape($values['prenom'] ?? '') ?>" autocomplete="given-name" required>
                                <div class="invalid-feedback" id="prenomError"><?= $escape($errors['prenom'] ?? '') ?></div>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label"><?= t('email') ?></label>
                                <input id="email" name="email" type="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>" autocomplete="email" required>
                                <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label"><?= t('mot_de_passe') ?></label>
                                <input id="password" name="password" type="password" class="form-control <?= $invalidClass($errors, 'password') ?>" autocomplete="new-password" required>
                                <div class="invalid-feedback" id="passwordError"><?= $escape($errors['password'] ?? '') ?></div>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label"><?= t('confirmation') ?></label>
                                <input id="confirm_password" name="confirm_password" type="password" class="form-control <?= $invalidClass($errors, 'confirm_password') ?>" autocomplete="new-password" required>
                                <div class="invalid-feedback" id="confirmPasswordError"><?= $escape($errors['confirm_password'] ?? '') ?></div>
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label"><?= t('telephone') ?></label>
                                <input id="telephone" name="telephone" type="tel" class="form-control <?= $invalidClass($errors, 'telephone') ?>" value="<?= $escape($values['telephone'] ?? '') ?>" autocomplete="tel" required>
                                <div class="invalid-feedback" id="telephoneError"><?= $escape($errors['telephone'] ?? '') ?></div>
                            </div>
                            </div>

                            <div class="form-actions mt-4">
                                <button class="btn btn-primary" type="submit"><?= t('creer_mon_compte') ?></button>
                                <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>login"><?= t('j_ai_deja_un_compte') ?></a>
                            </div>
                        </form>

                        <script nonce="<?= $escape($appCspNonce) ?>" src="<?= $escape($appAssetBaseUrl) ?>js/validation-ajax.js" defer></script>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>