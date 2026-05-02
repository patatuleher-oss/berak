<?php

require_once LIB_PATH . '/inventory.php';
require_once LIB_PATH . '/orders.php';
require_once LIB_PATH . '/deposits.php';

$user = auth_required();

$sub = preg_replace('~^/member/?~', '', $path);
$sub = $sub === '' ? 'dashboard' : $sub;

switch (true) {
    case $sub === 'dashboard':
        return _member_dashboard($user);
    case $sub === 'deposit':
        return _member_deposit($user);
    case $sub === 'order':
        return _member_order($user);
    case preg_match('~^order/(\d+)$~', $sub, $m):
        return _member_order_detail($user, (int) $m[1]);
    case $sub === 'pricing':
        return _member_pricing($user);
    case $sub === 'history':
        return _member_history($user);
    case $sub === 'referral':
        return _member_referral($user);
    case $sub === 'tickets':
        return _member_tickets($user);
    case preg_match('~^tickets/(\d+)$~', $sub, $m):
        return _member_ticket_view($user, (int) $m[1]);
    case $sub === 'profile':
        return _member_profile($user);
    case str_starts_with($sub, 'api/'):
        return _member_api($user, substr($sub, 4));
}

abort(404);

// ----------------------------------------------------------------

function _member_layout(string $page, array $data, array $user): void {
    $data['user']   = $user;
    $data['active'] = $page;
    $data['seo']    = ['title' => ucfirst(str_replace('_',' ', $page)) . ' - Member'];
    layout('member/' . $page, $data, 'layout/member');
}

function _member_dashboard(array $user): void {
    $stats = [
        'orders_total'     => (int) db_value('SELECT COUNT(*) FROM orders WHERE user_id=?', [$user['id']]),
        'orders_active'    => orders_active_count((int) $user['id']),
        'deposits_total'   => (float) db_value("SELECT COALESCE(SUM(amount_usd),0) FROM deposits WHERE user_id=? AND status='completed'", [$user['id']]),
    ];
    $recent = db_all('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 10', [$user['id']]);
    _member_layout('dashboard', ['stats' => $stats, 'recent' => $recent], $user);
}

function _member_deposit(array $user): void {
    $error = null; $info = null;
    if (is_post()) {
        csrf_require();
        rate_limit_or_die('deposit', 6, 600);
        $action = input_post('action');
        if ($action === 'create') {
            $amount = (float) input_post('amount', 0);
            $gw = (string) input_post('gateway', '');
            $r = deposit_create((int) $user['id'], $amount, $gw, $user['email']);
            if ($r['ok']) redirect($r['payment_url']);
            $error = $r['error'];
        } elseif ($action === 'cancel') {
            $r = deposit_cancel((int) $user['id'], (int) input_post('id'));
            if (!$r['ok']) $error = $r['error']; else $info = 'Deposit cancelled';
            redirect('/member/deposit');
        }
    }
    db_query("UPDATE deposits SET status='expired' WHERE user_id=? AND status='pending' AND expires_at < NOW()", [$user['id']]);
    $deposits = db_all('SELECT * FROM deposits WHERE user_id=? ORDER BY id DESC LIMIT 50', [$user['id']]);
    _member_layout('deposit', ['deposits' => $deposits, 'error' => $error, 'info' => $info], $user);
}

function _member_order(array $user): void {
    _member_layout('order', [], $user);
}

function _member_order_detail(array $user, int $id): void {
    $order = db_one('SELECT * FROM orders WHERE id=? AND user_id=?', [$id, $user['id']]);
    if (!$order) abort(404);
    _member_layout('order_detail', ['order' => $order], $user);
}

function _member_pricing(array $user): void {
    _member_layout('pricing', [], $user);
}

function _member_history(array $user): void {
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $per = 20;
    $total = (int) db_value('SELECT COUNT(*) FROM orders WHERE user_id=?', [$user['id']]);
    $orders = db_all('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC LIMIT ? OFFSET ?',
        [$user['id'], $per, ($page-1)*$per]);
    _member_layout('history', ['orders' => $orders, 'page' => $page, 'pages' => max(1, (int)ceil($total/$per))], $user);
}

function _member_referral(array $user): void {
    $list = db_all('SELECT u.email, u.created_at, r.commission_usd FROM referrals r JOIN users u ON u.id=r.referred_id WHERE r.referrer_id=? ORDER BY r.id DESC LIMIT 100', [$user['id']]);
    _member_layout('referral', ['list' => $list], $user);
}

function _member_tickets(array $user): void {
    if (is_post()) {
        csrf_require();
        $subject = trim((string) input_post('subject',''));
        $body    = trim((string) input_post('body',''));
        if ($subject !== '' && $body !== '') {
            $tid = db_insert('tickets', ['user_id' => $user['id'], 'subject' => mb_substr($subject,0,180)]);
            db_insert('ticket_messages', ['ticket_id' => $tid, 'sender' => 'user', 'body' => $body]);
            redirect('/member/tickets/' . $tid);
        }
    }
    $tickets = db_all('SELECT * FROM tickets WHERE user_id=? ORDER BY id DESC LIMIT 50', [$user['id']]);
    _member_layout('tickets', ['tickets' => $tickets], $user);
}
function _member_ticket_view(array $user, int $tid): void {
    $t = db_one('SELECT * FROM tickets WHERE id=? AND user_id=?', [$tid, $user['id']]);
    if (!$t) abort(404);
    if (is_post()) {
        csrf_require();
        $body = trim((string) input_post('body',''));
        if ($body !== '') {
            db_insert('ticket_messages', ['ticket_id' => $tid, 'sender' => 'user', 'body' => $body]);
            db_query("UPDATE tickets SET status='open', updated_at=NOW() WHERE id=?", [$tid]);
        }
        redirect('/member/tickets/' . $tid);
    }
    $msgs = db_all('SELECT * FROM ticket_messages WHERE ticket_id=? ORDER BY id ASC', [$tid]);
    _member_layout('ticket_view', ['ticket' => $t, 'msgs' => $msgs], $user);
}

