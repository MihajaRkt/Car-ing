<?php
$liste = $liste ?? [];
$filters = $filters ?? ['q' => '', 'date_debut' => '', 'date_fin' => '', 'statut' => ''];
$errors = $errors ?? [];
$statuts = $statuts ?? [];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$totalResults = $totalResults ?? count($liste);
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$pageUrl = static fn(int $page): string => '/gestionnaire/entretiens?' . http_build_query([
    'q' => $filters['q'],
    'date_debut' => $filters['date_debut'],
    'date_fin' => $filters['date_fin'],
    'statut' => $filters['statut'],
    'page' => $page,
]);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - Gestionnaire</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-gestionnaire.html'; ?>

    <main class="container py-4">
        <header class="mb-4">
            <h1 class="mb-1">Liste des réservations</h1>
            <p class="text-muted mb-0">Consultez et filtrez les entretiens de tous les utilisateurs.</p>
        </header>

        <form class="border rounded p-3 mb-4" method="get" action="/gestionnaire/entretiens" role="search">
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
            <section class="border rounded p-3 mb-4">
                <h2 class="h4">Aucune réservation trouvée</h2>
                <p class="mb-0">Aucune réservation ne correspond aux filtres sélectionnés.</p>
            </section>
        <?php else: ?>
            <section class="border rounded p-3 mb-4" aria-labelledby="manager-list-title">
                <h2 id="manager-list-title" class="h4 mb-3">
                    Réservations
                    <span class="fs-6 text-muted">(<?= (int) $totalResults ?>)</span>
                </h2>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Référence</th>
                                <th scope="col">Véhicule</th>
                                <th scope="col">Client</th>
                                <th scope="col">Type</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Date</th>
                                <th scope="col">Gestionnaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $entretien): ?>
                                <tr>
                                    <td>#<?= (int) $entretien['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($entretien['nom']) ?></td>
                                    <td><?= $escape(trim(($entretien['client_prenom'] ?? '') . ' ' . ($entretien['client_nom'] ?? '')) ?: 'Non défini') ?></td>
                                    <td><?= $escape($entretien['type'] ?? 'Non défini') ?></td>
                                    <td><span class="badge text-bg-secondary"><?= $escape($entretien['statut'] ?? 'Non défini') ?></span></td>
                                    <td><?= $escape($entretien['dateEntretien'] ?? 'Non définie') ?></td>
                                    <td><?= $escape(trim(($entretien['gestionnaire_prenom'] ?? '') . ' ' . ($entretien['gestionnaire_nom'] ?? '')) ?: 'Non assigné') ?></td>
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
