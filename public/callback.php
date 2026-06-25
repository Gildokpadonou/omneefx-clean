<?php
require __DIR__ . '/../src/bootstrap.php';

$ref   = $_GET['ref'] ?? '';
$order = $ref ? order_find_by_ref($ref) : null;
$state = 'error'; // error | paid | pending

if ($order) {
    // Vérification serveur-à-serveur : on interroge FedaPay (source de vérité).
    if ($order['status'] === 'paid') {
        $state = 'paid';
    } elseif (class_exists('\FedaPay\FedaPay') && !empty($order['fedapay_tx_id'])) {
        try {
            $tx = \FedaPay\Transaction::retrieve($order['fedapay_tx_id']);
            if (($tx->status ?? '') === 'approved') {
                $order = order_mark_paid($order);
                $state = 'paid';
            } else {
                $state = 'pending';
            }
        } catch (\Throwable $ex) {
            $state = 'pending';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirmation — omneeFX</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<div class="aurora"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span></div>

<nav class="nav"><div class="wrap">
  <a href="index.php" class="logo" style="text-decoration:none"><span class="mark">FX</span> omnee<b>FX</b></a>
</div></nav>

<div class="page">
  <div class="panel">
  <?php if ($state === 'paid'): ?>
    <div class="alert ok">✓ Paiement confirmé. Merci !</div>
    <h1>Votre bot est prêt</h1>
    <p class="sub">Téléchargez le fichier ci-dessous, puis rejoignez le groupe Telegram pour l'installation et le support. Le lien de téléchargement est personnel et limité dans le temps.</p>

    <div style="margin:24px 0">
      <a class="btn btn-primary dl-btn" href="download.php?token=<?= e($order['download_token']) ?>">
        ⬇ Télécharger le bot (.zip) <span class="arr">→</span>
      </a>
    </div>

    <?php if (!empty($order['invite_link'])): ?>
      <a class="tg" href="<?= e($order['invite_link']) ?>" target="_blank" rel="noopener">✈ Rejoindre le groupe Telegram</a>
      <p class="hint" style="margin-top:10px">Invitation personnelle (usage unique). Identifiant fourni : <b>@<?= e($order['telegram']) ?></b></p>
    <?php else: ?>
      <div class="alert warn">L'invitation Telegram automatique n'est pas configurée. Le support vous ajoutera via l'identifiant <b>@<?= e($order['telegram']) ?></b>.</div>
    <?php endif; ?>

    <p class="hint" style="margin-top:18px">Référence commande : <span class="mono"><?= e($order['ref']) ?></span> — un e-mail de confirmation peut prendre quelques minutes.</p>

  <?php elseif ($state === 'pending'): ?>
    <div class="alert warn">⏳ Paiement en cours de vérification.</div>
    <h1>Un instant…</h1>
    <p class="sub">Si vous venez de payer, la confirmation peut prendre quelques secondes. Actualisez cette page, ou rouvrez le lien reçu. Dès validation, le téléchargement apparaîtra ici.</p>
    <a class="btn btn-ghost" style="margin-top:18px" href="callback.php?ref=<?= e($ref) ?>">Actualiser</a>

  <?php else: ?>
    <div class="alert err">Commande introuvable ou lien invalide.</div>
    <h1>Oups</h1>
    <p class="sub">Nous n'avons pas retrouvé cette commande. Réessayez depuis la page d'achat, ou contactez le support Telegram.</p>
    <a class="btn btn-ghost" style="margin-top:18px" href="index.php">Retour à la page</a>
  <?php endif; ?>

    <a class="back" href="index.php">← Accueil</a>
  </div>
</div>
</body>
</html>
