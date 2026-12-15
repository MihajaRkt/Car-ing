<?php

/** @var string $token */
/** @var array $errors */

$token = $token ?? '';
$errors = $errors ?? ['token' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
$pageTitle = t('reinitialiser_mot_de_passe');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <div class="card auth-card">
                    <div class="card-header text-center py-3">
                        <h4><?= t('nouveau_mot_de_passe') ?></h4>
                        <p class="mb-0"><?= t('definissez_nouveau_mot_de_passe') ?></p>
                    </div>
                    <div class="card-body p-4">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($errors['token'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['token']) ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>auth/reset-password">
                            <input type="hidden" name="token" value="<?= $escape($token) ?>">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken ?? '') ?>">

                            <div class="mb-3">
                                <label for="password" class="form-label"><?= t('nouveau_mot_de_passe') ?></label>
                                <input id="password" name="password" type="password" class="form-control <?= $invalidClass($errors, 'password') ?>" autocomplete="new-password" required>
                                <div class="invalid-feedback" id="passwordError"><?= $escape($errors['password'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label"><?= t('confirmer_nouveau_mot_de_passe') ?></label>
                                <input id="confirm_password" name="confirm_password" type="password" class="form-control <?= $invalidClass($errors, 'confirm_password') ?>" autocomplete="new-password" required>
                                <div class="invalid-feedback" id="confirmPasswordError"><?= $escape($errors['confirm_password'] ?? '') ?></div>
                            </div>

                            <div class="form-actions mt-4">
                                <button class="btn btn-primary w-100" type="submit"><?= t('reinitialiser_mot_de_passe') ?></button>
                                <a class="btn btn-outline-secondary w-100 mt-2" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>login"><?= t('annuler') ?></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
