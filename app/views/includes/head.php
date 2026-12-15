<?php
require_once __DIR__ . '/../../lang/translations.php';

$pageTitle = $pageTitle ?? 'Car-ing';
$appBaseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/') . '/';
$appAssetBaseUrl = defined('ASSET_BASE_URL') ? ASSET_BASE_URL : $appBaseUrl;
$appCspNonce = (string) \Flight::get('csp_nonce');
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Set current language from session or default to French
$current_lang = 'fr';
if (session_status() === PHP_SESSION_ACTIVE || session_start()) {
    $current_lang = $_SESSION['user']['language'] ?? 'fr';
}
$GLOBALS['current_lang'] = $current_lang;
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $escape($pageTitle) ?> | Car-ing</title>
<link rel="stylesheet" href="<?= $escape($appAssetBaseUrl) ?>bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= $escape($appAssetBaseUrl) ?>css/car-ing.css">
