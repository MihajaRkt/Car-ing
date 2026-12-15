<?php
require_once __DIR__ . '/../../lang/translations.php';

$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$nonce = (string) ($app->get('csp_nonce') ?? '');
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?= $escape($current_lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('corbeille') ?> - Car-ing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $escape($appAssetBaseUrl) ?>css/style.css">
    <link rel="icon" type="image/svg+xml" href="<?= $escape($appAssetBaseUrl) ?>images/car-ing.svg">
    <script nonce="<?= $escape($nonce) ?>">(function(){var csp=document.querySelector('meta[http-equiv="Content-Security-Policy"]');if(csp){var nonce=csp.getAttribute('content').match(/nonce-([^\s;]+)/);if(nonce){document.documentElement.setAttribute('data-csp-nonce',nonce[1]);}}})();</script>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar-admin.php'; ?>

<main class="car-main" role="main">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><?= t('corbeille') ?></h1>
            <a href="<?= $escape($appBaseUrl) ?>admin" class="btn btn-outline-secondary"><?= t('retour_admin') ?></a>
        </div>

        <?php if (isset($_GET['restored'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= t('vehicule_restaure_succes') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?= t('fermer') ?>"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= t('vehicule_supprime_definitif_succes') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?= t('fermer') ?>"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php if ($_GET['error'] === 'not_found'): ?>
                    <?= t('vehicule_introuvable') ?>
                <?php elseif ($_GET['error'] === 'restore_failed'): ?>
                    <?= t('echec_restauration') ?>
                <?php elseif ($_GET['error'] === 'delete_failed'): ?>
                    <?= t('echec_suppression_definitive') ?>
                <?php else: ?>
                    <?= t('erreur_inconnue') ?>
                <?php endif; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?= t('fermer') ?>"></button>
            </div>
        <?php endif; ?>

        <!-- Search form -->
        <form method="get" class="row g-3 mb-4" action="<?= $escape($appBaseUrl) ?>admin/corbeille">
            <div class="col-md-6">
                <label for="search" class="visually-hidden"><?= t('rechercher') ?></label>
                <input type="text" class="form-control" id="search" name="search" placeholder="<?= t('rechercher_vehicule_proprio') ?>" value="<?= $escape($search) ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><?= t('rechercher') ?></button>
            </div>
            <div class="col-md-3">
                <a href="<?= $escape($appBaseUrl) ?>admin/corbeille" class="btn btn-outline-secondary w-100"><?= t('effacer') ?></a>
            </div>
        </form>

        <?php if (empty($liste)): ?>
            <div class="text-center py-5">
                <div class="text-muted mb-3"><?= t('corbeille_vide') ?></div>
                <a href="<?= $escape($appBaseUrl) ?>admin" class="btn btn-primary"><?= t('retour_admin') ?></a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th><?= t('nom') ?></th>
                            <th><?= t('immatriculation') ?></th>
                            <th><?= t('marque') ?></th>
                            <th><?= t('categorie') ?></th>
                            <th><?= t('proprietaire') ?></th>
                            <th class="text-end"><?= t('actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liste as $v): ?>
                            <tr>
                                <td><?= $escape($v['nom']) ?></td>
                                <td class="font-monospace"><?= $escape($v['matricule']) ?></td>
                                <td><?= $escape($v['marque'] ?? '-') ?></td>
                                <td><?= $escape($v['categorie'] ?? '-') ?></td>
                                <td>
                                    <?= $escape($v['prenom'] ?? '') ?> <?= $escape($v['user_nom'] ?? '') ?>
                                    <br><small class="text-muted"><?= $escape($v['email'] ?? '') ?></small>
                                </td>
                                <td class="text-end">
                                    <form method="post" action="<?= $escape($appBaseUrl) ?>admin/corbeille/<?= (int) $v['id'] ?>/restaurer" class="d-inline" onsubmit="return confirm('<?= t('confirmer_restauration') ?>');">
                                        <button type="submit" class="btn btn-sm btn-success"><?= t('restaurer') ?></button>
                                    </form>
                                    <form method="post" action="<?= $escape($appBaseUrl) ?>admin/corbeille/<?= (int) $v['id'] ?>/supprimer-definitif" class="d-inline ms-2" onsubmit="return confirm('<?= t('confirmer_suppression_definitive') ?>');">
                                        <button type="submit" class="btn btn-sm btn-danger"><?= t('supprimer_definitif') ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="<?= t('pagination') ?>">
                    <ul class="pagination justify-content-center">
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= $escape($appBaseUrl) ?>admin/corbeille?page=<?= $currentPage - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" aria-label="<?= t('precedent') ?>">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        $start = max(1, $currentPage - 2);
                        $end = min($totalPages, $currentPage + 2);
                        for ($i = $start; $i <= $end; $i++): ?>
                            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= $escape($appBaseUrl) ?>admin/corbeille?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= $escape($appBaseUrl) ?>admin/corbeille?page=<?= $currentPage + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" aria-label="<?= t('suivant') ?>">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>