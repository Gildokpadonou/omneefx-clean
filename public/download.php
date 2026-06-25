<?php
// public/download.php — téléchargement protégé. Le .zip n'est JAMAIS exposé en URL directe.

require __DIR__ . '/../src/bootstrap.php';

function deny(int $code, string $msg): void {
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    exit($msg);
}

$token = $_GET['token'] ?? '';
if ($token === '') deny(400, "Lien invalide.");

$order = order_find_by_token($token);
if (!$order)                              deny(404, "Lien introuvable.");
if ($order['status'] !== 'paid')          deny(403, "Paiement non confirmé.");
if (time() > (int) $order['token_expires_at']) deny(410, "Lien expiré. Contactez le support Telegram.");

$max = (int) env('DOWNLOAD_MAX', 5);
if ((int) $order['downloads'] >= $max)    deny(429, "Nombre de téléchargements atteint. Contactez le support.");

$file = env('BOT_ZIP_PATH', dirname(__DIR__) . '/storage/bots/bot.zip');
if (!is_file($file))                      deny(404, "Fichier indisponible. Contactez le support.");

order_increment_download((int) $order['id']);

$downloadName = env('BOT_DOWNLOAD_NAME', 'omneeFX-bot.zip');

// En-têtes de téléchargement
if (ob_get_level()) ob_end_clean();
header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($downloadName) . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate, no-store, no-cache, private');
header('Pragma: no-cache');
header('Content-Length: ' . filesize($file));

readfile($file);
exit;
