<?php
$vehicule = $vehicule ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$hasEntretiens = $hasEntretiens ?? false;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche véhicule</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-client.html'; ?>
    <main class="container py-4" style="max-width: 760px;">
        <a class="btn btn-outline-secondary mb-4" href="/vehicules">Retour aux véhicules</a>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $escape($error) ?></div>
        <?php endif; ?>

        <header class="mb-4">
            <p class="text-muted mb-1">Fiche véhicule #<?= (int) ($vehicule['id'] ?? 0) ?></p>
            <h1 class="mb-2"><?= $escape($vehicule['nom'] ?? '') ?></h1>
        </header>

        <section class="border rounded p-3 mb-4" aria-labelledby="vehicle-title">
            <h2 id="vehicle-title" class="h4 mb-3">Informations du véhicule</h2>
            <dl class="row mb-0">
                <dt class="col-sm-4 text-muted">Nom ou matricule</dt>
                <dd class="col-sm-8 fw-semibold"><?= $escape($vehicule['nom'] ?? '—') ?></dd>
                <dt class="col-sm-4 text-muted">Marque</dt>
                <dd class="col-sm-8"><?= $escape($vehicule['marque'] ?? '—') ?></dd>
                <dt class="col-sm-4 text-muted">Catégorie</dt>
                <dd class="col-sm-8"><?= $escape($vehicule['categorie'] ?? '—') ?></dd>
            </dl>
        </section>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="/entretiens/form?vehicule=<?= (int) $vehicule['id'] ?>">Faire un entretien</a>
            <a class="btn btn-outline-primary" href="/vehicules/<?= (int) $vehicule['id'] ?>/modifier">Modifier</a>
            <?php if (!$hasEntretiens): ?>
                <form action="/vehicules/<?= (int) $vehicule['id'] ?>/supprimer" method="post" onsubmit="return confirm('Supprimer ce véhicule ?');">
                    <button class="btn btn-outline-danger" type="submit">Supprimer</button>
                </form>
            <?php else: ?>
                <span class="text-muted align-self-center">Suppression impossible : des entretiens sont associés.</span>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>