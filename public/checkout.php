<?php
require __DIR__ . '/../src/bootstrap.php';

$priceLabel = env('PRICE_LABEL', '499 $');
$priceXof   = (int) env('PRICE_XOF', 0);
$errors = [];
$old = ['name' => '', 'email' => '', 'telegram' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']     = trim($_POST['name'] ?? '');
    $old['email']    = trim($_POST['email'] ?? '');
    $old['telegram'] = trim($_POST['telegram'] ?? '');
    $consent         = isset($_POST['consent']);

    if (!csrf_check($_POST['csrf'] ?? null))        $errors[] = "Session expirée, merci de réessayer.";
    if ($old['name'] === '')                        $errors[] = "Le nom est requis.";
    if (!valid_email($old['email']))                $errors[] = "Adresse e-mail invalide.";
    if (normalize_telegram($old['telegram']) === '')$errors[] = "Identifiant Telegram invalide (ex : @monpseudo).";
    if (!$consent)                                  $errors[] = "Vous devez accepter l'avertissement sur le risque et la politique sans remboursement.";
    if ($priceXof <= 0)                             $errors[] = "Configuration du prix manquante (PRICE_XOF).";
    if (!class_exists('\FedaPay\FedaPay'))          $errors[] = "SDK FedaPay non installé (lancez : composer install).";

    if (!$errors) {
        try {
            $ref   = random_ref();
            $order = order_create([
                'ref'      => $ref,
                'name'     => $old['name'],
                'email'    => $old['email'],
                'telegram' => normalize_telegram($old['telegram']),
                'amount'   => $priceXof,
                'currency' => 'XOF',
            ]);

            $names = preg_split('/\s+/', $old['name'], 2);
            $transaction = \FedaPay\Transaction::create([
                'description'  => env('PRODUCT_DESC', 'omneeFX - Expert Advisor MT5'),
                'amount'       => $priceXof,
                'currency'     => ['iso' => 'XOF'],
                'callback_url' => base_url('callback.php') . '?ref=' . urlencode($ref),
                'customer'     => [
                    'firstname' => $names[0] ?? $old['name'],
                    'lastname'  => $names[1] ?? '',
                    'email'     => $old['email'],
                ],
            ]);

            order_set_tx($ref, (string) $transaction->id);
            $token = $transaction->generateToken();
            redirect($token->url); // page de paiement sécurisée FedaPay
        } catch (\Throwable $ex) {
            $errors[] = "Erreur lors de l'initialisation du paiement : " . $ex->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Commander le bot — omneeFX</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<div class="aurora"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span></div>

<nav class="nav"><div class="wrap">
  <a href="index.php" class="logo" style="text-decoration:none"><span class="mark">FX</span> omnee<b>FX</b></a>
  <a href="index.php" class="nav-links" style="color:var(--muted);text-decoration:none">← Retour</a>
</div></nav>

<div class="page">
  <div class="panel">
    <h1>Finaliser la commande</h1>
    <p class="sub">Paiement Mobile Money (MTN, Moov) ou carte bancaire via FedaPay. Le bot devient téléchargeable juste après confirmation du paiement.</p>

    <div class="summary">
      <span class="lab">Bot de trading — Expert Advisor MT5</span>
      <span class="val"><?= e($priceLabel) ?></span>
    </div>

    <?php if ($errors): ?>
      <div class="alert err">
        <?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="checkout.php" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

      <div class="field">
        <label for="name">Nom complet</label>
        <input id="name" name="name" type="text" value="<?= e($old['name']) ?>" required>
      </div>

      <div class="field">
        <label for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" value="<?= e($old['email']) ?>" required>
        <div class="hint">Pour le reçu et l'accès au téléchargement.</div>
      </div>

      <div class="field">
        <label for="telegram">Identifiant Telegram</label>
        <input id="telegram" name="telegram" type="text" placeholder="@monpseudo" value="<?= e($old['telegram']) ?>" required>
        <div class="hint">Pour vous reconnaître et vous envoyer l'invitation au groupe support.</div>
      </div>

      <label class="consent">
        <input type="checkbox" name="consent" value="1">
        <span>J'ai lu l'avertissement sur le risque (perte possible du capital) et j'accepte que ce produit numérique soit <b>sans remboursement</b> après téléchargement.</span>
      </label>

      <button type="submit" class="btn btn-primary dl-btn">Payer <?= e($priceLabel) ?> <span class="arr">→</span></button>
    </form>

    <a class="back" href="index.php">← Revenir à la page</a>
  </div>
</div>
</body>
</html>
