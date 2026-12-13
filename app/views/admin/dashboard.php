<?php
$totalRevenue = $totalRevenue ?? 0;
$totalUsers = $totalUsers ?? 0;
$totalVehicles = $totalVehicles ?? 0;
$totalEntretiens = $totalEntretiens ?? 0;
$completedEntretiens = $completedEntretiens ?? 0;
$overdueEntretiens = $overdueEntretiens ?? 0;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Tableau de bord'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow">Administration</p>
                <h1>Tableau de bord</h1>
                <p class="page-header__lede">Vue d'ensemble de l'activité Car-ing.</p>
            </div>
        </header>

        <section class="panel" aria-labelledby="stats-title">
            <div class="panel-heading panel-heading--split">
                <h2 id="stats-title" class="panel-title">Statistiques</h2>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card__icon"></div>
                        <div class="stat-card__value"><?= number_format($totalRevenue, 0, ',', ' ') ?> MGA</div>
                        <div class="stat-card__label">CA (terminés &amp; payés)</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card__icon"></div>
                        <div class="stat-card__value"><?= (int) $totalUsers ?></div>
                        <div class="stat-card__label">Utilisateurs</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card__icon"></div>
                        <div class="stat-card__value"><?= (int) $totalVehicles ?></div>
                        <div class="stat-card__label">Véhicules actifs</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card__icon"></div>
                        <div class="stat-card__value"><?= (int) $totalEntretiens ?></div>
                        <div class="stat-card__label">Total entretiens</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card__icon"></div>
                        <div class="stat-card__value"><?= (int) $completedEntretiens ?></div>
                        <div class="stat-card__label">Entretiens terminés</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="panel" aria-labelledby="alerts-title">
            <div class="panel-heading panel-heading--split">
                <h2 id="alerts-title" class="panel-title">Alertes</h2>
            </div>
            <div class="alert <?= $overdueEntretiens > 0 ? 'alert-warning' : 'alert-success' ?> d-flex flex-wrap align-items-center gap-3 mb-0" role="status">
                <svg aria-hidden="true" focusable="false" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <?php if ($overdueEntretiens > 0): ?>
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    <?php else: ?>
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="m8 12 2.5 2.5L16 9"></path>
                    <?php endif; ?>
                </svg>
                <div class="flex-grow-1">
                    <strong>
                        <?= $overdueEntretiens > 0
                            ? 'Attention : ' . (int) $overdueEntretiens . ' entretien(s) en retard.'
                            : 'Aucun entretien en retard.' ?>
                    </strong>
                </div>
                <a class="btn btn-sm btn-outline-dark" href="/admin/entretiens-en-retard">Voir la liste filtrée</a>
            </div>
        </section>

        <section class="panel" aria-labelledby="quick-links-title">
            <div class="panel-heading panel-heading--split">
                <h2 id="quick-links-title" class="panel-title">Actions rapides</h2>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <a class="btn btn-primary w-100" href="/admin/users">
                        <strong>Gérer les utilisateurs</strong><br>
                        <small>Attribuer/modifier les rôles</small>
                    </a>
                </div>
                <div class="col-12 col-md-4">
                    <a class="btn btn-outline-primary w-100" href="/admin/types-entretien">
                        <strong>Types d'entretien</strong><br>
                        <small>Ajouter, modifier, supprimer</small>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <style>
        .stat-card {
            padding: 1.5rem;
            border: 1px solid var(--car-border);
            border-radius: var(--car-radius);
            background: var(--car-surface);
            text-align: center;
        }
        .stat-card__icon {
            font-size: 2rem;
            margin-bottom: .5rem;
        }
        .stat-card__value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--car-blue);
            margin-bottom: .25rem;
        }
        .stat-card__label {
            color: var(--car-muted);
            font-size: .9rem;
        }
    </style>
</body>

</html>