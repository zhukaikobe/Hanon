<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Shanghai');
error_reporting(E_ALL);
ini_set('display_errors', '0');

$configFile = __DIR__ . '/../config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('站点尚未配置：请把 config/config.example.php 复制为 config/config.php，并填写数据库账号与站点信息。');
}
$appConfig = require $configFile;
define('BASE_URL', rtrim((string) $appConfig['base_url'], '/') . '/');
define('APP_ROOT', dirname(__DIR__));

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Repository.php';
require_once __DIR__ . '/Crud.php';

try {
    Database::init($appConfig);
} catch (Throwable $error) {
    define('DB_ERROR', $error->getMessage());
}
