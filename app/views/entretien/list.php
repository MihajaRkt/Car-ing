<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Entretiens'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <?php
    $liste = $liste ?? [];
    $search = $search ?? '';
    $currentPage = $currentPage ?? 1;
    $totalPages = $totalPages ?? 1;
    $totalResults = $totalResults ?? count($liste);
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
    $pageUrl = static fn(int $page): string => $appBaseUrl . 'entretiens?' . http_build_query([
        'q' => $search,
        'page' => $page,
    ]);
    ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow">Suivi du véhicule</p>
                <h1>Entretiens</h1>
                <p class="page-header__lede">Suivez les opérations prévues pour chaque véhicule.</p>
            </div>
            <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens/form">Planifier un entretien</a>
        </header>

        <form class="list-toolbar" method="get" action="<?= $escape($appBaseUrl) ?>entretiens" role="search">
            <div class="list-toolbar__field">
                <label class="visually-hidden" for="entretien-search">Rechercher un entretien</label>
                <input class="form-control" id="entretien-search" type="search" name="q" value="<?= $escape($search) ?>" placeholder="Véhicule, type, statut ou date">
            </div>
            <div class="list-toolbar__actions">
                <button class="btn btn-outline-primary" type="submit">Rechercher</button>
                <?php if ($search !== ''): ?>
                    <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>entretiens">Réinitialiser</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if (count($liste) === 0): ?>
            <section class="panel">
                <?php if ($search !== ''): ?>
                    <div class="panel-empty">
                        <h2 class="panel-empty__title">Aucun résultat</h2>
                        <p class="panel-empty__text">Aucun entretien ne correspond à « <?= $escape($search) ?> ».</p>
                    </div>
                <?php else: ?>
                    <div class="panel-empty">
                        <h2 class="panel-empty__title">Aucun entretien planifié</h2>
                        <p class="panel-empty__text">Créez le premier entretien pour commencer le suivi.</p>
                        <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens/form">Ajouter un entretien</a>
                    </div>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="maintenance-list-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="maintenance-list-title" class="panel-title">Entretiens planifiés</h2>
                    <span class="panel-count"><?= (int) $totalResults ?> <?= $totalResults > 1 ? 'résultats' : 'résultat' ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Référence</th>
                                <th scope="col">Véhicule</th>
                                <th scope="col">Type</th>
                                <th scope="col">Prix</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Date</th>
                                <th scope="col">Paiement</th>
                                <th scope="col"><span class="visually-hidden">Action</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $e): ?>
                                <tr>
                                    <td>#<?= (int) $e['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($e['nom']) ?></td>
                                    <td><?= $escape($e['type'] ?? 'Non défini') ?></td>
                                    <td class="price-cell"><?= (int) ($e['prix'] ?? 0) > 0 ? number_format((int) $e['prix'], 0, ',', ' ') . ' MGA' : 'Tarif non défini' ?></td>
                                    <td><span class="status-pill <?= $statusStyle($e['statut'] ?? '') ?>"><?= $escape($e['statut'] ?? 'Non défini') ?></span></td>
                                    <td><?= $escape($e['dateEntretien'] ?? 'Non définie') ?></td>
                                    <td>
                                        <?php if (($e['statut_paiement'] ?? '') === 'paye'): ?>
                                            <span class="status-pill status-pill--done">Payé</span>
                                        <?php else: ?>
                                            <span class="text-muted">Après clôture</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="cell-actions"><a class="btn btn-sm btn-outline-primary" href="<?= $escape($appBaseUrl) ?>entretiens/<?= (int) $e['id'] ?>">Détail</a></td>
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
                <nav aria-label="Pagination des entretiens">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <?php if ($currentPage > 1): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage - 1)) ?>" aria-label="Page précédente">Précédent</a>
                            <?php else: ?>
                                <span class="page-link">Précédent</span>
                            <?php endif; ?>
                        </li>
                        <?php if ($firstVisiblePage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= $escape($pageUrl(1)) ?>">1</a>
                            </li>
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
                            <li class="page-item">
                                <a class="page-link" href="<?= $escape($pageUrl($totalPages)) ?>"><?= $totalPages ?></a>
                            </li>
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