<?php
$liste = $liste ?? [];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$totalResults = $totalResults ?? count($liste);
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$statusStyle = static function ($status): string {
    return mb_strtolower(trim((string) $status)) === 'en cours'
        ? 'status-pill--active'
        : 'status-pill--pending';
};
$pageUrl = static fn(int $page): string => '/admin/entretiens-en-retard?' . http_build_query(['page' => $page]);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Entretiens en retard';
    include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow">Administration</p>
                <h1>Entretiens en retard</h1>
                <p class="page-header__lede">
                    <?= (int) $totalResults ?> entretien(s) planifié(s) avant aujourd'hui et toujours en attente ou en cours.
                </p>
            </div>
            <a class="btn btn-outline-secondary" href="/admin">Retour au tableau de bord</a>
        </header>

        <?php if ($liste === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title">Aucun entretien en retard</h2>
                    <p class="panel-empty__text">Les entretiens terminés ou annulés ne sont pas inclus dans cette liste.</p>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="overdue-list-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="overdue-list-title" class="panel-title">Entretiens à traiter</h2>
                    <span class="panel-count"><?= (int) $totalResults ?> résultat(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Référence</th>
                                <th scope="col">Véhicule</th>
                                <th scope="col">Client</th>
                                <th scope="col">Type</th>
                                <th scope="col">Date prévue</th>
                                <th scope="col">Statut</th>
                                <th scope="col"><span class="visually-hidden">Action</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $entretien): ?>
                                <tr>
                                    <td>#<?= (int) $entretien['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($entretien['nom']) ?></td>
                                    <td><?= $escape(trim(($entretien['client_prenom'] ?? '') . ' ' . ($entretien['client_nom'] ?? '')) ?: 'Non défini') ?></td>
                                    <td><?= $escape($entretien['type'] ?? 'Non défini') ?></td>
                                    <td><?= $escape($entretien['dateEntretien'] ?? 'Non définie') ?></td>
                                    <td><span class="status-pill <?= $statusStyle($entretien['statut']) ?>"><?= $escape($entretien['statut']) ?></span></td>
                                    <td class="cell-actions"><a class="btn btn-sm btn-outline-primary" href="<?= $escape($appBaseUrl) ?>entretiensAdmin/<?= (int) $entretien['id'] ?>">Détail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($totalPages > 1): ?>
                <nav aria-label="Pagination des entretiens en retard">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <?php if ($currentPage > 1): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage - 1)) ?>" aria-label="Page précédente">Précédent</a>
                            <?php else: ?>
                                <span class="page-link">Précédent</span>
                            <?php endif; ?>
                        </li>
                        <li class="page-item active">
                            <span class="page-link" aria-current="page"><?= (int) $currentPage ?> / <?= (int) $totalPages ?></span>
                        </li>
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