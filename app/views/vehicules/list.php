<?php
$liste = $liste ?? [];
$search = $search ?? '';
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$totalResults = $totalResults ?? count($liste);
$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$pageUrl = static fn(int $page): string => $appBaseUrl . 'vehicules?' . http_build_query([
    'q' => $search,
    'page' => $page,
]);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('mes_vehicules'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow"><?= t('mon_garage') ?></p>
                <h1><?= t('mes_vehicules') ?></h1>
                <p class="page-header__lede"><?= t('consultez_gerer_vehicules') ?></p>
            </div>
            <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>vehicules/form"><?= t('ajouter_vehicule') ?></a>
        </header>

        <form class="list-toolbar" method="get" action="<?= $escape($appBaseUrl) ?>vehicules" role="search">
            <div class="list-toolbar__field">
                <label class="visually-hidden" for="vehicule-search"><?= t('rechercher_un_vehicule') ?></label>
                <input class="form-control" id="vehicule-search" type="search" name="q" value="<?= $escape($search) ?>" placeholder="<?= t('placeholder_nom_marque_categorie') ?>">
            </div>
            <div class="list-toolbar__actions">
                <button class="btn btn-outline-primary" type="submit"><?= t('rechercher') ?></button>
                <?php if ($search !== ''): ?>
                    <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>vehicules"><?= t('effacer') ?></a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($liste === []): ?>
            <section class="panel">
                <?php if ($search !== ''): ?>
                    <div class="panel-empty">
                        <h2 class="panel-empty__title"><?= t('aucun_resultat') ?></h2>
                        <p class="panel-empty__text"><?= t('aucun_vehicule_correspond_debut') ?> <?= $escape($search) ?> <?= t('aucun_vehicule_correspond_fin') ?></p>
                    </div>
                <?php else: ?>
                    <div class="panel-empty">
                        <h2 class="panel-empty__title"><?= t('aucun_vehicule') ?></h2>
                        <p class="panel-empty__text"><?= t('ajoutez_premier_vehicule') ?></p>
                        <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>vehicules/form"><?= t('ajouter_vehicule') ?></a>
                    </div>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="vehicles-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="vehicles-title" class="panel-title"><?= t('vehicules') ?></h2>
                    <span class="panel-count"><?= (int) $totalResults ?> <?= $totalResults > 1 ? t('resultats') : t('resultat') ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col"><?= t('nom_vehicule') ?></th>
                                <th scope="col"><?= t('immatriculation') ?></th>
                                <th scope="col"><?= t('marque') ?></th>
                                <th scope="col"><?= t('categorie') ?></th>
                                <th scope="col"><span class="visually-hidden"><?= t('actions') ?></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $vehicule): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $escape($vehicule['nom']) ?></td>
                                    <td>
                                        <code><?= $escape($vehicule['matricule'] ?? '—') ?></code>
                                    </td>
                                    <td><?= $escape($vehicule['marque'] ?? t('non_definie')) ?></td>
                                    <td><?= $escape($vehicule['categorie'] ?? t('non_definie')) ?></td>
                                    <td class="text-end cell-actions">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>"><?= t('fiche') ?></a>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>/modifier"><?= t('modifier') ?></a>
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
                <nav aria-label="<?= t('pagination_vehicules') ?>">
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