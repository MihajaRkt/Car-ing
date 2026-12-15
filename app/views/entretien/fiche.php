<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$historique = $historique ?? [];
$statusStyle = static function ($status): string {
    $status = mb_strtolower((string) $status);
    if (strpos($status, 'termin') !== false) {
        return 'status-pill--done';
    }
    if (strpos($status, 'cours') !== false) {
        return 'status-pill--active';
    }
    if (strpos($status, 'annul') !== false) {
        return 'status-pill--cancelled';
    }

    return 'status-pill--pending';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php $pageTitle = t('detail_entretien'); include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <a class="btn btn-outline-secondary detail-back" href="<?= $escape($appBaseUrl) ?>entretiens"><?= t('retour_entretiens') ?></a>

        <?php if ($entretien === null): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h1 class="panel-empty__title"><?= t('fiche_inexistante') ?></h1>
                    <p class="panel-empty__text"><?= t('fiche_inexistante_aide') ?></p>
                    <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens"><?= t('voir_la_liste') ?></a>
                </div>
            </section>

            <section class="panel" aria-labelledby="status-history-title">
                <div class="panel-heading"><h2 id="status-history-title" class="panel-title"><?= t('historique_statuts') ?></h2></div>
                <?php if ($historique === []): ?>
                    <p class="mb-0 text-muted"><?= t('aucun_changement_statut') ?></p>
                <?php else: ?>
                    <div class="table-responsive"><table class="table">
                        <thead><tr><th><?= t('date') ?></th><th><?= t('ancien_statut') ?></th><th><?= t('nouveau_statut') ?></th><th><?= t('utilisateur') ?></th></tr></thead>
                        <tbody><?php foreach ($historique as $ligne): ?>
                            <tr><td><?= $escape($ligne['date_changement'] ?? '—') ?></td><td><?= $escape($ligne['ancien_statut'] ?? '—') ?></td><td><?= $escape($ligne['nouveau_statut'] ?? '—') ?></td><td><?= $escape(trim(($ligne['prenom'] ?? '') . ' ' . ($ligne['nom'] ?? '')) ?: '—') ?></td></tr>
                        <?php endforeach; ?></tbody>
                    </table></div>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <header class="detail-header">
                <p class="detail-eyebrow"><?= t('entretien_numero') ?><?= (int) $entretien['id'] ?></p>
                <h1 class="detail-title"><?= htmlspecialchars($entretien['nom']) ?></h1>
                <p class="detail-lede"><?= t('entretien_prevu_le') ?> <strong><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></strong></p>
            </header>

            <section class="panel" aria-labelledby="vehicle-title">
                <div class="panel-heading">
                    <h2 id="vehicle-title" class="panel-title"><?= t('vehicule') ?></h2>
                </div>
                <dl class="data-list">
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('nom') ?></dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['nom'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('marque') ?></dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['marque'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('categorie') ?></dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['categorie'] ?? '—') ?></dd>
                    </div>
                </dl>
            </section>

            <section class="panel" aria-labelledby="maintenance-title">
                <div class="panel-heading">
                    <h2 id="maintenance-title" class="panel-title"><?= t('entretien') ?></h2>
                </div>
                <dl class="data-list">
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('type_entretien') ?></dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['type'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('prix') ?></dt>
                        <dd class="data-list__value"><?= (int) ($entretien['prix'] ?? 0) > 0 ? number_format((int) $entretien['prix'], 0, ',', ' ') . ' MGA' : t('tarif_non_defini') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('date_prevue') ?></dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('statut') ?></dt>
                        <dd class="data-list__value"><span class="status-pill <?= $statusStyle($entretien['statut'] ?? '') ?>"><?= $escape($entretien['statut'] ?? t('non_defini')) ?></span></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label"><?= t('paiement') ?></dt>
                        <dd class="data-list__value">
                            <?php if (($entretien['statut_paiement'] ?? '') === 'paye'): ?>
                                <span class="status-pill status-pill--done"><?= t('paye') ?> — <?= number_format((int) $entretien['montant_paye'], 0, ',', ' ') ?> <?= $escape($entretien['devise_paiement'] ?? 'MGA') ?></span>
                            <?php else: ?>
                                <span class="text-muted"><?= t('attente_cloture_entretien') ?></span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
