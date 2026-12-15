<?php
require_once __DIR__ . '/../../lang/translations.php';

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
<nav class="car-navbar" aria-label="<?= t('navigation_administrateur') ?>">
    <div class="car-navbar__inner">
        <a class="car-brand" href="/admin" aria-label="<?= t('car_ing_administration') ?>">
            <img class="car-brand__image" src="<?= $escape($appAssetBaseUrl) ?>images/car-ing.svg" alt="">
            <span>Car-ing Admin</span>
        </a>
        <div class="car-navbar__links">
            <a href="/admin"><?= t('tableau_de_bord') ?></a>
            <a href="/admin/users"><?= t('utilisateurs') ?></a>
            <a href="/admin/types-entretien"><?= t('types_entretien') ?></a>
            <a href="/admin/journal"><?= t('journal') ?></a>
            <a class="car-navbar__action" href="/logout"><?= t('deconnexion') ?></a>
        </div>
    </div>
</nav>