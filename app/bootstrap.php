<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

$config = require APP_ROOT . '/app/config.php';
$GLOBALS['config'] = $config;

date_default_timezone_set('Africa/Dakar');
error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');

ob_start();

require_once APP_ROOT . '/app/core/helpers.php';
require_once APP_ROOT . '/app/core/Database.php';

$basePath = parse_url(app_base_url(), PHP_URL_PATH);
$cookiePath = is_string($basePath) && $basePath !== ''
    ? rtrim($basePath, '/') . '/'
    : '/';

$baseScheme = parse_url(app_base_url(), PHP_URL_SCHEME);
$secureCookie = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || $baseScheme === 'https'
);

session_name('nova_shop_session');
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => $cookiePath,
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once APP_ROOT . '/app/repositories/ProductRepository.php';
require_once APP_ROOT . '/app/repositories/OrderRepository.php';
require_once APP_ROOT . '/app/services/CartService.php';

require_once APP_ROOT . '/app/controllers/StoreController.php';
require_once APP_ROOT . '/app/controllers/AuthController.php';
require_once APP_ROOT . '/app/controllers/CartController.php';
require_once APP_ROOT . '/app/controllers/CheckoutController.php';
require_once APP_ROOT . '/app/controllers/AdminController.php';

try {
    $pdo = Database::connect($config['db']);
    $GLOBALS['pdo'] = $pdo;
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);

    $message = $config['debug']
        ? h($exception->getMessage())
        : 'Vérifiez la configuration de la base de données.';

    exit('NOVA SHOP ne peut pas se connecter à MySQL. ' . $message);
}