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
        <a class="btn btn-outline-secondary mb-4" href="<?= $escape($appBaseUrl) ?>entretiens">Retour aux entretiens</a>

        <?php if ($entretien === null): ?>
            <section class="border rounded p-3 mb-4">
                <h1 class="h3">Cette fiche n'existe pas.</h1>
                <p>Elle a peut-être été supprimée ou l'adresse est incorrecte.</p>
                <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens">Voir la liste</a>
            </section>
        <?php else: ?>
            <header class="mb-4">
                <p class="text-muted mb-1">Entretien #<?= (int) $entretien['id'] ?></p>
                <h1 class="mb-2"><?= htmlspecialchars($entretien['nom']) ?></h1>
                <p class="mb-0">Entretien prévu le <strong><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></strong></p>
            </header>

            <section class="border rounded p-3 mb-4" aria-labelledby="vehicle-title">
                <h2 id="vehicle-title" class="h4 mb-3">Véhicule</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Nom</dt>
                    <dd class="col-sm-8 fw-semibold"><?= htmlspecialchars($entretien['nom'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Marque</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['marque'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Catégorie</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['categorie'] ?? '—') ?></dd>
                </dl>
            </section>

            <section class="border rounded p-3 mb-4" aria-labelledby="maintenance-title">
                <h2 id="maintenance-title" class="h4 mb-3">Entretien</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Type d'entretien</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['type'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Date prévue</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Statut</dt>
                    <dd class="col-sm-8"><span class="status-pill <?= $statusStyle($entretien['statut'] ?? '') ?>"><?= $escape($entretien['statut'] ?? 'Non défini') ?></span></dd>
                </dl>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
