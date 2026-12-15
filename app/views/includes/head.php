<?php
require_once __DIR__ . '/../../lang/translations.php';

// Initialise la langue avant tout appel à t(), afin que toutes les vues
// et la navbar utilisent la même langue pendant la requête.
if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    throw new \RuntimeException('Impossible de démarrer la session.');
}
$current_lang = $_SESSION['user']['language'] ?? 'fr';
$current_lang = in_array($current_lang, ['fr', 'en'], true) ? $current_lang : 'fr';
$GLOBALS['current_lang'] = $current_lang;

$pageTitle = $pageTitle ?? 'Car-ing';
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
<!-- #region -->
