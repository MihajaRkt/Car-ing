<?php
$values = $values ?? ['nom' => '', 'categorie' => '', 'marque' => ''];
$errors = $errors ?? [];
$marques = $marques ?? [];
$categories = $categories ?? [];
$vehiculeId = $vehiculeId ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$action = $vehiculeId === null ? '/vehicules' : '/vehicules/' . (int) $vehiculeId . '/modifier';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $vehiculeId === null ? 'Ajouter un véhicule' : 'Modifier un véhicule' ?></title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-client.html'; ?>
    <main class="container py-4" style="max-width: 760px;">
        <h1 class="mb-4"><?= $vehiculeId === null ? 'Ajouter un véhicule' : 'Modifier un véhicule' ?></h1>

        <?php if (!empty($errors['_global'])): ?>
            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
        <?php endif; ?>

        <form action="<?= $escape($action) ?>" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom ou matricule</label>
                <input type="text" class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>" id="nom" name="nom" value="<?= $escape($values['nom'] ?? '') ?>" required>
                <?php if (!empty($errors['nom'])): ?><div class="invalid-feedback"><?= $escape($errors['nom']) ?></div><?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="marque" class="form-label">Marque</label>
                <select class="form-select <?= !empty($errors['marque']) ? 'is-invalid' : '' ?>" id="marque" name="marque" required>
                    <option value="">Choisir une marque</option>
                    <?php foreach ($marques as $marque): ?>
                        <option value="<?= (int) $marque['id'] ?>" <?= (string) ($values['marque'] ?? '') === (string) $marque['id'] ? 'selected' : '' ?>><?= $escape($marque['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['marque'])): ?><div class="invalid-feedback"><?= $escape($errors['marque']) ?></div><?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="categorie" class="form-label">Catégorie</label>
                <select class="form-select <?= !empty($errors['categorie']) ? 'is-invalid' : '' ?>" id="categorie" name="categorie" required>
                    <option value="">Choisir une catégorie</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= (int) $categorie['id'] ?>" <?= (string) ($values['categorie'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>><?= $escape($categorie['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['categorie'])): ?><div class="invalid-feedback"><?= $escape($errors['categorie']) ?></div><?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary"><?= $vehiculeId === null ? 'Enregistrer' : 'Enregistrer les modifications' ?></button>
            <a href="<?= $vehiculeId === null ? '/vehicules' : '/vehicules/' . (int) $vehiculeId ?>" class="btn btn-outline-secondary">Annuler</a>
        </form>
    </main>
</body>

</html>
