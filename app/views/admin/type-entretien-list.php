<?php
$types = $types ?? [];
$trashCount = (int) ($trashCount ?? 0);
$message = $message ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('types_entretien'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow"><?= t('administration') ?></p>
                <h1><?= t('types_entretien') ?></h1>
                <p class="page-header__lede"><?= t('gerer_types_disponibles') ?></p>
            </div>
            <a class="btn btn-primary" href="/admin/types-entretien/nouveau">Ajouter un type</a>
            <a class="btn btn-outline-secondary" href="/admin/types-entretien/corbeille">Corbeille <span class="badge text-bg-secondary"><?= $trashCount ?></span></a>
        </header>

        <?php if ($message && is_array($message) && !empty($message['text'])): ?>
            <div class="alert alert-<?= $escape($message['type'] ?? 'info') ?>" role="status"><?= $escape($message['text']) ?></div>
        <?php endif; ?>

        <?php if ($types === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title"><?= t('aucun_type_entretien') ?></h2>
                    <p class="panel-empty__text"><?= t('aucun_type_defini') ?></p>
                    <a class="btn btn-primary" href="/admin/types-entretien/nouveau"><?= t('creer_premier_type') ?></a>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="types-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="types-title" class="panel-title"><?= t('liste_types_entretien') ?></h2>
                    <span class="panel-count"><?= count($types) ?> <?= count($types) > 1 ? t('types') : t('type') ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col"><?= t('libelle') ?></th>
                                <th scope="col"><?= t('description') ?></th>
                                <th scope="col"><?= t('temps_estimation') ?></th>
                                <th scope="col"><?= t('prix_mga') ?></th>
                                <th scope="col"><span class="visually-hidden"><?= t('actions') ?></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($types as $type): ?>
                                <tr>
                                    <td>#<?= (int) $type['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($type['libelle']) ?></td>
                                    <td><?= $escape($type['description']) ?></td>
                                    <td><?= $escape($type['temps_estimation']) ?></td>
                                    <td class="price-cell"><?= number_format((int) ($type['prix'] ?? 0), 0, ',', ' ') ?></td>
                                    <td class="cell-actions">
                                        <a class="btn btn-sm btn-outline-danger" href="/admin/types-entretien/<?= (int) $type['id'] ?>/supprimer">Mettre à la corbeille</a>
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