<?php
$type = $type ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('supprimer_type'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <section class="form-panel confirmation-panel">
            <header class="form-heading">
                <p class="form-eyebrow"><?= t('administration') ?></p>
                <h1><?= t('supprimer_type') ?></h1>
            </header>

            <div class="confirmation-note">
                <p><strong><?= t('attention_irreversible') ?></strong></p>
                <p><?= t('le_type_entretien') ?> <strong><?= $escape($type['libelle']) ?></strong> <?= t('sera_supprime_definitivement') ?></p>
                <p><?= t('entretiens_associes_conserveront') ?></p>
            </div>

            <dl class="data-list">
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('libelle') ?></dt>
                    <dd class="data-list__value"><?= $escape($type['libelle']) ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('description') ?></dt>
                    <dd class="data-list__value"><?= $escape($type['description']) ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('temps_estimation') ?></dt>
                    <dd class="data-list__value"><?= $escape($type['temps_estimation']) ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('prix') ?></dt>
                    <dd class="data-list__value"><?= number_format((int) ($type['prix'] ?? 0), 0, ',', ' ') ?> MGA</dd>
                </div>
            </dl>

            <form method="post" action="/admin/types-entretien/<?= (int) $type['id'] ?>/supprimer">
                <input type="hidden" name="confirm_delete" value="1">
                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-danger"><?= t('confirmer_suppression_type') ?></button>
                    <a href="/admin/types-entretien" class="btn btn-outline-secondary"><?= t('annuler') ?></a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>