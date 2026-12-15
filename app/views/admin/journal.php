<?php
$liste = $liste ?? [];
$actions = $actions ?? [];
$users = $users ?? [];
$filters = $filters ?? ['action' => '', 'user_id' => '', 'date_debut' => '', 'date_fin' => ''];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$totalResults = $totalResults ?? count($liste);
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$pageUrl = static fn(int $page): string => '/admin/journal?' . http_build_query([
    'action' => $filters['action'],
    'user_id' => $filters['user_id'],
    'date_debut' => $filters['date_debut'],
    'date_fin' => $filters['date_fin'],
    'page' => $page,
]);

$actionLabels = [
    'LOGIN_FAILED' => 'Connexion échouée',
    'LOGIN_SUCCESS' => 'Connexion réussie',
    'ROLE_CHANGED' => 'Changement de rôle',
    'VEHICLE_DELETED' => 'Suppression véhicule (logique)',
    'TYPE_ENTRETIEN_DELETED' => 'Suppression type d\'entretien',
    'TYPE_ENTRETIEN_TRASHED' => 'Type d\'entretien déplacé dans la corbeille',
    'TYPE_ENTRETIEN_RESTORED' => 'Type d\'entretien restauré',
    'TYPE_ENTRETIEN_PERMANENTLY_DELETED' => 'Type d\'entretien supprimé définitivement',
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('journal_actions'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow"><?= t('administration') ?></p>
                <h1><?= t('journal_actions') ?></h1>
                <p class="page-header__lede"><?= t('tracabilite_actions_critiques') ?></p>
            </div>
        </header>

        <form class="panel mb-4" method="get" action="/admin/journal" role="search">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label" for="action-filter"><?= t('action') ?></label>
                    <select class="form-select" id="action-filter" name="action">
                        <option value=""><?= t('toutes_actions') ?></option>
                        <?php foreach ($actions as $action): ?>
                            <option value="<?= $escape($action) ?>" <?= $filters['action'] === $action ? 'selected' : '' ?>><?= $escape($actionLabels[$action] ?? $action) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="user-filter"><?= t('utilisateur') ?></label>
                    <select class="form-select" id="user-filter" name="user_id">
                        <option value=""><?= t('tous_utilisateurs') ?></option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= (int) $user['id'] ?>" <?= (string) $filters['user_id'] === (string) $user['id'] ? 'selected' : '' ?>><?= $escape($user['prenom'] . ' ' . $user['nom']) ?> (<?= $escape($user['email']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label" for="date-start"><?= t('date_debut') ?></label>
                    <input class="form-control" id="date-start" type="date" name="date_debut" value="<?= $escape($filters['date_debut']) ?>">
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label" for="date-end"><?= t('date_fin') ?></label>
                    <input class="form-control" id="date-end" type="date" name="date_fin" value="<?= $escape($filters['date_fin']) ?>">
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-primary w-100" type="submit"><?= t('filtrer') ?></button>
                </div>
                <div class="col-12">
                    <a class="btn btn-outline-secondary btn-sm" href="/admin/journal"><?= t('reinitialiser_filtres') ?></a>
                </div>
            </div>
        </form>

        <?php if ($liste === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title"><?= t('aucune_entree') ?></h2>
                    <p class="panel-empty__text"><?= t('aucune_action_filtres') ?></p>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="journal-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="journal-title" class="panel-title"><?= t('journal_audit') ?></h2>
                    <span class="panel-count"><?= (int) $totalResults ?> <?= $totalResults > 1 ? t('entrees') : t('entree') ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col"><?= t('date') ?></th>
                                <th scope="col"><?= t('action') ?></th>
                                <th scope="col"><?= t('utilisateur') ?></th>
                                <th scope="col"><?= t('entite') ?></th>
                                <th scope="col"><?= t('details') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $entry): ?>
                                <tr>
                                    <td class="history-date"><?= $escape($entry['created_at']) ?></td>
                                    <td><span class="status-pill status-pill--pending"><?= $escape($actionLabels[$entry['action']] ?? $entry['action']) ?></span></td>
                                    <td>
                                        <?php if (!empty($entry['email'])): ?>
                                            <?= $escape(trim(($entry['prenom'] ?? '') . ' ' . ($entry['nom'] ?? '')) ?: t('utilisateur') . ' #' . (int) $entry['user_id']) ?><br>
                                            <small class="text-muted"><?= $escape($entry['email']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted"><?= t('systeme_inconnu') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($entry['entity_type']): ?>
                                            <?= $escape($entry['entity_type']) ?> #<?= (int) ($entry['entity_id'] ?? 0) ?>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $escape($entry['details'] ?? '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($totalPages > 1): ?>
                <nav aria-label="<?= t('pagination_journal') ?>">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <?php if ($currentPage > 1): ?>
                                <a class="page-link" href="<?= $escape($pageUrl($currentPage - 1)) ?>" aria-label="<?= t('page_precedente') ?>"><?= t('precedent') ?></a>
                            <?php else: ?>
                                <span class="page-link"><?= t('precedent') ?></span>
                            <?php endif; ?>
                        </li>
                        <?php
                        $firstVisiblePage = max(1, $currentPage - 2);
                        $lastVisiblePage = min($totalPages, $currentPage + 2);
                        ?>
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