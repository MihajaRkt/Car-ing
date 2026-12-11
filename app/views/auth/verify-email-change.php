<?php

/** @var array $errors */

$errors = $errors ?? ['token' => '', '_global' => ''];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$pageTitle = 'Confirmation de changement d\'email';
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
                        <h4>Confirmation de changement d'email</h4>
                    </div>
                    <div class="card-body p-4 text-center">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($errors['token'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['token']) ?></div>
                            <p class="text-muted">Le lien de confirmation est invalide ou a expiré.</p>
                            <a class="btn btn-primary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile">Retour au profil</a>
                        <?php else: ?>
                            <div class="mb-3">
                                <svg class="bi text-success" width="64" height="64"><use xlink:href="#check-circle-fill"/></svg>
                            </div>
                            <h5 class="mb-3">Email modifié avec succès !</h5>
                            <p class="text-muted mb-4">Votre nouvelle adresse email a été confirmée.</p>
                            <a class="btn btn-primary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>profile">Voir mon profil</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
