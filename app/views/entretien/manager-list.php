<?php
$liste = $liste ?? [];
$filters = $filters ?? ['q' => '', 'date_debut' => '', 'date_fin' => '', 'statut' => ''];
$errors = $errors ?? [];
$statuts = $statuts ?? [];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$totalResults = $totalResults ?? count($liste);
$managerMessage = $managerMessage ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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
$pageUrl = static fn(int $page): string => '/gestionnaire/entretiens?' . http_build_query([
    'q' => $filters['q'],
    'date_debut' => $filters['date_debut'],
    'date_fin' => $filters['date_fin'],
    'statut' => $filters['statut'],
    'page' => $page,
]);
// Inline car icon SVG (from car-ing.svg)
$carIcon = '<svg class="car-icon" viewBox="0 0 96 64" width="20" height="14" aria-hidden="true"><path fill="#f3a712" d="m18 36 7-16c1-3 4-5 7-5h32c3 0 6 2 7 5l7 16 7 4v14h-8a9 9 0 0 1-18 0H39a9 9 0 0 1-18 0h-8V40z"/><path fill="#10283f" d="m31 19-6 14h46l-6-14c-.4-1-1.4-2-3-2H34c-1.4 0-2.5.8-3 2"/><path fill="#dce8f0" d="m33 21-4 10h17V18H34c-.5 0-.8.6-1 1m17-3v13h17l-4-10c-.3-.8-.8-3-3-3z"/><path fill="#fff" d="M17 38h9v5h-9zm53 0h9v5h-9z"/><circle cx="30" cy="55" r="6" fill="#10283f"/><circle cx="66" cy="55" r="6" fill="#10283f"/><circle cx="30" cy="55" r="2" fill="#dce8f0"/><circle cx="66" cy="55" r="2" fill="#dce8f0"/></svg>';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('reservations'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-gestionnaire.php'; ?>

    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow"><?= t('espace_gestionnaire') ?></p>
                <h1><?= t('liste_reservations') ?></h1>
                <p class="page-header__lede"><?= t('lede_reservations') ?></p>
            </div>
        </header>

        <?php if (is_array($managerMessage) && !empty($managerMessage['text'])): ?>
            <div class="alert alert-<?= $escape($managerMessage['type'] ?? 'info') ?>" role="status"><?= $escape($managerMessage['text']) ?></div>
        <?php endif; ?>

        <form class="panel mb-4" method="get" action="/gestionnaire/entretiens" role="search">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="vehicle-search"><?= t('nom_vehicule_search') ?></label>
                    <input class="form-control" id="vehicle-search" type="search" name="q" value="<?= $escape($filters['q']) ?>" placeholder="<?= t('rechercher_un_vehicule') ?>">
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label" for="date-start"><?= t('date_debut') ?></label>
                    <input class="form-control <?= isset($errors['date_debut']) ? 'is-invalid' : '' ?>" id="date-start" type="date" name="date_debut" value="<?= $escape($filters['date_debut']) ?>">
                    <?php if (isset($errors['date_debut'])): ?><div class="invalid-feedback"><?= $escape($errors['date_debut']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label" for="date-end"><?= t('date_fin') ?></label>
                    <input class="form-control <?= isset($errors['date_fin']) ? 'is-invalid' : '' ?>" id="date-end" type="date" name="date_fin" value="<?= $escape($filters['date_fin']) ?>">
                    <?php if (isset($errors['date_fin'])): ?><div class="invalid-feedback"><?= $escape($errors['date_fin']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label" for="status-filter"><?= t('statut') ?></label>
                    <select class="form-select <?= isset($errors['statut']) ? 'is-invalid' : '' ?>" id="status-filter" name="statut">
                        <option value=""><?= t('tous_statuts') ?></option>
                        <?php foreach ($statuts as $statut): ?>
                            <option value="<?= (int) $statut['id'] ?>" <?= $filters['statut'] === (string) $statut['id'] ? 'selected' : '' ?>><?= $escape($statut['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['statut'])): ?><div class="invalid-feedback"><?= $escape($errors['statut']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><?= t('filtrer') ?></button>
                    <a class="btn btn-outline-secondary" href="/gestionnaire/entretiens"><?= t('reinitialiser') ?></a>
                </div>
            </div>
        </form>

        <?php if ($liste === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title"><?= t('aucune_reservation') ?></h2>
                    <p class="panel-empty__text"><?= t('aucune_reservation_filtres') ?></p>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="manager-list-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="manager-list-title" class="panel-title"><?= t('reservations') ?></h2>
                    <span class="panel-count"><?= (int) $totalResults ?> <?= $totalResults > 1 ? t('resultats') : t('resultat') ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle manager-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col"><?= t('reference') ?></th>
                                <th scope="col"><?= t('vehicule') ?></th>
                                <th scope="col"><?= t('client') ?></th>
                                <th scope="col"><?= t('type') ?></th>
                                <th scope="col"><?= t('prix') ?></th>
                                <th scope="col"><?= t('statut') ?></th>
                                <th scope="col"><?= t('date') ?></th>
                                <th scope="col"><?= t('gestionnaire') ?></th>
                                <th scope="col"><?= t('paiement') ?></th>
                                <th scope="col"><span class="visually-hidden"><?= t('fiche') ?></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $entretien): ?>
                            <tr>
                                <td>#<?= (int) $entretien['id'] ?></td>
                                <td class="fw-semibold"><?= $escape($entretien['nom']) ?></td>
                                <td><?= $escape(trim(($entretien['client_prenom'] ?? '') . ' ' . ($entretien['client_nom'] ?? '')) ?: t('non_defini')) ?></td>
                                <td><?= $escape($entretien['type'] ?? t('non_defini')) ?></td>
                                <td class="price-cell"><?= (int) ($entretien['prix'] ?? 0) > 0 ? number_format((int) $entretien['prix'], 0, ',', ' ') . ' MGA' : t('tarif_non_defini') ?></td>
                                <td><span class="status-pill <?= $statusStyle($entretien['statut'] ?? '') ?>"><?= $escape($entretien['statut'] ?? t('non_defini')) ?></span></td>
                                <td><?= $escape($entretien['dateEntretien'] ?? t('non_definie')) ?></td>
                                <td><?= $escape(trim(($entretien['gestionnaire_prenom'] ?? '') . ' ' . ($entretien['gestionnaire_nom'] ?? '')) ?: t('non_assigne')) ?></td>
                                <td>
                                    <?php if (($entretien['statut_paiement'] ?? '') === 'paye'): ?>
                                        <span class="status-pill status-pill--done"><?= t('paye') ?></span>
                                    <?php elseif (mb_strtolower(trim((string) ($entretien['statut'] ?? ''))) === 'terminé'): ?>
                                        <span class="text-danger"><?= t('paiement_manquant') ?></span>
                                    <?php else: ?>
                                        <span class="text-muted"><?= t('apres_cloture') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="cell-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="/gestionnaire/entretiens/<?= (int) $entretien['id'] ?>"><?= t('ouvrir_fiche') ?></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($totalPages > 1): ?>
                <?php
                $firstVisiblePage = max(1, $currentPage - 2);
                $lastVisiblePage = min($totalPages, $currentPage + 2);
                ?>
                <nav aria-label="<?= t('pagination_reservations') ?>">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <?php if ($currentPage > 1): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage - 1)) ?>" aria-label="<?= t('page_precedente') ?>"><?= t('precedent') ?></a>
                            <?php else: ?>
                                <span class="page-link"><?= t('precedent') ?></span>
                            <?php endif; ?>
                        </li>
                        <?php if ($firstVisiblePage > 1): ?>
                            <li class="page-item"><a class="page-link" href="<?= $escape($pageUrl(1)) ?>">1</a></li>
                            <?php if ($firstVisiblePage > 2): ?>
                                <li class="page-item disabled"><span class="page-link">…</span></li>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php for ($page = $firstVisiblePage; $page <= $lastVisiblePage; $page++): ?>
                            <li class="page-item <?= $page === $currentPage ? 'active' : '' ?>">
                                <?php if ($page === $currentPage): ?>
                                    <span class="page-link" aria-current="page"><?= $page ?></span>
                                <?php else: ?>
                                    <a class="page-link" href="<?= $escape($pageUrl($page)) ?>"><?= $page ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endfor; ?>
                        <?php if ($lastVisiblePage < $totalPages): ?>
                            <?php if ($lastVisiblePage < $totalPages - 1): ?>
                                <li class="page-item disabled"><span class="page-link">…</span></li>
                            <?php endif; ?>
                            <li class="page-item"><a class="page-link" href="<?= $escape($pageUrl($totalPages)) ?>"><?= $totalPages ?></a></li>
                        <?php endif; ?>
                        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                            <?php if ($currentPage < $totalPages): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage + 1)) ?>" aria-label="<?= t('page_suivante') ?>"><?= t('suivant') ?></a>
                            <?php else: ?>
                                <span class="page-link"><?= t('suivant') ?></span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>

</html>