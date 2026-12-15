<?php

/** @var string $email */

$email = $email ?? '';
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$pageTitle = t('lien_reinitialisation_envoye');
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
                        <h4><?= t('verifiez_boite_mail') ?></h4>
                        <p class="mb-0"><?= t('email_envoye') ?></p>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <svg class="bi text-success" width="64" height="64"><use xlink:href="#check-circle-fill"/></svg>
                        </div>
                        <p class="mb-3"><?= t('email_envoye_a') ?> <strong><?= $escape($email) ?></strong> <?= t('instructions_reinitialisation') ?></p>
                        <p class="text-muted small mb-4"><?= t('lien_expire_1_heure') ?></p>
                        <a class="btn btn-primary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>login"><?= t('se_connecter') ?></a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
