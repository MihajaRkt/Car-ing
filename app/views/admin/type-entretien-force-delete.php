<?php
$type = $type ?? [];
$csrfToken = $csrfToken ?? '';
$linkedCount = (int) ($type['linked_count'] ?? 0);
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = 'Suppression définitive'; include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <section class="form-panel confirmation-panel">
            <header class="form-heading">
                <p class="form-eyebrow">Administration</p>
                <h1>Supprimer définitivement un type</h1>
            </header>

            <div class="confirmation-note">
                <p>Cette action est irréversible. Le type <strong><?= $escape($type['libelle'] ?? '') ?></strong> sera définitivement supprimé.</p>
                <p>Les entretiens historiques associés ne sont jamais supprimés avec le type.</p>
            </div>

            <?php if ($linkedCount > 0): ?>
                <div class="alert alert-warning" role="status">
                    Suppression bloquée : <?= $linkedCount ?> entretien<?= $linkedCount > 1 ? 's' : '' ?> utilise<?= $linkedCount > 1 ? 'nt' : '' ?> encore ce type. Restaurez-le si vous souhaitez le rendre de nouveau disponible.
                </div>
                <a class="btn btn-outline-secondary" href="/admin/types-entretien/corbeille">Retour à la corbeille</a>
            <?php else: ?>
                <form method="post" action="/admin/types-entretien/<?= (int) $type['id'] ?>/suppression-definitive">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    <div class="form-actions mt-4">
                        <button type="submit" class="btn btn-danger">Confirmer la suppression définitive</button>
                        <a class="btn btn-outline-secondary" href="/admin/types-entretien/corbeille">Annuler</a>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>
