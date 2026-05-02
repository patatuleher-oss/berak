<?php

require_once PROVIDERS_PATH . '/registry.php';

const ORDER_TIMEOUT_MIN = 20;
const ORDER_CANCEL_AFTER_MIN = 5;
const MAX_ACTIVE_ORDERS = 5;

function orders_active_count(int $userId): int {
    return (int) db_value("SELECT COUNT(*) FROM orders WHERE user_id=? AND status='waiting'", [$userId]);
}

function order_create(int $userId, array $masterRow): array {
    if (orders_active_count($userId) >= MAX_ACTIVE_ORDERS) {
        return ['ok' => false, 'error' => 'You have reached the max ' . MAX_ACTIVE_ORDERS . ' active orders. Please complete or cancel one first.'];
    }
    $user = db_one('SELECT * FROM users WHERE id=? FOR UPDATE', [$userId]);
    if (!$user) return ['ok' => false, 'error' => 'User not found'];
    $price = (float) $masterRow['price_usd'];
    if ((float) $user['balance'] < $price) {
        return ['ok' => false, 'error' => 'Insufficient balance. Please top up.'];
    }
    if ((int) $masterRow['stock'] <= 0) {
        return ['ok' => false, 'error' => 'Out of stock for this provider'];
    }

    $adapter = provider_load($masterRow['provider_code']);
    if (!$adapter) {
        audit_log('order_failed', 'Provider not found', ['provider' => $masterRow['provider_code']], $userId);
        return ['ok' => false, 'error' => $masterRow['provider_code'] . ' failed to process'];
    }

    try {
        $res = $adapter->buyNumber($masterRow);
    } catch (Throwable $e) {
        audit_log('order_failed', 'Adapter exception', ['ex' => $e->getMessage(), 'master_id' => $masterRow['id']], $userId);
        return ['ok' => false, 'error' => $masterRow['provider_code'] . ' failed to process'];
    }

    if (!$res['ok']) {
        audit_log('order_failed', 'Provider rejected', ['provider' => $masterRow['provider_code'], 'err' => $res['error'] ?? null, 'raw' => $res['raw'] ?? null], $userId);
        return ['ok' => false, 'error' => ucfirst($masterRow['provider_code']) . ' failed to process'];
    }

    $now      = time();
    $expires  = date('Y-m-d H:i:s', $now + ORDER_TIMEOUT_MIN * 60);
    $cancelat = date('Y-m-d H:i:s', $now + ORDER_CANCEL_AFTER_MIN * 60);

    $orderId = db_insert('orders', [
        'user_id'           => $userId,
        'provider_code'     => $masterRow['provider_code'],
        'provider_order_id' => $res['provider_order_id'],
        'service_slug'      => $masterRow['service_slug'],
        'service_name'      => $masterRow['service_name'],
        'country_slug'      => $masterRow['country_slug'],
        'country_name'      => $masterRow['country_name'],
        'operator'          => $masterRow['operator'],
        'phone_number'      => $res['phone'],
        'price_usd'         => $price,
        'cost_usd'          => $masterRow['cost_usd'],
        'status'            => 'waiting',
        'expires_at'        => $expires,
        'cancellable_after' => $cancelat,
        'created_at'        => date('Y-m-d H:i:s'),
    ]);

    db_query('UPDATE users SET total_orders=total_orders+1 WHERE id=?', [$userId]);
    db_query('UPDATE providers SET total_orders=total_orders+1 WHERE code=?', [$masterRow['provider_code']]);

    audit_log('order_created', "Order #$orderId created", ['provider' => $masterRow['provider_code'], 'phone' => $res['phone']], $userId);
    tg_send_alert('user_order', "User #$userId created order #$orderId via {$masterRow['provider_code']}");

    return ['ok' => true, 'order_id' => $orderId];
}

