<?php

const DEPOSIT_TIMEOUT_MIN = 30;
const DEPOSIT_CANCEL_AFTER_MIN = 5;
const MAX_ACTIVE_DEPOSITS = 2;
const DEPOSIT_MIN_USD = 5;

const RAMPEX_PROVIDERS = [
    'stripe'    => 'Card (Stripe)',
    'paypal'    => 'PayPal',
    'coinbase'  => 'Coinbase Pay',
    'cryptocom' => 'Crypto.com',
    'robinhood' => 'Robinhood',
];

function deposits_active_count(int $userId): int {
    return (int) db_value("SELECT COUNT(*) FROM deposits WHERE user_id=? AND status='pending'", [$userId]);
}

function deposit_create(int $userId, float $amount, string $gateway, string $email): array {
    if ($amount < DEPOSIT_MIN_USD) return ['ok' => false, 'error' => 'Minimum deposit is $' . DEPOSIT_MIN_USD];
    if (!array_key_exists($gateway, RAMPEX_PROVIDERS)) return ['ok' => false, 'error' => 'Invalid gateway'];
    if (deposits_active_count($userId) >= MAX_ACTIVE_DEPOSITS) {
        return ['ok' => false, 'error' => 'You can have at most ' . MAX_ACTIVE_DEPOSITS . ' active deposits at a time.'];
    }

    $cfg = $GLOBALS['config']['rampex'];
    $expires = date('Y-m-d H:i:s', time() + DEPOSIT_TIMEOUT_MIN * 60);

    $depositId = db_insert('deposits', [
        'user_id'    => $userId,
        'gateway'    => $gateway,
        'amount_usd' => $amount,
        'status'     => 'pending',
        'expires_at' => $expires,
        'created_at' => date('Y-m-d H:i:s'),
    ]);

    $payload = [
        'amount'         => $amount,
        'currency'       => 'USD',
        'customer_email' => $email,
        'description'    => 'Deposit #' . $depositId,
        'provider'       => $gateway,
    ];
    $r = http_post(
        $cfg['base_url'] . '/api-create-payment-link',
        $payload,
        ['X-API-Key: ' . $cfg['api_key'], 'Content-Type: application/json'],
        15
    );
    $j = $r['json'] ?? null;
    if (!$j || empty($j['success'])) {
        db_query("UPDATE deposits SET status='failed', payload=? WHERE id=?", [is_string($r['body']) ? $r['body'] : json_encode($r), $depositId]);
        audit_log('deposit_create_failed', 'Rampex create failed', ['raw' => $r['body'] ?? null], $userId);
        return ['ok' => false, 'error' => 'Payment gateway unavailable. Please try another method.'];
    }
    db_update('deposits', [
        'link_id'     => $j['data']['link_id'] ?? null,
        'payment_url' => $j['data']['redirect_url'] ?? ($j['data']['payment_url'] ?? null),
        'payload'     => json_encode($j['data']),
    ], ['id' => $depositId]);

    audit_log('deposit_created', "Deposit #$depositId created", ['gw' => $gateway, 'amt' => $amount], $userId);
    tg_send_alert('user_deposit', "User #$userId created deposit #$depositId of \$$amount via $gateway");

    return ['ok' => true, 'deposit_id' => $depositId, 'payment_url' => $j['data']['redirect_url'] ?? $j['data']['payment_url']];
}

function deposit_cancel(int $userId, int $depositId): array {
    $d = db_one('SELECT * FROM deposits WHERE id=? AND user_id=?', [$depositId, $userId]);
    if (!$d) return ['ok' => false, 'error' => 'Deposit not found'];
    if ($d['status'] !== 'pending') return ['ok' => false, 'error' => 'Cannot cancel'];
    if (strtotime($d['created_at']) + DEPOSIT_CANCEL_AFTER_MIN * 60 > time()) {
        return ['ok' => false, 'error' => 'You can cancel after 5 minutes from creation'];
    }
    db_query("UPDATE deposits SET status='cancelled' WHERE id=? AND status='pending'", [$depositId]);
    audit_log('deposit_cancelled', "Deposit #$depositId cancelled by user", [], $userId);
    return ['ok' => true];
}

function deposit_complete(int $depositId, float $amount): bool {
    $d = db_one('SELECT * FROM deposits WHERE id=? FOR UPDATE', [$depositId]);
    if (!$d || $d['status'] !== 'pending') return false;

    db()->beginTransaction();
    try {
        db_query("UPDATE deposits SET status='completed', completed_at=NOW() WHERE id=? AND status='pending'", [$depositId]);
        db_query("UPDATE users SET balance = balance + ?, total_deposit = total_deposit + ? WHERE id=?", [$amount, $amount, $d['user_id']]);
        db()->commit();
    } catch (Throwable $e) {
        db()->rollBack();
        audit_log('deposit_complete_failed', $e->getMessage(), ['dep' => $depositId]);
        return false;
    }
    audit_log('deposit_completed', "Deposit #$depositId completed", ['amt' => $amount], $d['user_id']);
    tg_send_alert('user_deposit', "Deposit #$depositId of \$$amount completed for user #{$d['user_id']}");
    return true;
}
