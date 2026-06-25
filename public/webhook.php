<?php
// public/webhook.php — notification serveur-à-serveur de FedaPay (source de vérité fiable).
// À déclarer dans le dashboard FedaPay : URL = https://votredomaine.com/webhook.php

require __DIR__ . '/../src/bootstrap.php';

$endpointSecret = (string) env('FEDAPAY_WEBHOOK_SECRET', '');
$payload   = @file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_X_FEDAPAY_SIGNATURE'] ?? '';

if (!class_exists('\FedaPay\Webhook')) {
    http_response_code(500);
    exit('SDK FedaPay manquant');
}

try {
    $event = \FedaPay\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
} catch (\UnexpectedValueException $e) {
    http_response_code(400); exit('Payload invalide');
} catch (\FedaPay\Error\SignatureVerification $e) {
    http_response_code(400); exit('Signature invalide');
} catch (\Throwable $e) {
    http_response_code(400); exit('Erreur webhook');
}

switch ($event->name) {
    case 'transaction.approved':
        // Récupère l'ID de la transaction approuvée
        $txId = null;
        if (isset($event->entity) && isset($event->entity->id)) {
            $txId = (string) $event->entity->id;
        } else {
            $data = json_decode($payload, true);
            $txId = $data['entity']['id'] ?? null;
        }
        if ($txId) {
            $order = order_find_by_tx((string) $txId);
            if ($order && $order['status'] !== 'paid') {
                order_mark_paid($order); // idempotent
            }
        }
        http_response_code(200);
        exit('ok');

    case 'transaction.created':
    case 'transaction.canceled':
    default:
        http_response_code(200);
        exit('ignored');
}