function order_check_and_update(int $orderId): array {
    $o = db_one('SELECT * FROM orders WHERE id=?', [$orderId]);
    if (!$o) return ['ok' => false, 'error' => 'not found'];
    if ($o['status'] !== 'waiting') return ['ok' => true, 'order' => $o];

    if (strtotime($o['expires_at']) < time()) {
        db_query("UPDATE orders SET status='expired' WHERE id=? AND status='waiting'", [$orderId]);
        return ['ok' => true, 'order' => db_one('SELECT * FROM orders WHERE id=?', [$orderId])];
    }

    $adapter = provider_load($o['provider_code']);
    if (!$adapter) return ['ok' => false, 'error' => 'provider missing'];
    try {
        $res = $adapter->checkStatus($o['provider_order_id']);
    } catch (Throwable $e) {
        audit_log('status_check_failed', $e->getMessage(), ['order' => $orderId], $o['user_id']);
        return ['ok' => false, 'error' => 'check failed'];
    }

    if ($res['status'] === 'received' && !empty($res['sms_code']) && !($o['debited'] ?? 0)) {
        $smsText = $res['sms_text'] ?? $res['sms_code'];
        $smsCode = $res['sms_code'];
        if (!$adapter->isWaitingPhraseProxy($smsText)) {
            db()->beginTransaction();
            try {
                db_query("UPDATE orders SET status='received', sms_text=?, sms_code=?, debited=1, received_at=NOW() WHERE id=? AND status='waiting'",
                    [$smsText, $smsCode, $orderId]);
                db_query("UPDATE users SET balance = balance - ? WHERE id=? AND balance >= ?", [$o['price_usd'], $o['user_id'], $o['price_usd']]);
                db_query("UPDATE providers SET success_orders=success_orders+1 WHERE code=?", [$o['provider_code']]);
                db()->commit();
            } catch (Throwable $e) {
                db()->rollBack();
                audit_log('debit_failed', $e->getMessage(), ['order' => $orderId], $o['user_id']);
            }
            try { $adapter->finishOrder($o['provider_order_id']); } catch (Throwable $e) {}
            user_webhook_deliver($o['user_id'], [
                'event' => 'sms.received',
                'order_id' => $orderId,
                'phone' => $o['phone_number'],
                'service' => $o['service_slug'],
                'country' => $o['country_slug'],
                'sms_code' => $smsCode,
                'sms_text' => $smsText,
            ]);
        }
    } elseif ($res['status'] === 'cancelled') {
        db_query("UPDATE orders SET status='cancelled' WHERE id=? AND status='waiting'", [$orderId]);
    } elseif ($res['status'] === 'expired') {
        db_query("UPDATE orders SET status='expired' WHERE id=? AND status='waiting'", [$orderId]);
    }

    return ['ok' => true, 'order' => db_one('SELECT * FROM orders WHERE id=?', [$orderId]), 'check' => $res];
}

function order_cancel_user(int $userId, int $orderId): array {
    $o = db_one('SELECT * FROM orders WHERE id=? AND user_id=?', [$orderId, $userId]);
    if (!$o) return ['ok' => false, 'error' => 'Order not found'];
    if ($o['status'] !== 'waiting') return ['ok' => false, 'error' => 'Order is not active'];
    if ($o['debited']) return ['ok' => false, 'error' => 'OTP already received, cannot cancel'];
    if (strtotime($o['cancellable_after']) > time()) {
        $sec = strtotime($o['cancellable_after']) - time();
        return ['ok' => false, 'error' => "You can cancel after $sec seconds"];
    }
    $adapter = provider_load($o['provider_code']);
    if ($adapter) {
        try { $adapter->cancelOrder($o['provider_order_id']); } catch (Throwable $e) {}
    }
    db_query("UPDATE orders SET status='cancelled' WHERE id=? AND status='waiting'", [$orderId]);
    audit_log('order_cancelled', "Order #$orderId cancelled by user", [], $userId);
    return ['ok' => true];
}

function user_webhook_deliver(int $userId, array $payload): void {
    $url = (string) db_value('SELECT webhook_url FROM users WHERE id=?', [$userId]);
    if (!$url) return;
    $body = json_encode($payload);
    $r = http_post($url, $body, ['Content-Type: application/json'], 8);
    db_insert('webhook_logs', [
        'direction' => 'outbound',
        'endpoint'  => $url,
        'status_code'=> $r['status'] ?? 0,
        'payload'   => $body,
        'response'  => is_string($r['body']) ? mb_substr($r['body'], 0, 5000) : null,
    ]);
}
