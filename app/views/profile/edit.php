<?php
require_once __DIR__ . '/../../lang/translations.php';

/** @var array $user */
/** @var array $values */
/** @var array $errors */
/** @var string $current_lang */

$values = $values ?? ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', 'language' => 'fr', 'notifications' => 1];
$errors = $errors ?? ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', '_global' => ''];
$current_lang = $current_lang ?? 'fr';
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
?>
<!DOCTYPE html>
<html lang="<?= $current_lang === 'fr' ? 'fr' : 'en' ?>">

<head>
    <?php 
    $pageTitle = t('modifier_profil');
    include __DIR__ . '/../includes/head.php'; 
    ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="container py-4">
        <header class="mb-4">
            <h1 class="mb-1"><?= t('modifier_profil') ?></h1>
            <p class="text-muted mb-0"><?= t('modifiez_informations_personnelles') ?></p>
        </header>

        <?php if (!empty($errors['_global'])): ?>
            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/modifier">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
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
                    <label for="telephone" class="form-label"><?= t('telephone') ?></label>
                    <input id="telephone" name="telephone" type="tel" class="form-control <?= $invalidClass($errors, 'telephone') ?>" value="<?= $escape($values['telephone'] ?? '') ?>" autocomplete="tel" required>
                    <div class="invalid-feedback" id="telephoneError"><?= $escape($errors['telephone'] ?? '') ?></div>
                </div>

                <div class="col-md-6">
                    <label for="language" class="form-label"><?= t('langue') ?></label>
                    <select id="language" name="language" class="form-select <?= $invalidClass($errors, 'language') ?>">
                        <option value="fr" <?= ($values['language'] ?? 'fr') === 'fr' ? 'selected' : '' ?>><?= t('francais') ?></option>
                        <option value="en" <?= ($values['language'] ?? 'fr') === 'en' ? 'selected' : '' ?>><?= t('anglais') ?></option>
                    </select>
                </div>

                <div class="col-md-6">
                    <div class="form-check mt-4">
                        <input id="notifications" name="notifications" type="checkbox" class="form-check-input" value="1" <?= !empty($values['notifications']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="notifications"><?= t('notifications_actives') ?></label>
                    </div>
                </div>
            </div>

            <div class="form-actions mt-4">
                <button class="btn btn-primary" type="submit"><?= t('enregistrer') ?></button>
                <a class="btn btn-outline-secondary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile"><?= t('annuler') ?></a>
            </div>
        </form>
    </main>
</body>

</html>