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
$nextStatusesFor = static function ($currentStatus) use ($statuts): array {
    $allowedLabels = [
        'en attente' => ['en cours'],
        'en cours' => ['terminé', 'annulé'],
    ];
    $allowed = $allowedLabels[mb_strtolower(trim((string) $currentStatus))] ?? [];

    return array_values(array_filter($statuts, static function (array $status) use ($allowed): bool {
        return in_array(mb_strtolower(trim((string) $status['libelle'])), $allowed, true);
    }));
};
$pageUrl = static fn(int $page): string => '/gestionnaire/entretiens?' . http_build_query([
    'q' => $filters['q'],
    'date_debut' => $filters['date_debut'],
    'date_fin' => $filters['date_fin'],
    'statut' => $filters['statut'],
    'page' => $page,
]);
$statusAction = static fn(int $id): string => '/gestionnaire/entretiens/' . $id . '/statut?' . http_build_query([
    'q' => $filters['q'],
    'date_debut' => $filters['date_debut'],
    'date_fin' => $filters['date_fin'],
    'statut' => $filters['statut'],
    'page' => $currentPage,
]);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - Gestionnaire</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/car-ing.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-gestionnaire.html'; ?>

    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow">Espace gestionnaire</p>
                <h1>Liste des réservations</h1>
                <p class="page-header__lede">Consultez les demandes et faites progresser les entretiens étape par étape.</p>
            </div>
        </header>

        <?php if (is_array($managerMessage) && !empty($managerMessage['text'])): ?>
            <div class="alert alert-<?= $escape($managerMessage['type'] ?? 'info') ?>" role="status"><?= $escape($managerMessage['text']) ?></div>
        <?php endif; ?>

        <form class="panel mb-4" method="get" action="/gestionnaire/entretiens" role="search">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="vehicle-search">Nom du véhicule</label>
                    <input class="form-control" id="vehicle-search" type="search" name="q" value="<?= $escape($filters['q']) ?>" placeholder="Rechercher un véhicule">
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label" for="date-start">Date début</label>
                    <input class="form-control <?= isset($errors['date_debut']) ? 'is-invalid' : '' ?>" id="date-start" type="date" name="date_debut" value="<?= $escape($filters['date_debut']) ?>">
                    <?php if (isset($errors['date_debut'])): ?><div class="invalid-feedback"><?= $escape($errors['date_debut']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label" for="date-end">Date fin</label>
                    <input class="form-control <?= isset($errors['date_fin']) ? 'is-invalid' : '' ?>" id="date-end" type="date" name="date_fin" value="<?= $escape($filters['date_fin']) ?>">
                    <?php if (isset($errors['date_fin'])): ?><div class="invalid-feedback"><?= $escape($errors['date_fin']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label" for="status-filter">Statut</label>
                    <select class="form-select <?= isset($errors['statut']) ? 'is-invalid' : '' ?>" id="status-filter" name="statut">
                        <option value="">Tous les statuts</option>
                        <?php foreach ($statuts as $statut): ?>
                            <option value="<?= (int) $statut['id'] ?>" <?= $filters['statut'] === (string) $statut['id'] ? 'selected' : '' ?>><?= $escape($statut['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['statut'])): ?><div class="invalid-feedback"><?= $escape($errors['statut']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Filtrer</button>
                    <a class="btn btn-outline-secondary" href="/gestionnaire/entretiens">Réinitialiser</a>
                </div>
            </div>
        </form>

        <?php if ($liste === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title">Aucune réservation trouvée</h2>
                    <p class="panel-empty__text">Aucune réservation ne correspond aux filtres sélectionnés.</p>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="manager-list-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="manager-list-title" class="panel-title">Réservations</h2>
                    <span class="panel-count"><?= (int) $totalResults ?> <?= $totalResults > 1 ? 'résultats' : 'résultat' ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle manager-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Référence</th>
                                <th scope="col">Véhicule</th>
                                <th scope="col">Client</th>
                                <th scope="col">Type</th>
                                <th scope="col">Prix</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Date</th>
                                <th scope="col">Gestionnaire</th>
                                <th scope="col">Paiement</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $entretien): ?>
                                <?php $nextStatuses = $nextStatusesFor($entretien['statut'] ?? ''); ?>
                                <tr>
                                    <td>#<?= (int) $entretien['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($entretien['nom']) ?></td>
                                    <td><?= $escape(trim(($entretien['client_prenom'] ?? '') . ' ' . ($entretien['client_nom'] ?? '')) ?: 'Non défini') ?></td>
                                    <td><?= $escape($entretien['type'] ?? 'Non défini') ?></td>
                                    <td class="price-cell"><?= (int) ($entretien['prix'] ?? 0) > 0 ? number_format((int) $entretien['prix'], 0, ',', ' ') . ' MGA' : 'Tarif non défini' ?></td>
                                    <td><span class="status-pill <?= $statusStyle($entretien['statut'] ?? '') ?>"><?= $escape($entretien['statut'] ?? 'Non défini') ?></span></td>
                                    <td><?= $escape($entretien['dateEntretien'] ?? 'Non définie') ?></td>
                                    <td><?= $escape(trim(($entretien['gestionnaire_prenom'] ?? '') . ' ' . ($entretien['gestionnaire_nom'] ?? '')) ?: 'Non assigné') ?></td>
                                    <td>
                                        <?php if (($entretien['statut_paiement'] ?? '') === 'paye'): ?>
                                            <span class="status-pill status-pill--done">Payé</span>
                                        <?php elseif (mb_strtolower(trim((string) ($entretien['statut'] ?? ''))) === 'terminé'): ?>
                                            <span class="text-danger">Paiement manquant</span>
                                        <?php else: ?>
                                            <span class="text-muted">Après clôture</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($nextStatuses !== []): ?>
                                            <form class="manager-status-form" action="<?= $escape($statusAction((int) $entretien['id'])) ?>" method="post">
                                                <label class="visually-hidden" for="status-<?= (int) $entretien['id'] ?>">Nouveau statut</label>
                                                <select class="form-select form-select-sm" id="status-<?= (int) $entretien['id'] ?>" name="target_status_id" required>
                                                    <?php foreach ($nextStatuses as $nextStatus): ?>
                                                        <option value="<?= (int) $nextStatus['id'] ?>"><?= $escape($nextStatus['libelle']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button class="btn btn-sm btn-primary" type="submit">Appliquer</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">Aucune action</span>
                                        <?php endif; ?>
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
                <nav aria-label="Pagination des réservations">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <?php if ($currentPage > 1): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage - 1)) ?>" aria-label="Page précédente">Précédent</a>
                            <?php else: ?>
                                <span class="page-link">Précédent</span>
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
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage + 1)) ?>" aria-label="Page suivante">Suivant</a>
                            <?php else: ?>
                                <span class="page-link">Suivant</span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>

</html>
