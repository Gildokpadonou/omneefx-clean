<?php
// src/telegram.php — génère un lien d'invitation à usage unique vers le groupe support.
// Prérequis : le bot doit être ADMIN du groupe, avec le droit "inviter via lien".

function tg_create_single_use_invite(): ?string {
    $token  = env('TELEGRAM_BOT_TOKEN', '');
    $chatId = env('TELEGRAM_GROUP_CHAT_ID', '');
    if (!$token || !$chatId) return null;

    $url = "https://api.telegram.org/bot{$token}/createChatInviteLink";
    $payload = [
        'chat_id'      => $chatId,
        'member_limit' => 1,                       // un seul acheteur par lien
        'expire_date'  => time() + 7 * 24 * 3600,  // valable 7 jours
        'name'         => 'omneeFX-' . substr(bin2hex(random_bytes(3)), 0, 6),
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($payload),
        CURLOPT_TIMEOUT        => 12,
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code !== 200 || !$res) return null;
    $data = json_decode($res, true);
    if (empty($data['ok']) || empty($data['result']['invite_link'])) return null;

    return $data['result']['invite_link'];
}
