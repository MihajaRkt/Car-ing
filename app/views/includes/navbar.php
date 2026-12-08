<?php

if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    throw new \RuntimeException('Impossible de démarrer la session.');
}

$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$user = $_SESSION['user'] ?? null;
$role = is_array($user) ? strtolower((string) ($user['role'] ?? '')) : '';
$isAuthenticated = is_array($user);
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
                    <a href="<?= $escape($appBaseUrl) ?>vehicules">Mes véhicules</a>
                <?php endif; ?>
                <?php if (in_array($role, ['client', 'gestionnaire', 'admin'], true)): ?>
                    <a href="<?= $escape($appBaseUrl) ?>entretiens">Entretiens</a>
                <?php endif; ?>
                <a class="car-navbar" href="<?= $escape($appBaseUrl) ?>profile">Profil</a>
                <a class="car-navbar__action" href="<?= $escape($appBaseUrl) ?>logout" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">Déconnexion</a>
            <?php else: ?>
                <a href="<?= $escape($appBaseUrl) ?>login">Connexion</a>
                <a class="car-navbar__action" href="<?= $escape($appBaseUrl) ?>register">Créer un compte</a>
            <?php endif; ?>
        </div>
    </div>
</nav>