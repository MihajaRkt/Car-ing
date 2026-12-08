<?php
$type = $type ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Supprimer un type d\'entretien'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <section class="form-panel confirmation-panel">
            <header class="form-heading">
                <p class="form-eyebrow">Administration</p>
                <h1>Supprimer un type d'entretien</h1>
            </header>

            <div class="confirmation-note">
                <p><strong>Attention :</strong> Cette action est irréversible.</p>
                <p>Le type d'entretien <strong><?= $escape($type['libelle']) ?></strong> sera supprimé définitivement.</p>
                <p>Tous les entretiens associés conserveront leur référence mais le type ne sera plus sélectionnable pour de nouveaux entretiens.</p>
            </div>

            <dl class="data-list">
                <div class="data-list__row">
                    <dt class="data-list__label">Libellé</dt>
                    <dd class="data-list__value"><?= $escape($type['libelle']) ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label">Description</dt>
                    <dd class="data-list__value"><?= $escape($type['description']) ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label">Temps d'estimation</dt>
                    <dd class="data-list__value"><?= $escape($type['temps_estimation']) ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label">Prix</dt>
                    <dd class="data-list__value"><?= number_format((int) ($type['prix'] ?? 0), 0, ',', ' ') ?> MGA</dd>
                </div>
            </dl>

            <form method="post" action="/admin/types-entretien/<?= (int) $type['id'] ?>/supprimer">
                <input type="hidden" name="confirm_delete" value="1">
                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                    <a href="/admin/types-entretien" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>