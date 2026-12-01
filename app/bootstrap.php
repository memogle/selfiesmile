<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);

$configFile = ROOT . '/config.php';
if (!is_file($configFile)) {
    if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'install.php') {
        header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\') . '/install.php');
        exit;
    }
    $CONFIG = [];
} else {
    $CONFIG = require $configFile;
}

date_default_timezone_set($CONFIG['timezone'] ?? 'Europe/Istanbul');
if (!empty($CONFIG['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

require ROOT . '/vendor/autoload.php';
require APP . '/db.php';
require APP . '/helpers.php';
require APP . '/schema.php';
require APP . '/content.php';
require APP . '/ai.php';
require APP . '/translator.php';
