<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('entretiens'); include __DIR__ . '/../includes/head.php'; ?>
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
                <p class="page-eyebrow"><?= t('suivi_du_vehicule') ?></p>
                <h1><?= t('entretiens') ?></h1>
                <p class="page-header__lede"><?= t('suivez_operations_vehicule') ?></p>
            </div>
            <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens/form"><?= t('planifier_entretien') ?></a>
        </header>

        <form class="list-toolbar" method="get" action="<?= $escape($appBaseUrl) ?>entretiens" role="search">
            <div class="list-toolbar__field">
                <label class="visually-hidden" for="entretien-search"><?= t('rechercher_entretien') ?></label>
                <input class="form-control" id="entretien-search" type="search" name="q" value="<?= $escape($search) ?>" placeholder="<?= t('placeholder_recherche_entretien') ?>">
            </div>
            <div class="list-toolbar__actions">
                <button class="btn btn-outline-primary" type="submit"><?= t('rechercher') ?></button>
                <?php if ($search !== ''): ?>
                    <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>entretiens"><?= t('reinitialiser') ?></a>
                <?php endif; ?>
            </div>
        </form>

        <?php if (count($liste) === 0): ?>
            <section class="panel">
                <?php if ($search !== ''): ?>
                    <div class="panel-empty">
                        <h2 class="panel-empty__title"><?= t('aucun_resultat') ?></h2>
                        <p class="panel-empty__text"><?= sprintf(t('aucun_entretien_correspondance'), $escape($search)) ?></p>
                    </div>
                <?php else: ?>
                    <div class="panel-empty">
                        <h2 class="panel-empty__title"><?= t('aucun_entretien_planifie') ?></h2>
                        <p class="panel-empty__text"><?= t('creez_premier_entretien') ?></p>
                        <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens/form"><?= t('ajouter_entretien') ?></a>
                    </div>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="maintenance-list-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="maintenance-list-title" class="panel-title"><?= t('entretiens_planifies') ?></h2>
                    <span class="panel-count"><?= (int) $totalResults ?> <?= $totalResults > 1 ? t('resultats') : t('resultat') ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col"><?= t('reference') ?></th>
                                <th scope="col"><?= t('vehicule') ?></th>
                                <th scope="col"><?= t('type') ?></th>
                                <th scope="col"><?= t('prix') ?></th>
                                <th scope="col"><?= t('statut') ?></th>
                                <th scope="col"><?= t('date') ?></th>
                                <th scope="col"><?= t('paiement') ?></th>
                                <th scope="col"><span class="visually-hidden"><?= t('action') ?></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $e): ?>
                                <tr>
                                    <td>#<?= (int) $e['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($e['nom']) ?></td>
                                    <td><?= $escape($e['type'] ?? t('non_defini')) ?></td>
                                    <td class="price-cell"><?= (int) ($e['prix'] ?? 0) > 0 ? number_format((int) $e['prix'], 0, ',', ' ') . ' MGA' : t('tarif_non_defini') ?></td>
                                    <td><span class="status-pill <?= $statusStyle($e['statut'] ?? '') ?>"><?= $escape($e['statut'] ?? t('non_defini')) ?></span></td>
                                    <td><?= $escape($e['dateEntretien'] ?? t('non_definie')) ?></td>
                                    <td>
                                        <?php if (($e['statut_paiement'] ?? '') === 'paye'): ?>
                                            <span class="status-pill status-pill--done"><?= t('paye') ?></span>
                                        <?php else: ?>
                                            <span class="text-muted"><?= t('apres_cloture') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="cell-actions"><a class="btn btn-sm btn-outline-primary" href="<?= $escape($appBaseUrl) ?>entretiens/<?= (int) $e['id'] ?>"><?= t('detail') ?></a></td>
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
                <nav aria-label="<?= t('pagination_entretiens') ?>">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <?php if ($currentPage > 1): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage - 1)) ?>" aria-label="<?= t('page_precedente') ?>"><?= t('precedent') ?></a>
                            <?php else: ?>
                                <span class="page-link"><?= t('precedent') ?></span>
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