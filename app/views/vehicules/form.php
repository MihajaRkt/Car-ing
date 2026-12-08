<?php
$values = $values ?? ['nom' => '', 'categorie' => '', 'marque' => ''];
$errors = $errors ?? [];
$marques = $marques ?? [];
$categories = $categories ?? [];
$vehiculeId = $vehiculeId ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = $vehiculeId === null ? 'Ajouter un véhicule' : 'Modifier un véhicule'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <section class="form-panel">
            <header class="form-heading">
                <p class="form-eyebrow">Mon garage</p>
                <h1><?= $vehiculeId === null ? 'Ajouter un véhicule' : 'Modifier un véhicule' ?></h1>
                <p class="text-muted mb-0">Complétez les informations pour retrouver facilement ce véhicule.</p>
            </header>

            <?php if (!empty($errors['_global'])): ?>
                <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
            <?php endif; ?>

            <form action="<?= $escape($appBaseUrl . ($vehiculeId === null ? 'vehicules' : 'vehicules/' . (int) $vehiculeId . '/modifier')) ?>" method="post">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nom" class="form-label">Nom ou matricule</label>
                        <input type="text" class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>" id="nom" name="nom" value="<?= $escape($values['nom'] ?? '') ?>" autocomplete="off" required>
                        <?php if (!empty($errors['nom'])): ?><div class="invalid-feedback"><?= $escape($errors['nom']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="marque" class="form-label">Marque</label>
                        <select class="form-select <?= !empty($errors['marque']) ? 'is-invalid' : '' ?>" id="marque" name="marque" required>
                            <option value="">Choisir une marque</option>
                            <?php foreach ($marques as $marque): ?>
                                <option value="<?= (int) $marque['id'] ?>" <?= (string) ($values['marque'] ?? '') === (string) $marque['id'] ? 'selected' : '' ?>><?= $escape($marque['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['marque'])): ?><div class="invalid-feedback"><?= $escape($errors['marque']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="categorie" class="form-label">Catégorie</label>
                        <select class="form-select <?= !empty($errors['categorie']) ? 'is-invalid' : '' ?>" id="categorie" name="categorie" required>
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= (int) $categorie['id'] ?>" <?= (string) ($values['categorie'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>><?= $escape($categorie['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['categorie'])): ?><div class="invalid-feedback"><?= $escape($errors['categorie']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary"><?= $vehiculeId === null ? 'Enregistrer le véhicule' : 'Enregistrer les modifications' ?></button>
                    <a href="<?= $escape($appBaseUrl . ($vehiculeId === null ? 'vehicules' : 'vehicules/' . (int) $vehiculeId)) ?>" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>
