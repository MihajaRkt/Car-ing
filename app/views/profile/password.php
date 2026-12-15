<?php

/** @var array $user */
/** @var array $values */
/** @var array $errors */

$values = $values ?? [];
$errors = $errors ?? ['old_password' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
$pageTitle = t('changer_mon_mot_de_passe');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="container py-4">
        <header class="mb-4">
            <h1 class="mb-1"><?= t('changer_mot_de_passe_titre') ?></h1>
            <p class="text-muted mb-0"><?= t('renseignez_ancien_mot_de_passe') ?></p>
        </header>

        <?php if (!empty($errors['_global'])): ?>
            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/password">
            <div class="mb-3">
                <label for="old_password" class="form-label"><?= t('ancien_mot_de_passe') ?></label>
                <input id="old_password" name="old_password" type="password" class="form-control <?= $invalidClass($errors, 'old_password') ?>" autocomplete="current-password" required value="<?= $escape($values['old_password'] ?? '') ?>">
                <div class="invalid-feedback" id="oldPasswordError"><?= $escape($errors['old_password'] ?? '') ?></div>
            </div>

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
                <button class="btn btn-primary" type="submit"><?= t('changer_mot_de_passe') ?></button>
                <a class="btn btn-outline-secondary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile"><?= t('annuler') ?></a>
            </div>
        </form>
    </main>
</body>
</html>
