<?php
$users = $users ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$message = $message ?? ($_SESSION['admin_message'] ?? null);
unset($_SESSION['admin_message']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = t('gestion_utilisateurs'); include __DIR__ . '/../includes/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar-admin.php'; ?>
    <main class="container">
        <header class="page-header">
            <div>
                <p class="page-eyebrow"><?= t('administration') ?></p>
                <h1><?= t('gestion_utilisateurs') ?></h1>
                <p class="page-header__lede"><?= t('attribuer_modifier_roles_utilisateurs') ?></p>
            </div>
        </header>

        <?php if ($message && is_array($message) && !empty($message['text'])): ?>
            <div class="alert alert-<?= $escape($message['type'] ?? 'info') ?>" role="status"><?= $escape($message['text']) ?></div>
        <?php endif; ?>

        <?php if ($users === []): ?>
            <section class="panel">
                <div class="panel-empty">
                    <h2 class="panel-empty__title"><?= t('aucun_utilisateur') ?></h2>
                    <p class="panel-empty__text"><?= t('aucun_utilisateur_enregistre') ?></p>
                </div>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="users-title">
                <div class="panel-heading panel-heading--split">
                    <h2 id="users-title" class="panel-title"><?= t('liste_utilisateurs') ?></h2>
                    <span class="panel-count"><?= count($users) ?> <?= count($users) > 1 ? t('utilisateurs') : t('utilisateur') ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col"><?= t('nom') ?></th>
                                <th scope="col"><?= t('email') ?></th>
                                <th scope="col"><?= t('telephone') ?></th>
                                <th scope="col"><?= t('role_actuel') ?></th>
                                <th scope="col"><?= t('nouveau_role') ?></th>
                                <th scope="col"><span class="visually-hidden"><?= t('action') ?></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>#<?= (int) $user['id'] ?></td>
                                    <td class="fw-semibold"><?= $escape($user['prenom'] . ' ' . $user['nom']) ?></td>
                                    <td><?= $escape($user['email']) ?></td>
                                    <td><?= $escape($user['telephone']) ?></td>
                                    <td>
                                        <span class="status-pill status-pill--pending"><?= $escape($user['role'] ?? t('non_defini')) ?></span>
                                    </td>
                                    <td>
                                        <form method="post" action="/admin/users/<?= (int) $user['id'] ?>/role" class="d-flex gap-2 align-items-center">
                                            <select class="form-select" name="role_id" style="width: auto; min-width: 180px;" required>
                                                <option value="1" <?= ($user['idrole'] ?? 0) == 1 ? 'selected' : '' ?>>ADMIN</option>
                                                <option value="2" <?= ($user['idrole'] ?? 0) == 2 ? 'selected' : '' ?>>CLIENT</option>
                                                <option value="3" <?= ($user['idrole'] ?? 0) == 3 ? 'selected' : '' ?>>GESTIONNAIRE</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary"><?= t('modifier') ?></button>
                                        </form>
                                    </td>
                                    <td class="cell-actions"></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>