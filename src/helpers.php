<?php
// src/helpers.php — utilitaires sans dépendance

function env(string $key, $default = null) {
    $v = getenv($key);
    if ($v === false || $v === '') return $default;
    return $v;
}

function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string {
    $base = rtrim((string)env('APP_BASE_URL', ''), '/');
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function random_ref(): string {
    return 'OFX-' . strtoupper(bin2hex(random_bytes(4)));
}

function random_token(): string {
    return bin2hex(random_bytes(24)); // 48 hex chars
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool {
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function valid_email(string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

/* Normalise un identifiant Telegram : @nom -> nom, garde [a-zA-Z0-9_] */
function normalize_telegram(string $h): string {
    $h = trim($h);
    $h = ltrim($h, '@');
    $h = preg_replace('/[^a-zA-Z0-9_]/', '', $h);
    return $h;
}
