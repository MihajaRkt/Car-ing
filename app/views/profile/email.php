<?php

/** @var array $user */
/** @var array $values */
/** @var array $errors */
/** @var string $csrfToken */

$values = $values ?? ['email' => ''];
$errors = $errors ?? ['email' => '', 'password' => '', '_global' => ''];
$csrfToken = $csrfToken ?? '';
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
$pageTitle = 'Changer d\'email';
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
            <h1 class="mb-1">Changer d'adresse email</h1>
            <p class="text-muted mb-0">Entrez votre nouvelle adresse email et votre mot de passe actuel pour confirmer.</p>
        </header>

        <?php if (!empty($errors['_global'])): ?>
            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/email">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Nouvelle adresse email</label>
                <input id="email" name="email" type="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>" autocomplete="email" required>
                <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe actuel</label>
                <input id="password" name="password" type="password" class="form-control <?= $invalidClass($errors, 'password') ?>" autocomplete="current-password" required>
                <div class="invalid-feedback" id="passwordError"><?= $escape($errors['password'] ?? '') ?></div>
            </div>

            <div class="form-actions mt-4">
                <button class="btn btn-primary" type="submit">Envoyer le lien de confirmation</button>
                <a class="btn btn-outline-secondary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile">Annuler</a>
            </div>
        </form>

        <?php if (!empty($user['new_email'])): ?>
            <div class="alert alert-info mt-4">
                <strong>Changement en attente :</strong> Un lien de confirmation a été envoyé à <strong><?= $escape($user['new_email']) ?></strong>.
                <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/email/resend" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <button class="btn btn-sm btn-outline-primary ms-2" type="submit">Renvoyer le lien</button>
                </form>
                <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/email/cancel" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <button class="btn btn-sm btn-outline-secondary ms-2" type="submit">Annuler le changement</button>
                </form>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
