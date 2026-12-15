<?php
$types = $types ?? [];
$message = $message ?? null;
$csrfToken = $csrfToken ?? '';
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Corbeille des types d\'entretien'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow">Administration</p>
                <h1>Corbeille des types d'entretien</h1>
                <p class="page-header__lede">Les entretiens liés restent conservés et inchangés lors de la restauration.</p>
            </div>
            <a class="btn btn-outline-secondary" href="/admin/types-entretien">Retour aux types actifs</a>
        </header>

        <?php if ($message && is_array($message) && !empty($message['text'])): ?>
            <div class="alert alert-<?= $escape($message['type'] ?? 'info') ?>" role="status"><?= $escape($message['text']) ?></div>
        <?php endif; ?>

        <?php if ($types === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title">Corbeille vide</h2>
                    <p class="panel-empty__text">Aucun type d'entretien supprimé.</p>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="trash-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="trash-title" class="panel-title">Types supprimés</h2>
                    <span class="panel-count"><?= count($types) ?> élément<?= count($types) > 1 ? 's' : '' ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Libellé</th>
                                <th scope="col">Supprimé le</th>
                                <th scope="col">Entretiens associés</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($types as $type): ?>
                                <tr>
                                    <td>#<?= (int) $type['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($type['libelle']) ?></td>
                                    <td><?= $escape(date('d/m/Y H:i', (int) $type['deleted_at'])) ?></td>
                                    <td><?= (int) $type['linked_count'] ?></td>
                                    <td class="cell-actions">
                                        <form method="post" action="/admin/types-entretien/<?= (int) $type['id'] ?>/restaurer" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                                            <input type="hidden" name="confirm_restore" value="1">
                                            <button class="btn btn-sm btn-outline-primary" type="submit">Restaurer</button>
                                        </form>
                                        <a class="btn btn-sm btn-outline-danger" href="/admin/types-entretien/<?= (int) $type['id'] ?>/suppression-definitive">Supprimer définitivement</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>
