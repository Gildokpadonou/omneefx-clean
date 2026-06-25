<?php
// src/bootstrap.php — point d'entrée commun à toutes les pages

$ROOT = dirname(__DIR__);

// 1) Charger le .env (parseur minimal, pas de dépendance)
$envFile = $ROOT . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v);
        if ((str_starts_with($v, '"') && str_ends_with($v, '"')) ||
            (str_starts_with($v, "'") && str_ends_with($v, "'"))) {
            $v = substr($v, 1, -1);
        }
        if ($k !== '') { putenv("$k=$v"); $_ENV[$k] = $v; }
    }
}

// 2) Helpers + DB + Telegram
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/telegram.php';

// 3) Autoload Composer (SDK FedaPay) — lancer `composer install`
$autoload = $ROOT . '/vendor/autoload.php';
if (is_file($autoload)) require_once $autoload;

// 4) Initialiser FedaPay si le SDK est présent
if (class_exists('\FedaPay\FedaPay')) {
    \FedaPay\FedaPay::setApiKey((string) env('FEDAPAY_SECRET_KEY', ''));
    \FedaPay\FedaPay::setEnvironment(env('APP_ENV', 'sandbox') === 'live' ? 'live' : 'sandbox');
}

// 5) Session (CSRF)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
