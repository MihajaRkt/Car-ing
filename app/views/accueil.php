<?php
/** @var array $list  Liste des types d'entretien : [['id'=>, 'libelle'=>, 'description'=>, 'temps_estimation'=>], ...] */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion d'entretien de véhicules</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            background: #f5f7fa;
            color: #1f2937;
        }

        /* En-tête */
        header {
            background: #1e3a8a;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        header h1 { margin: 0; font-size: 1.25rem; }
        header nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 1rem;
            padding: .5rem 1rem;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 6px;
            transition: background .2s;
        }
        header nav a:hover { background: rgba(255,255,255,.15); }
        header nav a.primary {
            background: #f59e0b;
            border-color: #f59e0b;
            font-weight: 600;
        }
        header nav a.primary:hover { background: #d97706; }

        /* Section hero */
        .hero {
            text-align: center;
            padding: 3rem 1rem 2rem;
        }
        .hero h2 { font-size: 2rem; margin: 0 0 .75rem; }
        .hero p  { color: #4b5563; max-width: 640px; margin: 0 auto; }

        /* Grille de cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 2rem auto 3rem;
            padding: 0 1.5rem;
        }

        /* Card */
        .card {
            position: relative;
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
            transition: transform .2s ease, box-shadow .2s ease;
            cursor: pointer;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
        }

        .card__title {
            margin: 0 0 .5rem;
            font-size: 1.15rem;
            color: #1e3a8a;
        }
        .card__time {
            display: inline-block;
            font-size: .8rem;
            background: #e0e7ff;
            color: #3730a3;
            padding: .25rem .6rem;
            border-radius: 999px;
            font-weight: 600;
        }

        /* Détail au survol */
        .card__detail {
            position: absolute;
            inset: 0;
            background: #1e3a8a;
            color: #fff;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            opacity: 0;
            transform: translateY(100%);
            transition: opacity .25s ease, transform .25s ease;
            pointer-events: none;
        }
        .card:hover .card__detail,
        .card:focus-within .card__detail {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
        .card__detail h3 {
            margin: 0 0 .75rem;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,.3);
            padding-bottom: .5rem;
        }
        .card__detail p {
            margin: 0 0 .5rem;
            font-size: .9rem;
            line-height: 1.5;
        }
        .card__detail .time {
            font-weight: 700;
            color: #fbbf24;
        }

        /* Message si liste vide */
        .empty {
            text-align: center;
            color: #6b7280;
            padding: 2rem;
            font-style: italic;
        }

        /* Responsive */
        @media (max-width: 480px) {
            header { padding: 1rem; }
            header nav a { margin-left: .5rem; padding: .4rem .7rem; font-size: .9rem; }
            .hero h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

<header>
    <h1>🚗 Gestion d'entretien</h1>
    <nav>
        <a href="/login" class="primary">Faire une réservation</a>
        <a href="/login">Se connecter</a>
    </nav>
</header>

<section class="hero">
    <h2>Nos types d'entretien</h2>
    <p>Survolez une carte pour découvrir le détail de chaque prestation, puis connectez-vous pour réserver.</p>
</section>

<main>
    <?php if (empty($list)): ?>
        <p class="empty">Aucun type d'entretien disponible pour le moment.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($list as $type): ?>
                <article class="card" tabindex="0" aria-labelledby="card-title-<?= (int) $type['id'] ?>">
                    <h3 class="card__title" id="card-title-<?= (int) $type['id'] ?>">
                        <?= htmlspecialchars((string) $type['libelle']) ?>
                    </h3>
                    <span class="card__time">
                        ⏱ <?= htmlspecialchars((string) $type['temps_estimation']) ?>
                    </span>

                    <div class="card__detail">
                        <h3><?= htmlspecialchars((string) $type['libelle']) ?></h3>
                        <p><?= nl2br(htmlspecialchars((string) $type['description'])) ?></p>
                        <p>Durée estimée : <span class="time"><?= htmlspecialchars((string) $type['temps_estimation']) ?></span></p>
                        <p style="margin-top:.75rem;">
                            <a href="/login" style="color:#fbbf24; font-weight:600; text-decoration:none;">
                                Se connecter pour réserver →
                            </a>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>