<?php
$type = $type ?? [];
$csrfToken = $csrfToken ?? '';
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Mettre un type à la corbeille'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <section class="form-panel confirmation-panel">
            <header class="form-heading">
                <p class="form-eyebrow">Administration</p>
                <h1>Mettre un type à la corbeille</h1>
            </header>

            <div class="confirmation-note">
                <p>Le type d'entretien <strong><?= $escape($type['libelle']) ?></strong> sera masqué des nouveaux formulaires et pourra être restauré depuis la corbeille.</p>
                <p>Les entretiens déjà associés et leur historique ne seront ni supprimés ni modifiés.</p>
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
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <input type="hidden" name="confirm_delete" value="1">
                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-warning">Confirmer la mise à la corbeille</button>
                    <a href="/admin/types-entretien" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>