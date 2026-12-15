<?php
require_once __DIR__ . '/../../lang/translations.php';

if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    throw new \RuntimeException('Impossible de démarrer la session.');
}

$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$appAssetBaseUrl = $appAssetBaseUrl ?? $appBaseUrl;
$user = $_SESSION['user'] ?? null;
$role = is_array($user) ? strtolower((string) ($user['role'] ?? '')) : '';
$isAuthenticated = is_array($user);
$current_lang = $_SESSION['user']['language'] ?? ($GLOBALS['current_lang'] ?? 'fr');
$current_lang = in_array($current_lang, ['fr', 'en'], true) ? $current_lang : 'fr';
$GLOBALS['current_lang'] = $current_lang;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<nav class="car-navbar" aria-label="<?= t('navigation_principale') ?>">
    <div class="car-navbar__inner">
        <a class="car-brand" href="<?= $escape($appBaseUrl) ?>" aria-label="<?= t('car_ing_accueil') ?>">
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
                    <a href="<?= $escape($appBaseUrl) ?>services"><?= t('services_disponibles') ?></a>
                <?php endif; ?>
                <a href="<?= $escape($appBaseUrl) ?>profile"><?= t('profil') ?></a>
            <a class="car-navbar__action" href="<?= $escape($appBaseUrl) ?>logout" onclick="return confirm('<?= $escape(t('confirmer_deconnexion')) ?>');"><?= t('deconnexion') ?></a>
            <?php else: ?>
                <a href="<?= $escape($appBaseUrl) ?>login"><?= t('connexion') ?></a>
                <a class="car-navbar__action" href="<?= $escape($appBaseUrl) ?>register"><?= t('creer_compte') ?></a>
            <?php endif; ?>
            <!-- Language switcher -->
            <div class="ms-3 d-flex align-items-center gap-2">
                <select id="language-switcher" class="form-select form-select-sm" style="width: auto;">
                    <option value="fr" <?= $current_lang === 'fr' ? 'selected' : '' ?>><?= t('francais') ?></option>
                    <option value="en" <?= $current_lang === 'en' ? 'selected' : '' ?>><?= t('anglais') ?></option>
                </select>
            </div>
        </div>
    </div>
</nav>

<script nonce="<?= $escape($appCspNonce ?? (string) \Flight::get('csp_nonce')) ?>">
document.getElementById('language-switcher').addEventListener('change', function() {
    const lang = this.value;
    fetch('<?= $escape($appBaseUrl) ?>profile/language', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'language=' + encodeURIComponent(lang)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Language update failed');
        }
        window.location.reload();
    })
    .catch(err => console.error('Language switch failed:', err));
});
</script>
