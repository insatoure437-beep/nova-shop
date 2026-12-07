<?php
declare(strict_types=1);

$baseUrl = getenv('APP_BASE_URL');
$dbHost = getenv('DB_HOST');
$dbPort = getenv('DB_PORT');
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');

return [
    'app_name' => 'NOVA SHOP',
    'base_url' => $baseUrl !== false ? rtrim((string) $baseUrl, '/') : '',
    'currency' => 'FCFA',
    'debug' => getenv('APP_DEBUG') === '1',

    'db' => [
        'host' => $dbHost !== false ? (string) $dbHost : '127.0.0.1',
        'port' => $dbPort !== false ? (string) $dbPort : '3306',
        'name' => $dbName !== false ? (string) $dbName : 'nova_shop',
        'user' => $dbUser !== false ? (string) $dbUser : 'root',
        'password' => $dbPass !== false ? (string) $dbPass : '',
    ],
];