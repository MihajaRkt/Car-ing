<?php
$pageTitle = $pageTitle ?? 'Car-ing Admin';
$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$appAssetBaseUrl = defined('ASSET_BASE_URL') ? ASSET_BASE_URL : $appBaseUrl;
$appCspNonce = (string) \Flight::get('csp_nonce');
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $escape($pageTitle) ?> | Car-ing</title>
<link rel="stylesheet" href="<?= $escape($appAssetBaseUrl) ?>bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= $escape($appAssetBaseUrl) ?>css/car-ing.css">
<nav class="car-navbar" aria-label="Navigation administrateur">
    <div class="car-navbar__inner">
        <a class="car-brand" href="/admin" aria-label="Car-ing, administration">
            <img class="car-brand__image" src="<?= $escape($appAssetBaseUrl) ?>images/car-ing.svg" alt="">
            <span>Car-ing Admin</span>
        </a>
        <div class="car-navbar__links">
            <a href="/admin">Tableau de bord</a>
            <a href="/admin/users">Utilisateurs</a>
            <a href="/admin/types-entretien">Types d'entretien</a>
            <a href="/admin/journal">Journal</a>
            <a class="car-navbar__action" href="/logout">Déconnexion</a>
        </div>
    </div>
</nav>