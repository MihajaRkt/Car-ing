<?php
$vehicule = $vehicule ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$hasEntretiens = $hasEntretiens ?? false;
$historiqueEntretiens = $historiqueEntretiens ?? [];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Fiche véhicule'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <a class="btn btn-outline-secondary mb-4" href="<?= $escape($appBaseUrl) ?>vehicules">Retour aux véhicules</a>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $escape($error) ?></div>
        <?php endif; ?>

        <header class="mb-4">
            <p class="vehicle-eyebrow mb-1">Fiche véhicule #<?= (int) ($vehicule['id'] ?? 0) ?></p>
            <h1 class="vehicle-title mb-2"><?= $escape($vehicule['nom'] ?? '') ?></h1>
        </header>

        <section class="border rounded p-3 mb-4" aria-labelledby="vehicle-title">
            <h2 id="vehicle-title" class="section-title h4 mb-3">Informations du véhicule</h2>
            <dl class="row mb-0">
                <dt class="col-sm-4 vehicle-label">Nom ou matricule</dt>
                <dd class="col-sm-8 fw-semibold"><?= $escape($vehicule['nom'] ?? '—') ?></dd>
                <dt class="col-sm-4 vehicle-label">Marque</dt>
                <dd class="col-sm-8 vehicle-value"><?= $escape($vehicule['marque'] ?? '—') ?></dd>
                <dt class="col-sm-4 vehicle-label">Catégorie</dt>
                <dd class="col-sm-8 vehicle-value"><?= $escape($vehicule['categorie'] ?? '—') ?></dd>
            </dl>
        </section>

        <section class="border rounded p-3 mb-4" aria-labelledby="maintenance-history-title">
            <h2 id="maintenance-history-title" class="section-title h4 mb-3">Historique des entretiens</h2>
            <?php if ($historiqueEntretiens === []): ?>
                <p class="history-empty mb-0">Aucun entretien n'est encore enregistré pour ce véhicule.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Entretien</th>
                                <th scope="col">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historiqueEntretiens as $entretien): ?>
                                <?php
                                $statut = (string) ($entretien['statut'] ?? 'Non défini');
                                $statusClass = stripos($statut, 'termin') !== false
                                    ? 'status-pill--done'
                                    : (stripos($statut, 'cours') !== false
                                        ? 'status-pill--active'
                                        : (stripos($statut, 'annul') !== false
                                            ? 'status-pill--cancelled'
                                            : 'status-pill--pending'));
                                ?>
                                <tr>
                                    <td class="history-date"><?= $escape($entretien['dateEntretien'] ?? 'Date non définie') ?></td>
                                    <td class="history-type"><?= $escape($entretien['type'] ?? 'Type non défini') ?></td>
                                    <td><span class="status-pill <?= $statusClass ?>"><?= $escape($statut) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="<?= $escape($appBaseUrl) ?>entretiens/form?vehicule=<?= (int) $vehicule['id'] ?>">Faire un entretien</a>
            <a class="btn btn-outline-primary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>/modifier">Modifier</a>
            <?php if (!$hasEntretiens): ?>
                <form action="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) $vehicule['id'] ?>/supprimer" method="post" onsubmit="return confirm('Supprimer ce véhicule ?');">
                    <button class="btn btn-outline-danger" type="submit">Supprimer</button>
                </form>
            <?php else: ?>
                <span class="text-muted align-self-center">Suppression impossible : des entretiens sont associés.</span>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>