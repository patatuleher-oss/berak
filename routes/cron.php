<?php

require_once LIB_PATH . '/orders.php';
require_once LIB_PATH . '/inventory.php';

$token = $_GET['token'] ?? '';
if ($token !== ($GLOBALS['config']['install_token'] ?? '')) {
    http_response_code(403); echo 'forbidden'; exit;
}
header('Content-Type: text/plain');

$action = preg_replace('~^/cron/~', '', $path);

if ($action === 'orders') {
    $expired = db()->exec("UPDATE orders SET status='expired' WHERE status='waiting' AND expires_at < NOW()");
    echo "Expired orders: $expired\n";
    $waiting = db_all("SELECT id FROM orders WHERE status='waiting' ORDER BY id DESC LIMIT 200");
    foreach ($waiting as $o) {
        try { order_check_and_update((int) $o['id']); } catch (Throwable $e) { echo "Err {$o['id']}: " . $e->getMessage() . "\n"; }
    }
    echo "Polled " . count($waiting) . " waiting orders\n";
    exit;
}

if ($action === 'deposits') {
    $exp = db()->exec("UPDATE deposits SET status='expired' WHERE status='pending' AND expires_at < NOW()");
    echo "Expired deposits: $exp\n";
    exit;
}

if ($action === 'sync-inventory') {
    require_once PROVIDERS_PATH . '/registry.php';
    $code = $_GET['provider'] ?? '';
    if ($code === '') { echo "Pass ?provider=otpcepat (or 'all')\n"; exit; }
    if ($code === 'all') {
        foreach (provider_all_enabled() as $p) {
            echo "[" . $p['code'] . "] ";
            $a = provider_load($p['code']);
            if (!$a) { echo "skip (no adapter)\n"; continue; }
            try {
                $r = $a->syncInventory(300);
                db_query('UPDATE providers SET last_sync_at=NOW() WHERE code=?', [$p['code']]);
                echo json_encode($r) . "\n";
            } catch (Throwable $e) { echo "ERR " . $e->getMessage() . "\n"; }
        }
        exit;
    }
    $a = provider_load($code);
    if (!$a) { echo "no such provider\n"; exit; }
    try {
        $r = $a->syncInventory(300);
        db_query('UPDATE providers SET last_sync_at=NOW() WHERE code=?', [$code]);
        echo json_encode($r) . "\n";
    } catch (Throwable $e) { echo "ERR " . $e->getMessage() . "\n"; }
    exit;
}

if ($action === 'balances') {
    require_once PROVIDERS_PATH . '/registry.php';
    foreach (provider_all_enabled() as $p) {
        $a = provider_load($p['code']);
        if (!$a) continue;
        try {
            $bal = $a->getBalance();
            db_query('UPDATE providers SET last_balance=?, last_balance_at=NOW() WHERE code=?', [$bal, $p['code']]);
            $alertAt = (float) (setting('balance_alert_threshold_usd') ?: 0);
            if ($alertAt > 0 && $bal !== null && $bal < $alertAt) {
                tg_send_alert('low_balance', "Provider " . $p['code'] . " balance is low: $" . number_format((float)$bal, 2));
            }
            echo $p['code'] . ': ' . ($bal ?? 'null') . "\n";
        } catch (Throwable $e) {
            echo $p['code'] . ': ERR ' . $e->getMessage() . "\n";
        }
    }
    exit;
}

echo "Unknown action\n";