function _member_profile(array $user): void {
    $error = null; $info = null;
    if (is_post()) {
        csrf_require();
        $action = input_post('action');
        if ($action === 'change_pin') {
            $cur = (string) input_post('current_pin');
            $new = (string) input_post('new_pin');
            $u = db_one('SELECT * FROM users WHERE id=?', [$user['id']]);
            [$ok, $msg] = validate_pin($new);
            if (!pin_verify($cur, $u['pin_hash'])) $error = 'Current PIN is wrong';
            elseif (!$ok) $error = $msg;
            else { db_query('UPDATE users SET pin_hash=? WHERE id=?', [pin_hash($new), $user['id']]); $info = 'PIN updated'; }
        } elseif ($action === 'webhook') {
            $url = trim((string) input_post('webhook_url',''));
            db_query('UPDATE users SET webhook_url=? WHERE id=?', [$url ?: null, $user['id']]);
            $info = 'Webhook saved';
        }
    }
    $user = db_one('SELECT * FROM users WHERE id=?', [$user['id']]);
    _member_layout('profile', ['error' => $error, 'info' => $info], $user);
}

function _member_api(array $user, string $endpoint): void {
    header('Content-Type: application/json');
    if ($endpoint === 'inventory/services') {
        $q = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = min(50, max(1, (int) ($_GET['limit'] ?? 20)));
        json_response(inventory_search_services($q, $page, $limit));
    }
    if ($endpoint === 'inventory/countries') {
        $svc = (string) ($_GET['service'] ?? '');
        json_response(['rows' => inventory_countries_for_service($svc)]);
    }
    if ($endpoint === 'inventory/providers') {
        $svc = (string) ($_GET['service'] ?? '');
        $cnt = (string) ($_GET['country'] ?? '');
        json_response(['rows' => inventory_providers_for($svc, $cnt)]);
    }
    if ($endpoint === 'order/create' && is_post()) {
        csrf_require();
        rate_limit_or_die('order_create_user_' . $user['id'], 30, 60);
        $masterId = (int) input_post('master_id');
        $row = db_one('SELECT * FROM inventory_cache_master WHERE id=?', [$masterId]);
        if (!$row) json_response(['ok' => false, 'error' => 'Invalid item'], 400);
        $r = order_create((int) $user['id'], $row);
        if ($r['ok'] && !empty($r['order_id'])) {
            $r['redirect'] = url('/member/order/' . $r['order_id']);
        }
        json_response($r);
    }
    if ($endpoint === 'order/status' && !is_post()) {
        $id = (int) ($_GET['id'] ?? 0);
        $o = db_one('SELECT * FROM orders WHERE id=? AND user_id=?', [$id, $user['id']]);
        if (!$o) json_response(['ok' => false, 'error' => 'not found'], 404);
        if ($o['status'] === 'waiting') {
            order_check_and_update($id);
            $o = db_one('SELECT * FROM orders WHERE id=?', [$id]);
        }
        json_response(['ok' => true, 'order' => $o, 'now' => date('c')]);
    }
    if ($endpoint === 'order/cancel' && is_post()) {
        csrf_require();
        $id = (int) input_post('id');
        json_response(order_cancel_user((int) $user['id'], $id));
    }
    if ($endpoint === 'pin/toggle' && is_post()) {
        csrf_require();
        $svc = (string) input_post('service');
        $cnt = (string) input_post('country');
        $prov = (string) input_post('provider');
        $exists = db_value('SELECT 1 FROM service_pin WHERE user_id=? AND service_slug=? AND country_slug=? AND provider_code=?',
            [$user['id'], $svc, $cnt, $prov]);
        if ($exists) {
            db_query('DELETE FROM service_pin WHERE user_id=? AND service_slug=? AND country_slug=? AND provider_code=?',
                [$user['id'], $svc, $cnt, $prov]);
            json_response(['ok'=>true, 'pinned'=>false]);
        } else {
            db_query('INSERT INTO service_pin (user_id,service_slug,country_slug,provider_code) VALUES (?,?,?,?)',
                [$user['id'], $svc, $cnt, $prov]);
            json_response(['ok'=>true, 'pinned'=>true]);
        }
    }
    if ($endpoint === 'pins') {
        $rows = db_all(
            "SELECT p.*, m.service_name, m.country_name, m.price_usd, m.stock, m.id AS master_id
             FROM service_pin p
             LEFT JOIN inventory_cache_master m ON m.service_slug=p.service_slug AND m.country_slug=p.country_slug AND m.provider_code=p.provider_code
             WHERE p.user_id=? ORDER BY p.pinned_at DESC", [$user['id']]
        );
        json_response(['rows' => $rows]);
    }
    json_response(['error' => 'not found'], 404);
}
