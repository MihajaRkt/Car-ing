<?php
require_once __DIR__ . '/../../lang/translations.php';

$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?= $GLOBALS['current_lang'] ?? 'fr' ?>">
<head>
    <?php 
    $pageTitle = t('services_disponibles');
    include __DIR__ . '/../includes/head.php'; 
    ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="container py-4">
        <header class="mb-4">
            <h1 class="mb-1"><?= t('services_disponibles') ?></h1>
            <p class="text-muted mb-0"><?= t('services_description') ?></p>
        </header>

        <div class="row g-4">
            <?php foreach ($types as $type): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $escape($type['libelle']) ?></h5>
                            <p class="card-text text-muted small flex-grow-1"><?= $escape($type['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <span class="fw-bold text-primary">
                                    <?= $escape(number_format((int) $type['prix'], 0, ',', ' ')) ?> MGA
                                </span>
                                <span class="text-muted small">
                                    <?= $escape($type['temps_estimation']) ?>
                                </span>
                            </div>
                            <a href="<?= $escape(rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/') ?>entretiens/form" class="btn btn-outline-primary mt-3 w-100">
                                <?= t('reserver_entretien') ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($types)): ?>
            <div class="text-center py-5">
                <div class="text-muted mb-3"><?= t('aucun_service') ?></div>
            </div>
        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>