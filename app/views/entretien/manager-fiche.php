<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$entretien = $entretien ?? null;
$statuts = $statuts ?? [];
$managerMessage = $managerMessage ?? null;
$historique = $historique ?? [];
$statusStyle = static function ($status): string {
    $status = mb_strtolower(trim((string) $status));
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
$nextStatuses = [];
if (is_array($entretien)) {
    $allowedLabels = [
        'en attente' => ['en cours'],
        'en cours' => ['terminé', 'annulé'],
    ];
    $allowed = $allowedLabels[mb_strtolower(trim((string) ($entretien['statut'] ?? '')))] ?? [];
    $nextStatuses = array_values(array_filter($statuts, static function (array $status) use ($allowed, $entretien): bool {
        $label = mb_strtolower(trim((string) $status['libelle']));

        return in_array($label, $allowed, true)
            && ($label !== 'terminé' || (int) ($entretien['prix'] ?? 0) > 0);
    }));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php $pageTitle = 'Fiche entretien'; include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar-gestionnaire.php'; ?>
    <main class="container">
        <a class="btn btn-outline-secondary detail-back" href="<?= $escape($appBaseUrl) ?>gestionnaire/entretiens">Retour aux réservations</a>

        <?php if (is_array($managerMessage) && !empty($managerMessage['text'])): ?>
            <div class="alert alert-<?= $escape($managerMessage['type'] ?? 'info') ?>" role="status"><?= $escape($managerMessage['text']) ?></div>
        <?php endif; ?>

        <?php if ($entretien === null): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h1 class="panel-empty__title">Cette fiche n'existe pas.</h1>
                    <p class="panel-empty__text">Elle a peut-être été supprimée ou l'adresse est incorrecte.</p>
                    <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>gestionnaire/entretiens">Voir les réservations</a>
                </div>
            </section>

            <section class="panel" aria-labelledby="manager-status-history-title">
                <div class="panel-heading"><h2 id="manager-status-history-title" class="panel-title">Historique des statuts</h2></div>
                <?php if ($historique === []): ?>
                    <p class="mb-0 text-muted">Aucun changement de statut enregistré.</p>
                <?php else: ?>
                    <div class="table-responsive"><table class="table">
                        <thead><tr><th>Date</th><th>Ancien statut</th><th>Nouveau statut</th><th>Utilisateur</th></tr></thead>
                        <tbody><?php foreach ($historique as $ligne): ?><tr><td><?= $escape($ligne['date_changement'] ?? '—') ?></td><td><?= $escape($ligne['ancien_statut'] ?? '—') ?></td><td><?= $escape($ligne['nouveau_statut'] ?? '—') ?></td><td><?= $escape(trim(($ligne['prenom'] ?? '') . ' ' . ($ligne['nom'] ?? '')) ?: '—') ?></td></tr><?php endforeach; ?></tbody>
                    </table></div>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <header class="detail-header">
                <p class="detail-eyebrow">Entretien #<?= (int) $entretien['id'] ?></p>
                <h1 class="detail-title"><?= $escape($entretien['nom'] ?? 'Véhicule') ?></h1>
                <p class="detail-lede">Entretien prévu le <strong><?= $escape($entretien['dateEntretien'] ?? '—') ?></strong></p>
            </header>

            <section class="panel" aria-labelledby="manager-vehicle-title">
                <div class="panel-heading">
                    <h2 id="manager-vehicle-title" class="panel-title">Véhicule et client</h2>
                </div>
                <dl class="data-list">
                    <div class="data-list__row">
                        <dt class="data-list__label">Véhicule</dt>
                        <dd class="data-list__value"><?= $escape($entretien['nom'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Marque et catégorie</dt>
                        <dd class="data-list__value"><?= $escape($entretien['marque'] ?? '—') ?> · <?= $escape($entretien['categorie'] ?? '—') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Client</dt>
                        <dd class="data-list__value"><?= $escape(trim(($entretien['client_prenom'] ?? '') . ' ' . ($entretien['client_nom'] ?? '')) ?: 'Non défini') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Gestionnaire</dt>
                        <dd class="data-list__value"><?= $escape(trim(($entretien['gestionnaire_prenom'] ?? '') . ' ' . ($entretien['gestionnaire_nom'] ?? '')) ?: 'Non assigné') ?></dd>
                    </div>
                </dl>
            </section>

            <section class="panel" aria-labelledby="manager-maintenance-title">
                <div class="panel-heading">
                    <h2 id="manager-maintenance-title" class="panel-title">Détails de l'entretien</h2>
                </div>
                <dl class="data-list">
                    <div class="data-list__row">
                        <dt class="data-list__label">Type</dt>
                        <dd class="data-list__value"><?= $escape($entretien['type'] ?? 'Non défini') ?></dd>
                    </div>
                    <div class="data-list__row">
                        <dt class="data-list__label">Prix</dt>
                        <dd class="data-list__value"><?= (int) ($entretien['prix'] ?? 0) > 0 ? number_format((int) $entretien['prix'], 0, ',', ' ') . ' MGA' : 'Tarif non défini' ?></dd>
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
                            <?php elseif (mb_strtolower(trim((string) ($entretien['statut'] ?? ''))) === 'terminé'): ?>
                                <span class="text-danger">Paiement manquant</span>
                            <?php else: ?>
                                <span class="text-muted">Après clôture de l'entretien</span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="panel" aria-labelledby="manager-status-title">
                <div class="panel-heading">
                    <h2 id="manager-status-title" class="panel-title">Faire évoluer le statut</h2>
                </div>
                <?php if ($nextStatuses !== []): ?>
                    <form action="<?= $escape($appBaseUrl) ?>gestionnaire/entretiens/<?= (int) $entretien['id'] ?>/statut" method="post">
                        <div class="mb-3">
                            <label class="form-label" for="target-status">Prochaine étape</label>
                            <select class="form-select" id="target-status" name="target_status_id" required>
                                <?php foreach ($nextStatuses as $nextStatus): ?>
                                    <option value="<?= (int) $nextStatus['id'] ?>"><?= $escape($nextStatus['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">Mettre à jour le statut</button>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="mb-0 text-muted">Cet entretien a atteint un statut final : aucune nouvelle étape n'est disponible.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
