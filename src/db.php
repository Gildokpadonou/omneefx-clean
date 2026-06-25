<?php
// src/db.php — SQLite (PDO) + opérations commandes

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $path = env('DB_PATH', dirname(__DIR__) . '/storage/app.sqlite');
    $dir  = dirname($path);
    if (!is_dir($dir)) @mkdir($dir, 0775, true);

    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id               INTEGER PRIMARY KEY AUTOINCREMENT,
            ref              TEXT UNIQUE NOT NULL,
            name             TEXT,
            email            TEXT,
            telegram         TEXT,
            amount           INTEGER,
            currency         TEXT DEFAULT 'XOF',
            fedapay_tx_id    TEXT,
            status           TEXT DEFAULT 'pending',   -- pending | paid | failed
            download_token   TEXT,
            token_expires_at INTEGER,
            downloads        INTEGER DEFAULT 0,
            invite_link      TEXT,
            created_at       INTEGER,
            paid_at          INTEGER
        )
    ");
    return $pdo;
}

function order_create(array $d): array {
    $stmt = db()->prepare("
        INSERT INTO orders (ref,name,email,telegram,amount,currency,status,created_at)
        VALUES (:ref,:name,:email,:telegram,:amount,:currency,'pending',:created_at)
    ");
    $stmt->execute([
        ':ref'      => $d['ref'],
        ':name'     => $d['name'],
        ':email'    => $d['email'],
        ':telegram' => $d['telegram'],
        ':amount'   => $d['amount'],
        ':currency' => $d['currency'] ?? 'XOF',
        ':created_at' => time(),
    ]);
    return order_find_by_ref($d['ref']);
}

function order_find_by_ref(string $ref): ?array {
    $stmt = db()->prepare("SELECT * FROM orders WHERE ref = ?");
    $stmt->execute([$ref]);
    return $stmt->fetch() ?: null;
}

function order_find_by_tx(string $txId): ?array {
    $stmt = db()->prepare("SELECT * FROM orders WHERE fedapay_tx_id = ?");
    $stmt->execute([$txId]);
    return $stmt->fetch() ?: null;
}

function order_find_by_token(string $token): ?array {
    $stmt = db()->prepare("SELECT * FROM orders WHERE download_token = ?");
    $stmt->execute([$token]);
    return $stmt->fetch() ?: null;
}

function order_set_tx(string $ref, string $txId): void {
    $stmt = db()->prepare("UPDATE orders SET fedapay_tx_id = ? WHERE ref = ?");
    $stmt->execute([$txId, $ref]);
}

/* Marque une commande payée. Idempotent : ne génère le jeton et l'invitation
   qu'une seule fois, même si appelé par le callback ET le webhook. */
function order_mark_paid(array $order): array {
    if ($order['status'] === 'paid' && !empty($order['download_token'])) {
        return $order; // déjà traité
    }
    $ttlHours = (int) env('DOWNLOAD_TTL_HOURS', 168);
    $token    = $order['download_token'] ?: random_token();
    $expires  = $order['token_expires_at'] ?: (time() + $ttlHours * 3600);

    // Invitation Telegram à usage unique (si configuré)
    $invite = $order['invite_link'];
    if (empty($invite)) {
        $invite = tg_create_single_use_invite() ?: env('TELEGRAM_GROUP_FALLBACK', '');
    }

    $stmt = db()->prepare("
        UPDATE orders
        SET status='paid', paid_at=:paid_at, download_token=:token,
            token_expires_at=:exp, invite_link=:invite
        WHERE id=:id
    ");
    $stmt->execute([
        ':paid_at' => time(),
        ':token'   => $token,
        ':exp'     => $expires,
        ':invite'  => $invite,
        ':id'      => $order['id'],
    ]);
    return order_find_by_ref($order['ref']);
}

function order_increment_download(int $id): void {
    db()->prepare("UPDATE orders SET downloads = downloads + 1 WHERE id = ?")->execute([$id]);
}
