<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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
    <?php $pageTitle = "Détail de l'entretien"; include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <a class="btn btn-outline-secondary detail-back" href="<?= $escape($appBaseUrl) ?>entretiens">Retour aux entretiens</a>

        <?php if ($entretien === null): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h1 class="panel-empty__title">Cette fiche n'existe pas.</h1>
                    <p class="panel-empty__text">Elle a peut-être été supprimée ou l'adresse est incorrecte.</p>
                    <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens">Voir la liste</a>
                </div>
            </section>
        <?php else: ?>
            <header class="detail-header">
                <p class="detail-eyebrow">Entretien #<?= (int) $entretien['id'] ?></p>
                <h1 class="detail-title"><?= htmlspecialchars($entretien['nom']) ?></h1>
                <p class="detail-lede">Entretien prévu le <strong><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></strong></p>
            </header>

            <section class="panel" aria-labelledby="vehicle-title">
                <div class="panel-heading">
                    <h2 id="vehicle-title" class="panel-title">Véhicule</h2>
                </div>
                <dl class="data-list">
                    <div class="data-list__row">
                        <dt class="data-list__label">Nom</dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['nom'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Marque</dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['marque'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Catégorie</dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['categorie'] ?? '—') ?></dd>
                    </div>
                </dl>
            </section>

            <section class="panel" aria-labelledby="maintenance-title">
                <div class="panel-heading">
                    <h2 id="maintenance-title" class="panel-title">Entretien</h2>
                </div>
                <dl class="data-list">
                    <div class="data-list__row">
                        <dt class="data-list__label">Type d'entretien</dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['type'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Prix</dt>
                        <dd class="data-list__value"><?= (int) ($entretien['prix'] ?? 0) > 0 ? number_format((int) $entretien['prix'], 0, ',', ' ') . ' MGA' : 'Tarif non défini' ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Date prévue</dt>
                        <dd class="data-list__value"><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Statut</dt>
                        <dd class="data-list__value"><span class="status-pill <?= $statusStyle($entretien['statut'] ?? '') ?>"><?= $escape($entretien['statut'] ?? 'Non défini') ?></span></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Paiement</dt>
                        <dd class="data-list__value">
                            <?php if (($entretien['statut_paiement'] ?? '') === 'paye'): ?>
                                <span class="status-pill status-pill--done">Payé — <?= number_format((int) $entretien['montant_paye'], 0, ',', ' ') ?> <?= $escape($entretien['devise_paiement'] ?? 'MGA') ?></span>
                            <?php else: ?>
                                <span class="text-muted">En attente de la clôture de l'entretien</span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
