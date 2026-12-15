<?php
$vehicule = $vehicule ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$historiqueEntretiens = $historiqueEntretiens ?? [];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('fiche_vehicule'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <a class="btn btn-outline-secondary detail-back" href="<?= $escape($appBaseUrl) ?>vehicules"><?= t('retour_vehicules') ?></a>

        <header class="detail-header">
            <p class="detail-eyebrow"><?= t('fiche_vehicule') ?> #<?= (int) ($vehicule['id'] ?? 0) ?></p>
            <div class="detail-title-row">
                <h1 class="detail-title"><?= $escape($vehicule['nom'] ?? '') ?></h1>
                <span class="status-pill status-pill--active"><?= t('actif') ?></span>
            </div>
        </header>

        <section class="panel" aria-labelledby="vehicle-title">
            <div class="panel-heading">
                <h2 id="vehicle-title" class="panel-title"><?= t('informations_vehicule') ?></h2>
            </div>
            <dl class="data-list">
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('nom_vehicule') ?></dt>
                    <dd class="data-list__value"><?= $escape($vehicule['nom'] ?? '—') ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('immatriculation') ?></dt>
                    <dd class="data-list__value"><code><?= $escape($vehicule['matricule'] ?? '—') ?></code></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('marque') ?></dt>
                    <dd class="data-list__value"><?= $escape($vehicule['marque'] ?? '—') ?></dd>
                </div>
                <div class="data-list__row">
                    <dt class="data-list__label"><?= t('categorie') ?></dt>
                    <dd class="data-list__value"><?= $escape($vehicule['categorie'] ?? '—') ?></dd>
                </div>
            </dl>
        </section>

        <section class="panel" aria-labelledby="maintenance-history-title">
            <div class="panel-heading">
                <h2 id="maintenance-history-title" class="panel-title"><?= t('historique_entretiens') ?></h2>
            </div>
            <?php if ($historiqueEntretiens === []): ?>
                <div class="panel-empty">
                    <p class="panel-empty__text"><?= t('aucun_entretien_vehicule') ?></p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col"><?= t('date') ?></th>
                                <th scope="col"><?= t('entretien') ?></th>
                                <th scope="col"><?= t('statut') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historiqueEntretiens as $entretien): ?>
                                <?php
                                $statut = (string) ($entretien['statut'] ?? t('non_defini'));
                                $statusClass = stripos($statut, 'termin') !== false
                                    ? 'status-pill--done'
                                    : (stripos($statut, 'cours') !== false
                                        ? 'status-pill--active'
                                        : (stripos($statut, 'annul') !== false
                                            ? 'status-pill--cancelled'
                                            : 'status-pill--pending'));
                                ?>
                                <tr>
                                    <td class="history-date"><?= $escape($entretien['dateEntretien'] ?? t('date_non_definie')) ?></td>
                                    <td class="history-type"><?= $escape($entretien['type'] ?? t('type_non_defini')) ?></td>
                                    <td><span class="status-pill <?= $statusClass ?>"><?= $escape($statut) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <div class="detail-actions">
            <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens/form?vehicule=<?= (int) $vehicule['id'] ?>"><?= t('faire_entretien') ?></a>
            <a class="btn btn-outline-primary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>/modifier"><?= t('modifier') ?></a>
            <a class="btn btn-outline-danger" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>/supprimer"><?= t('supprimer') ?></a>
        </div>
    </main>
</body>

</html>