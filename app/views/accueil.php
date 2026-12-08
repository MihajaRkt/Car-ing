<?php
/** @var array $list */
$list = $list ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php $pageTitle = 'Accueil'; include __DIR__ . '/includes/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <header class="home-hero">
        <h1>L'entretien de votre voiture, en toute simplicité</h1>
        <p>Découvrez nos prestations et gardez votre véhicule en bon état avec Car-ing.</p>
    </header>

    <main>
        <h2 class="visually-hidden">Nos types d'entretien</h2>
        <?php if ($list === []): ?>
            <p class="text-center text-muted py-5">Aucun type d'entretien disponible pour le moment.</p>
        <?php else: ?>
            <div class="service-grid">
                <?php foreach ($list as $type): ?>
                    <article class="service-card">
                        <h3 class="service-card__title"><?= $escape($type['libelle']) ?></h3>
                        <span class="service-card__time">Durée estimée : <?= $escape($type['temps_estimation']) ?></span>
                        <p class="service-card__price"><?= number_format((int) ($type['prix'] ?? 0), 0, ',', ' ') ?> MGA</p>
                        <div class="service-card__detail">
                            <p><?= nl2br($escape($type['description'])) ?></p>
                            <a href="<?= $escape($appBaseUrl) ?>login">Se connecter pour réserver</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>