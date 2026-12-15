<?php
$vehicule = $vehicule ?? [];
$error = $error ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('confirmer_suppression'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <section class="confirmation-panel" aria-labelledby="delete-title">
            <p class="form-eyebrow"><?= t('mon_garage') ?></p>
            <h1 id="delete-title"><?= t('confirmer_suppression') ?></h1>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger"><?= $escape($error) ?></div>
            <?php endif; ?>

            <p><?= t('confirmer_suppression_debut') ?> <strong><?= $escape($vehicule['nom'] ?? t('ce_vehicule')) ?></strong> <?= t('confirmer_suppression_fin') ?></p>
            <p class="confirmation-note"><?= t('note_suppression_vehicule') ?></p>

            <form action="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) ($vehicule['id'] ?? 0) ?>/supprimer" method="post" class="form-actions">
                <input type="hidden" name="confirm_delete" value="1">
                <button class="btn btn-danger" type="submit"><?= t('confirmer_suppression') ?></button>
                <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) ($vehicule['id'] ?? 0) ?>"><?= t('annuler') ?></a>
            </form>
        </section>
    </main>
</body>

</html>
