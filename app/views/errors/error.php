<?php

/** @var int $statusCode */
/** @var string $title */
/** @var string $message */
/** @var string $baseUrl */
/** @var string $nonce */
$statusCode = $statusCode ?? 500;
$title = $title ?? 'Une erreur est survenue';
$message = $message ?? 'La requête ne peut pas aboutir.';
$baseUrl = rtrim($baseUrl ?? (defined('BASE_URL') ? BASE_URL . '/' : '/'), '/') . '/';
$nonce = $nonce ?? '';
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php $pageTitle = $statusCode . ' - ' . $title; include __DIR__ . '/../includes/head.php'; ?>
</head>
<body class="bg-light">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container error-page d-flex align-items-center justify-content-center py-5">
        <section class="card shadow-sm text-center w-100">
            <div class="card-body p-5">
                <p class="display-1 fw-bold text-primary mb-2"><?= $escape($statusCode) ?></p>
                <h1 class="h3 mb-3"><?= $escape($title) ?></h1>
                <p class="text-secondary mb-4"><?= $escape($message) ?></p>
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                    <button class="btn btn-primary" type="button" id="goBack">Retour</button>
                </div>
            </div>
        </section>
    </main>
    <script nonce="<?= $escape($nonce) ?>">
        document.getElementById('goBack').addEventListener('click', function () {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = <?= json_encode($baseUrl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            }
        });
    </script>
</body>
</html>
