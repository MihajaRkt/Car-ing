<?php
$values = $values ?? ['libelle' => '', 'description' => '', 'temps_estimation' => '', 'prix' => ''];
$errors = $errors ?? [];
$csrfToken = $csrfToken ?? '';
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('nouveau_type_entretien'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <section class="form-panel">
            <header class="form-heading">
                <p class="form-eyebrow"><?= t('administration') ?></p>
                <h1><?= t('nouveau_type_entretien') ?></h1>
                <p class="text-muted mb-0"><?= t('definir_nouveau_type') ?></p>
            </header>

            <?php if (!empty($errors['_global'])): ?>
                <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
            <?php endif; ?>

            <form action="/admin/types-entretien/creer" method="post">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="libelle" class="form-label"><?= t('libelle') ?></label>
                        <input type="text" class="form-control <?= !empty($errors['libelle']) ? 'is-invalid' : '' ?>" id="libelle" name="libelle" value="<?= $escape($values['libelle']) ?>" required>
                        <?php if (!empty($errors['libelle'])): ?><div class="invalid-feedback"><?= $escape($errors['libelle']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label"><?= t('description') ?></label>
                        <textarea class="form-control <?= !empty($errors['description']) ? 'is-invalid' : '' ?>" id="description" name="description" rows="3" required><?= $escape($values['description']) ?></textarea>
                        <?php if (!empty($errors['description'])): ?><div class="invalid-feedback"><?= $escape($errors['description']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="temps_estimation" class="form-label"><?= t('temps_estimation') ?></label>
                        <input type="text" class="form-control <?= !empty($errors['temps_estimation']) ? 'is-invalid' : '' ?>" id="temps_estimation" name="temps_estimation" value="<?= $escape($values['temps_estimation']) ?>" placeholder="<?= t('exemple_temps_estimation') ?>" required>
                        <?php if (!empty($errors['temps_estimation'])): ?><div class="invalid-feedback"><?= $escape($errors['temps_estimation']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="prix" class="form-label"><?= t('prix_mga') ?></label>
                        <input type="number" class="form-control <?= !empty($errors['prix']) ? 'is-invalid' : '' ?>" id="prix" name="prix" value="<?= $escape($values['prix']) ?>" min="0" step="1000" required>
                        <?php if (!empty($errors['prix'])): ?><div class="invalid-feedback"><?= $escape($errors['prix']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary"><?= t('creer_type_entretien') ?></button>
                    <a href="/admin/types-entretien" class="btn btn-outline-secondary"><?= t('annuler') ?></a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>