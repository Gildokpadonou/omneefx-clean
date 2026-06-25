# omneeFX — Page de vente + Checkout FedaPay + Livraison du bot

Application PHP autonome (sans framework) : page d'accueil, paiement FedaPay
(Mobile Money + carte), webhook signé, et téléchargement sécurisé du `.zip`
une fois le paiement validé. Pensée pour un hébergement mutualisé (OVH, etc.).

## Arborescence

```
omneefx/
├── public/                 ← RACINE WEB (à pointer comme document root)
│   ├── index.php           page de vente
│   ├── checkout.php        formulaire + création de la transaction FedaPay
│   ├── callback.php        retour après paiement : vérifie + affiche le téléchargement
│   ├── webhook.php         notification serveur-à-serveur FedaPay (source de vérité)
│   ├── download.php        téléchargement protégé du .zip
│   └── assets/styles.css
├── src/                    bootstrap, db (SQLite), helpers, telegram
├── storage/                base SQLite + dossier du bot (HORS web idéalement)
│   └── bots/               ← déposez ici bot.zip
├── .env.example
└── composer.json
```

## Installation

1. **Dépendances**
   ```bash
   composer install
   ```
2. **Configuration** : copiez `.env.example` en `.env` et remplissez les valeurs
   (clés FedaPay, prix en XOF, chemin du zip, Telegram).
   ```bash
   cp .env.example .env
   ```
3. **Racine web** : configurez le document root du domaine sur le dossier `public/`.
   Ainsi `src/`, `storage/`, `vendor/` et `.env` restent inaccessibles depuis le web.
   *(Si l'hébergeur ne le permet pas, le `.htaccess` racine fourni bloque déjà ces dossiers.)*
4. **Le bot** : déposez le fichier dans `storage/bots/bot.zip` (ou ajustez `BOT_ZIP_PATH`).
   À garder hors du dossier `public/`.
5. **Webhook FedaPay** : dans le dashboard FedaPay, ajoutez un webhook pointant vers
   `https://votredomaine.com/webhook.php`, puis copiez sa clé secrète dans
   `FEDAPAY_WEBHOOK_SECRET`.

## Flux de paiement

1. `checkout.php` crée une transaction FedaPay et redirige le client vers la page de
   paiement sécurisée (MoMo / carte).
2. Après paiement, FedaPay renvoie le client sur `callback.php?ref=...`, qui **revérifie
   la transaction côté serveur** (`Transaction::retrieve`) avant d'autoriser le
   téléchargement.
3. En parallèle, `webhook.php` reçoit l'événement `transaction.approved` (signé) et
   marque la commande payée de façon fiable, même si le client ferme son navigateur.
4. Le téléchargement passe par `download.php?token=...` : jeton unique, expirable,
   nombre de téléchargements limité. Le `.zip` est streamé depuis le disque, jamais
   exposé en URL directe.
5. Une invitation Telegram à usage unique est générée (si le bot Telegram est configuré).

## Points de sécurité

- Le `.zip` est servi par `download.php` (jeton + expiration + quota), jamais en lien direct.
- `webhook.php` vérifie la **signature** `X-FEDAPAY-SIGNATURE`.
- `callback.php` ne fait pas confiance au navigateur : il réinterroge FedaPay.
- CSRF sur le formulaire de commande ; `order_mark_paid` est idempotent (callback + webhook).

## À FAIRE / à fournir

- **Prix XOF** : FedaPay encaisse en FCFA (XOF). Convertissez le prix en $ → `PRICE_XOF`.
- **Le fichier `bot.zip`** (tu me l'enverras).
- **Données du signal MT5** : lien + période, gain total, drawdown max, nombre de trades
  (placeholders `[à remplir]` dans `index.php`).
- **Compte Exness** : type exact + capital minimum conseillé.
- **Telegram** : token du bot + `chat_id` du groupe (bot admin), sinon lien d'invitation de secours.

## Tester en local (optionnel)

```bash
php -S localhost:8000 -t public
```
Pour les webhooks en local, exposez le port avec un tunnel (ngrok) et déclarez l'URL HTTPS
dans le dashboard FedaPay (mode sandbox).
