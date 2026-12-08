<?php

/** @var array $user */
/** @var array $values */
/** @var array $errors */

$values = $values ?? ['nom' => '', 'prenom' => '', 'telephone' => ''];
$errors = $errors ?? ['nom' => '', 'prenom' => '', 'telephone' => '', '_global' => ''];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
$pageTitle = 'Modifier mon profil';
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
            <h1 class="mb-1">Modifier mon profil</h1>
            <p class="text-muted mb-0">Modifiez vos informations personnelles.</p>
        </header>

        <?php if (!empty($errors['_global'])): ?>
            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/modifier">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input id="nom" name="nom" class="form-control <?= $invalidClass($errors, 'nom') ?>" value="<?= $escape($values['nom'] ?? '') ?>" autocomplete="family-name" required>
                    <div class="invalid-feedback" id="nomError"><?= $escape($errors['nom'] ?? '') ?></div>
                </div>

                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input id="prenom" name="prenom" class="form-control <?= $invalidClass($errors, 'prenom') ?>" value="<?= $escape($values['prenom'] ?? '') ?>" autocomplete="given-name" required>
                    <div class="invalid-feedback" id="prenomError"><?= $escape($errors['prenom'] ?? '') ?></div>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>" autocomplete="email" required>
                    <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
                </div>

                <div class="col-md-6">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input id="telephone" name="telephone" type="tel" class="form-control <?= $invalidClass($errors, 'telephone') ?>" value="<?= $escape($values['telephone'] ?? '') ?>" autocomplete="tel" required>
                    <div class="invalid-feedback" id="telephoneError"><?= $escape($errors['telephone'] ?? '') ?></div>
                </div>
            </div>

            <div class="form-actions mt-4">
                <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
                <a class="btn btn-outline-secondary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile">Annuler</a>
            </div>
        </form>
    </main>
</body>

</html>