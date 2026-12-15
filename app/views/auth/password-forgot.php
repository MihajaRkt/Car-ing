<?php

/** @var array $values */
/** @var array $errors */

$values = $values ?? ['email' => ''];
$errors = $errors ?? ['email' => '', '_global' => ''];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
$pageTitle = t('titre_mot_de_passe_oublie');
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
                        <h4><?= t('titre_mot_de_passe_oublie') ?></h4>
                        <p class="mb-0"><?= t('entrez_email_reinitialisation') ?></p>
                    </div>
                    <div class="card-body p-4">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>password-reset/request">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken ?? '') ?>">
                            <div class="mb-3">
                                <label for="email" class="form-label"><?= t('email') ?></label>
                                <input id="email" name="email" type="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>" autocomplete="email" required>
                                <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
                            </div>

                            <div class="form-actions mt-4">
                                <button class="btn btn-primary w-100" type="submit"><?= t('envoyer_lien_reinitialisation') ?></button>
                                <a class="btn btn-outline-secondary w-100 mt-2" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>login"><?= t('retour_connexion') ?></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
