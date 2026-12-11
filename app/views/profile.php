<?php
$user = $user ?? [];
$updated = isset($_GET['updated']) && $_GET['updated'] === '1';
$passwordChanged = isset($_GET['passwordChanged']) && $_GET['passwordChanged'] === '1';
$verificationResent = isset($_GET['verificationResent']) && $_GET['verificationResent'] === '1';
$alreadyVerified = isset($_GET['alreadyVerified']) && $_GET['alreadyVerified'] === '1';
$emailChangeSent = isset($_GET['emailChangeSent']) && $_GET['emailChangeSent'] === '1';
$emailChangeCancelled = isset($_GET['emailChangeCancelled']) && $_GET['emailChangeCancelled'] === '1';
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$pageTitle = 'Mon profil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="container py-4">
        <?php if ($updated): ?>
            <div class="alert alert-success mb-4">Votre profil a été mis à jour avec succès.</div>
        <?php endif; ?>
        <?php if ($passwordChanged): ?>
            <div class="alert alert-success mb-4">Votre mot de passe a été modifié avec succès.</div>
        <?php endif; ?>
        <?php if ($verificationResent): ?>
            <div class="alert alert-success mb-4">Un nouveau lien de vérification a été envoyé à votre email.</div>
        <?php endif; ?>
        <?php if ($alreadyVerified): ?>
            <div class="alert alert-info mb-4">Votre email est déjà vérifié.</div>
        <?php endif; ?>
        <?php if ($emailChangeSent): ?>
            <div class="alert alert-success mb-4">Un lien de confirmation a été envoyé à votre nouvelle adresse email.</div>
        <?php endif; ?>
        <?php if ($emailChangeCancelled): ?>
            <div class="alert alert-info mb-4">La demande de changement d'adresse a été annulée.</div>
        <?php endif; ?>

        <header class="mb-4">
            <h1 class="mb-1">Mon profil</h1>
            <p class="text-muted mb-0">Consultez et gérez vos informations personnelles.</p>
        </header>

        <section class="border rounded p-4 mb-4" aria-labelledby="profile-title">
            <h2 id="profile-title" class="h4 mb-3">Informations de votre compte</h2>
            <dl class="row">
                <dt class="col-sm-3">Nom</dt>
                <dd class="col-sm-9"><?= $escape($user['nom'] ?? '-') ?></dd>

                <dt class="col-sm-3">Prénom</dt>
                <dd class="col-sm-9"><?= $escape($user['prenom'] ?? '-') ?></dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">
                    <?= $escape($user['email'] ?? '-') ?>
                    <?php if (!empty($user['email_verified_at'])): ?>
                        <span class="badge text-bg-success ms-2">Vérifié</span>
                    <?php else: ?>
                        <span class="badge text-bg-warning ms-2">Non vérifié</span>
                    <?php endif; ?>
                    <?php if (!empty($user['new_email'])): ?>
                        <div class="text-muted small mt-1">En attente de confirmation : <?= $escape($user['new_email']) ?></div>
                    <?php endif; ?>
                </dd>

                <dt class="col-sm-3">Téléphone</dt>
                <dd class="col-sm-9"><?= $escape($user['telephone'] ?? '-') ?></dd>

                <dt class="col-sm-3">Rôle</dt>
                <dd class="col-sm-9"><?= ucfirst($escape($user['role'] ?? '-')) ?></dd>
            </dl>
        </section>

        <section class="d-flex gap-2 flex-wrap mb-5">
            <a class="btn btn-primary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/modifier">Modifier le profil</a>
            <a class="btn btn-outline-secondary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/password">Changer de mot de passe</a>
            <a class="btn btn-outline-secondary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile/email">Changer d'email</a>
        </section>
    </main>
</body>
</html>
