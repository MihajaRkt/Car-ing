<?php
$values = $values ?? [];
$errors = $errors ?? [];
$marques = $marques ?? [];
$categories = $categories ?? [];
$types = $types ?? [];
$vehicule = $vehicule ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Planifier un entretien'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <section class="form-panel form-panel--wide">
            <header class="form-heading">
                <p class="form-eyebrow">Suivi du véhicule</p>
                <h1>Planifier un entretien</h1>
                <p class="text-muted mb-0">Choisissez le véhicule, la date et le type d'intervention.</p>
            </header>

            <?php if (isset($errors['_global'])): ?>
                <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
            <?php endif; ?>

            <form action="<?= $escape($appBaseUrl) ?>entretiens" method="post">
            <fieldset class="border rounded p-3 mb-4">
                <legend class="float-none w-auto px-2 fs-5">Véhicule</legend>

                <?php if ($vehicule !== null): ?>
                    <input type="hidden" name="vehicule_id" value="<?= (int) $vehicule['id'] ?>">
                    <p class="mb-1"><strong><?= $escape($vehicule['nom']) ?></strong></p>
                    <p class="text-muted mb-0"><?= $escape($vehicule['marque'] ?? 'Marque inconnue') ?> · <?= $escape($vehicule['categorie'] ?? 'Catégorie inconnue') ?></p>
                <?php elseif (!empty($values['vehicule_id'])): ?>
                    <input type="hidden" name="vehicule_id" value="<?= $escape($values['vehicule_id']) ?>">
                    <p class="mb-0">Ce véhicule n'est pas disponible pour votre compte. <a href="<?= $escape($appBaseUrl) ?>vehicules">Retour à mes véhicules</a>.</p>
                <?php else: ?>
                    <div class="mb-3">
                        <label for="nom" class="form-label">Matricule du véhicule</label>
                        <input type="text" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>" id="nom" name="matricule" value="<?= $escape($values['matricule'] ?? '') ?>" required>
                        <?php if (isset($errors['nom'])): ?><div class="invalid-feedback"><?= $escape($errors['nom']) ?></div><?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="marque" class="form-label">Marque</label>
                            <select class="form-select <?= isset($errors['marque']) ? 'is-invalid' : '' ?>" id="marque" name="marque" required>
                                <option value="">Choisir une marque</option>
                                <?php foreach ($marques as $marque): ?>
                                    <option value="<?= (int) $marque['id'] ?>" <?= ($values['marque'] ?? '') == $marque['id'] ? 'selected' : '' ?>><?= $escape($marque['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['marque'])): ?><div class="invalid-feedback"><?= $escape($errors['marque']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="categorie" class="form-label">Catégorie</label>
                            <select class="form-select <?= isset($errors['categorie']) ? 'is-invalid' : '' ?>" id="categorie" name="categorie" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach ($categories as $categorie): ?>
                                    <option value="<?= (int) $categorie['id'] ?>" <?= ($values['categorie'] ?? '') == $categorie['id'] ? 'selected' : '' ?>><?= $escape($categorie['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['categorie'])): ?><div class="invalid-feedback"><?= $escape($errors['categorie']) ?></div><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </fieldset>

            <fieldset class="border rounded p-3 mb-4">
                <legend class="float-none w-auto px-2 fs-5">Entretien</legend>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="dateEntretien" class="form-label">Date d'entretien</label>
                        <input type="date" class="form-control <?= isset($errors['dateEntretien']) ? 'is-invalid' : '' ?>" id="dateEntretien" name="dateEntretien" value="<?= $escape($values['dateEntretien'] ?? '') ?>" required>
                        <?php if (isset($errors['dateEntretien'])): ?><div class="invalid-feedback"><?= $escape($errors['dateEntretien']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="typeEntretien" class="form-label">Type d'entretien</label>
                        <select class="form-select <?= isset($errors['typeEntretien']) ? 'is-invalid' : '' ?>" id="typeEntretien" name="typeEntretien" required>
                            <option value="">Choisir un type</option>
                            <?php foreach ($types as $type): ?>
                                <option value="<?= (int) $type['id'] ?>" <?= ($values['typeEntretien'] ?? '') == $type['id'] ? 'selected' : '' ?>><?= $escape($type['libelle']) ?> — <?= number_format((int) ($type['prix'] ?? 0), 0, ',', ' ') ?> MGA</option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['typeEntretien'])): ?><div class="invalid-feedback"><?= $escape($errors['typeEntretien']) ?></div><?php endif; ?>
                    </div>
                </div>
            </fieldset>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Planifier l'entretien</button>
                    <a href="<?= $escape($vehicule !== null ? $appBaseUrl . 'vehicules/' . (int) $vehicule['id'] : $appBaseUrl . 'entretiens') ?>" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>