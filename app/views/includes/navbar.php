<?php
require_once __DIR__ . '/../../lang/translations.php';

if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    throw new \RuntimeException('Impossible de démarrer la session.');
}

$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$user = $_SESSION['user'] ?? null;
$role = is_array($user) ? strtolower((string) ($user['role'] ?? '')) : '';
$isAuthenticated = is_array($user);
$current_lang = $GLOBALS['current_lang'] ?? 'fr';
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<nav class="car-navbar" aria-label="Navigation principale">
    <div class="car-navbar__inner">
        <a class="car-brand" href="<?= $escape($appBaseUrl) ?>" aria-label="Car-ing, accueil">
            <img class="car-brand__image" src="<?= $escape($appAssetBaseUrl) ?>images/car-ing.svg" alt="">
            <span>Car-ing</span>
        </a>
        <div class="car-navbar__links">
            <?php if ($isAuthenticated): ?>
                <?php if ($role === 'client'): ?>
                    <a href="<?= $escape($appBaseUrl) ?>vehicules"><?= t('mes_vehicules') ?></a>
                <?php endif; ?>
                <?php if (in_array($role, ['client', 'gestionnaire', 'admin'], true)): ?>
                    <a href="<?= $escape($appBaseUrl) ?>entretiens"><?= t('entretiens') ?></a>
                <?php endif; ?>
                <a href="<?= $escape($appBaseUrl) ?>profile"><?= t('profil') ?></a>
                <a class="car-navbar__action" href="<?= $escape($appBaseUrl) ?>logout" onclick="return confirm('<?= t('mot_de_passe_oublie') ?>');">Déconnexion</a>
            <?php else: ?>
                <a href="<?= $escape($appBaseUrl) ?>login"><?= t('connexion') ?></a>
                <a class="car-navbar__action" href="<?= $escape($appBaseUrl) ?>register"><?= t('creer_compte') ?></a>
            <?php endif; ?>
            <!-- Language switcher -->
            <div class="ms-3 d-flex align-items-center gap-2">
                <form method="post" action="<?= $escape($appBaseUrl) ?>profile/language" class="d-inline">
                    <select name="language" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto;">
                        <option value="fr" <?= $current_lang === 'fr' ? 'selected' : '' ?>><?= t('francais') ?></option>
                        <option value="en" <?= $current_lang === 'en' ? 'selected' : '' ?>><?= t('anglais') ?></option>
                    </select>
                </form>
            </div>
        </div>
    </div>
</nav>