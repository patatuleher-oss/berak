<?php
declare(strict_types=1);

if (defined('OTPV_BOOTSTRAPPED')) return;
define('OTPV_BOOTSTRAPPED', true);

define('ROOT_PATH', dirname(__DIR__));
define('LIB_PATH', ROOT_PATH . '/lib');
define('VIEW_PATH', ROOT_PATH . '/views');
define('PROVIDERS_PATH', ROOT_PATH . '/providers');

if (!file_exists(ROOT_PATH . '/config.php')) {
    if (file_exists(ROOT_PATH . '/config.example.php')) {
        @copy(ROOT_PATH . '/config.example.php', ROOT_PATH . '/config.php');
    }
}

$config = require ROOT_PATH . '/config.php';
$GLOBALS['config'] = $config;

date_default_timezone_set($config['app']['timezone'] ?? 'UTC');
mb_internal_encoding('UTF-8');

ini_set('display_errors', $config['app']['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT_PATH . '/storage/error.log');
error_reporting($config['app']['debug'] ? E_ALL : (E_ALL & ~E_NOTICE & ~E_DEPRECATED));

if (!is_dir(ROOT_PATH . '/storage')) @mkdir(ROOT_PATH . '/storage', 0775, true);
if (!is_dir(ROOT_PATH . '/storage/cache')) @mkdir(ROOT_PATH . '/storage/cache', 0775, true);
if (!is_dir(ROOT_PATH . '/storage/sessions')) @mkdir(ROOT_PATH . '/storage/sessions', 0775, true);

require LIB_PATH . '/db.php';
require LIB_PATH . '/cache.php';
require LIB_PATH . '/helpers.php';
require LIB_PATH . '/csrf.php';
require LIB_PATH . '/session.php';
require LIB_PATH . '/auth.php';
require LIB_PATH . '/audit.php';
require LIB_PATH . '/rate_limit.php';
require LIB_PATH . '/seo.php';
require LIB_PATH . '/settings.php';
require LIB_PATH . '/mailer.php';
require LIB_PATH . '/telegram.php';

session_start_secure();
