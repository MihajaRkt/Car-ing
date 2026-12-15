<?php

/** @var array<string,string> $values */
/** @var array<string,string> $errors */
/** @var bool $success */
/** @var int|null $attemptsRemaining */
/** @var int $retryAfter */
/** @var bool $authExpired */
/** @var string $csrfToken */
/** @var string $baseUrl */
$values = $values ?? ['email' => ''];
$errors = $errors ?? ['email' => '', 'password' => '', '_global' => ''];
$success = $success ?? false;
$attemptsRemaining = $attemptsRemaining ?? null;
$retryAfter = max(0, (int) ($retryAfter ?? 0));
$authExpired = $authExpired ?? false;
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
    <?php $pageTitle = t('connexion');
    include __DIR__ . '/../includes/head.php'; ?>
</head>


<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container auth-shell">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card auth-card">
                    <div class="card-header text-center py-3">
                        <h4 class="text-white"><?= t('connectez_vous') ?></h4>
                        <p class="mb-0"><?= t('acces_vehicules_entretien') ?></p>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <?php if ($retryAfter > 0): ?>
                            <div class="alert alert-warning" role="status" data-retry-countdown="<?= $retryAfter ?>">
                                <?= t('reessayez_dans') ?> <span data-retry-countdown-value><?= $retryAfter ?></span> <?= t('secondes') ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($authExpired): ?>
                            <div class="alert alert-warning"><?= t('session_expiree') ?></div>
                        <?php endif; ?>

                        <?php if (is_int($attemptsRemaining)): ?>
                            <div class="alert alert-warning">
                                <?= $escape($attemptsRemaining) ?> <?= t('tentatives_restantes') ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= t('connexion_reussie') ?></div>
                        <?php endif; ?>

                        <form id="loginForm" method="post" action="<?= $escape($appBaseUrl) ?>login">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                            <div id="formStatus" class="alert d-none" role="status" aria-live="polite"></div>

                            <div class="mb-3">
                                <label for="email" class="form-label"><?= t('email') ?></label>
                                <input id="email" name="email" type="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>" autocomplete="email" required>
                                <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label"><?= t('mot_de_passe') ?></label>
                                <input id="password" name="password" type="password" class="form-control <?= $invalidClass($errors, 'password') ?>" autocomplete="current-password" required>
                                <div class="invalid-feedback" id="passwordError"><?= $escape($errors['password'] ?? '') ?></div>
                            </div>

                            <button class="btn btn-primary w-100" type="submit"><?= t('se_connecter') ?></button>
                        </form>

                        <a href="/mdp-forgot"><?= t('mot_de_passe_oublie') ?></a>

                        <script nonce="<?= $escape($appCspNonce) ?>" src="<?= $escape($appAssetBaseUrl) ?>js/validation-ajax.js" defer></script>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>