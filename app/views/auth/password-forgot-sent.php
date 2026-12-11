<?php

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$pageTitle = 'Lien de réinitialisation envoyé';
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
                        <h4>Vérifiez votre boîte mail</h4>
                        <p class="mb-0">Si l'email existe, un lien de réinitialisation a été envoyé.</p>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <svg class="bi text-success" width="64" height="64"><use xlink:href="#check-circle-fill"/></svg>
                        </div>
                        <p class="mb-3">Si l'adresse correspond à un compte, nous tenterons d'envoyer un lien de réinitialisation.</p>
                        <p class="text-muted small mb-4">Le lien expire dans 1 heure. Si vous ne recevez rien, vérifiez vos spams et la configuration du serveur mail.</p>
                        <a class="btn btn-primary" href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>login">Se connecter</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
