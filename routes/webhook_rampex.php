<?php

require_once LIB_PATH . '/deposits.php';

$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';
$secret = $GLOBALS['config']['rampex']['webhook_secret'] ?? '';
$data = json_decode((string) $payload, true);

db_insert('webhook_logs', [
    'direction'   => 'inbound',
    'endpoint'    => '/webhook/rampex',
    'status_code' => 0,
    'payload'     => is_string($payload) ? $payload : null,
]);

if (!$data) { http_response_code(400); echo 'invalid'; exit; }

$expected = hash_hmac('sha256', json_encode($data), $secret);
if (!$signature || !hash_equals($expected, $signature)) {
    audit_log('rampex_webhook_invalid_sig', 'Bad signature', ['payload' => $data]);
    http_response_code(401); echo 'invalid signature'; exit;
}

$linkId = $data['link_id'] ?? '';
$dep = db_one('SELECT * FROM deposits WHERE link_id=?', [$linkId]);
if (!$dep) { http_response_code(404); echo 'not found'; exit; }

if (($data['event'] ?? '') === 'payment.completed' || ($data['status'] ?? '') === 'completed') {
    deposit_complete((int) $dep['id'], (float) ($data['received_amount'] ?? $data['amount'] ?? $dep['amount_usd']));
} elseif (($data['event'] ?? '') === 'payment.expired') {
    db_query("UPDATE deposits SET status='expired' WHERE id=? AND status='pending'", [$dep['id']]);
}

http_response_code(200);
echo 'OK';
