<?php
$vehicule = $vehicule ?? [];
$error = $error ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Confirmer la suppression'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <section class="confirmation-panel" aria-labelledby="delete-title">
            <p class="form-eyebrow">Mon garage</p>
            <h1 id="delete-title">Confirmer la suppression</h1>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger"><?= $escape($error) ?></div>
            <?php endif; ?>

            <p>Voulez-vous vraiment supprimer <strong><?= $escape($vehicule['nom'] ?? 'ce véhicule') ?></strong> de votre garage&nbsp;?</p>
            <p class="confirmation-note">Le véhicule sera marqué comme supprimé et masqué de vos listes. Ses entretiens et leur historique seront conservés.</p>

            <form action="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) ($vehicule['id'] ?? 0) ?>/supprimer" method="post" class="form-actions">
                <input type="hidden" name="confirm_delete" value="1">
                <button class="btn btn-danger" type="submit">Confirmer la suppression</button>
                <a class="btn btn-outline-secondary" href="<?= $escape($appBaseUrl) ?>vehicules/<?= (int) ($vehicule['id'] ?? 0) ?>">Annuler</a>
            </form>
        </section>
    </main>
</body>

</html>
