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
    <?php $pageTitle = 'Mes véhicules'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="mb-1">Mes véhicules</h1>
                <p class="text-muted mb-0">Consultez et gérez vos véhicules.</p>
            </div>
            <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>vehicules/form">Ajouter un véhicule</a>
        </header>

        <form class="row g-2 mb-4" method="get" action="<?= $escape($appBaseUrl) ?>vehicules" role="search">
            <div class="col">
                <label class="visually-hidden" for="vehicule-search">Rechercher un véhicule</label>
                <input class="form-control" id="vehicule-search" type="search" name="q" value="<?= $escape($search) ?>" placeholder="Nom, marque ou catégorie">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" type="submit">Rechercher</button>
                <?php if ($search !== ''): ?>
                    <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>vehicules">Effacer</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($liste === []): ?>
            <section class="border rounded p-3 mb-4">
                <?php if ($search !== ''): ?>
                    <h2 class="h4">Aucun résultat</h2>
                    <p class="mb-0">Aucun véhicule ne correspond à « <?= $escape($search) ?> ».</p>
                <?php else: ?>
                    <h2 class="h4">Aucun véhicule enregistré</h2>
                    <p class="mb-3">Ajoutez votre premier véhicule pour commencer.</p>
                    <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>vehicules/form">Ajouter un véhicule</a>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="border rounded p-3 mb-4" aria-labelledby="vehicles-title">
                <h2 id="vehicles-title" class="h4 mb-3">
                    Véhicules
                    <span class="fs-6 text-muted">(<?= (int) $totalResults ?>)</span>
                </h2>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Nom</th>
                                <th scope="col">Marque</th>
                                <th scope="col">Catégorie</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $vehicule): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $escape($vehicule['nom']) ?></td>
                                    <td><?= $escape($vehicule['marque'] ?? 'Non définie') ?></td>
                                    <td><?= $escape($vehicule['categorie'] ?? 'Non définie') ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>">Fiche</a>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>/modifier">Modifier</a>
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
                <nav aria-label="Pagination des véhicules">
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