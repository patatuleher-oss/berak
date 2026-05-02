<?php

require_once LIB_PATH . '/inventory.php';
require_once PROVIDERS_PATH . '/registry.php';

$user = admin_required();
$sub = preg_replace('~^/admin/?~', '', $path);
$sub = $sub === '' ? 'dashboard' : $sub;

switch (true) {
    case $sub === 'dashboard':           return _adm_dashboard();
    case $sub === 'members':             return _adm_members();
    case preg_match('~^members/(\d+)$~', $sub, $m): return _adm_member_view((int) $m[1]);
    case $sub === 'providers':           return _adm_providers();
    case $sub === 'logs':                return _adm_logs();
    case $sub === 'seo':                 return _adm_seo();
    case $sub === 'pricing':             return _adm_pricing();
    case $sub === 'kurs':                return _adm_kurs();
    case $sub === 'balances':            return _adm_balances();
    case $sub === 'telegram':            return _adm_telegram();
    case $sub === 'smtp':                return _adm_smtp();
    case $sub === 'footer':              return _adm_footer();
    case $sub === 'popup':               return _adm_popup();
    case $sub === 'tickets':             return _adm_tickets();
    case preg_match('~^tickets/(\d+)$~', $sub, $m): return _adm_ticket_view((int) $m[1]);
    case $sub === 'blog':                return _adm_blog();
    case $sub === 'blog/new':            return _adm_blog_edit(0);
    case preg_match('~^blog/(\d+)$~', $sub, $m): return _adm_blog_edit((int) $m[1]);
    case $sub === 'blog/export':         return _adm_blog_export();
    case preg_match('~^impersonate/(\d+)$~', $sub, $m):
        $_SESSION['__impersonate'] = ['target_id' => (int) $m[1], 'admin_id' => $user['id']];
        audit_log('impersonate', "admin started impersonating user {$m[1]}", [], $user['id']);
        redirect('/member');
    case $sub === 'stop-impersonate':
        unset($_SESSION['__impersonate']);
        redirect('/admin/members');
}

abort(404);

function _adm_layout(string $page, array $data): void {
    $data['active'] = $page;
    $data['user']   = auth_user();
    $data['seo']    = ['title' => 'Admin · ' . ucfirst(str_replace('_', ' ', $page)), 'robots' => 'noindex,nofollow'];
    layout('admin/' . $page, $data, 'layout/admin');
}

function _adm_dashboard(): void {
    $kpi = [
        'users'       => (int) db_value('SELECT COUNT(*) FROM users'),
        'active_users'=> (int) db_value('SELECT COUNT(*) FROM users WHERE last_login_at > (NOW() - INTERVAL 30 DAY)'),
        'orders_total'=> (int) db_value('SELECT COUNT(*) FROM orders'),
        'orders_received'=> (int) db_value("SELECT COUNT(*) FROM orders WHERE status='received'"),
        'deposits_sum'=> (float) db_value("SELECT COALESCE(SUM(amount_usd),0) FROM deposits WHERE status='completed'"),
        'revenue'     => (float) db_value("SELECT COALESCE(SUM(price_usd),0) FROM orders WHERE debited=1"),
        'cost'        => (float) db_value("SELECT COALESCE(SUM(cost_usd),0) FROM orders WHERE debited=1"),
    ];
    $byProvider = db_all("SELECT provider_code, COUNT(*) c, SUM(CASE WHEN status='received' THEN 1 ELSE 0 END) ok FROM orders WHERE created_at > NOW() - INTERVAL 7 DAY GROUP BY provider_code");
    $last7 = db_all("SELECT DATE(created_at) d, COUNT(*) c FROM orders WHERE created_at > NOW() - INTERVAL 7 DAY GROUP BY DATE(created_at) ORDER BY d");
    $recentOrders = db_all('SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 10');
    _adm_layout('dashboard', compact('kpi','byProvider','last7','recentOrders'));
}

function _adm_members(): void {
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $q = trim((string) ($_GET['q'] ?? ''));
    $args = []; $where = '1=1';
    if ($q !== '') { $where .= ' AND (email LIKE ? OR name LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }
    $total = (int) db_value("SELECT COUNT(*) FROM users WHERE $where", $args);
    $args2 = $args; $args2[] = 50; $args2[] = ($page-1)*50;
    $rows = db_all("SELECT * FROM users WHERE $where ORDER BY id DESC LIMIT ? OFFSET ?", $args2);
    _adm_layout('members', ['rows'=>$rows, 'q'=>$q, 'page'=>$page, 'pages'=>max(1, (int) ceil($total/50))]);
}

function _adm_member_view(int $id): void {
    $u = db_one('SELECT * FROM users WHERE id=?', [$id]);
    if (!$u) abort(404);
    if (is_post()) {
        csrf_require();
        $action = input_post('action');
        if ($action === 'add_balance') {
            $amt = (float) input_post('amount');
            $note= (string) input_post('note');
            if ($amt > 0) {
                db_query('UPDATE users SET balance = balance + ? WHERE id=?', [$amt, $id]);
                audit_log('admin_add_balance', "Admin added \$$amt to user $id ($note)", [], auth_user()['id']);
            }
        } elseif ($action === 'toggle_status') {
            db_query('UPDATE users SET status=1-status WHERE id=?', [$id]);
        } elseif ($action === 'set_admin') {
            db_query('UPDATE users SET is_admin=? WHERE id=?', [(int) input_post('is_admin'), $id]);
        }
        redirect('/admin/members/' . $id);
    }
    $orders = db_all('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 30', [$id]);
    $deps = db_all('SELECT * FROM deposits WHERE user_id=? ORDER BY id DESC LIMIT 30', [$id]);
    _adm_layout('member_view', ['u'=>$u, 'orders'=>$orders, 'deps'=>$deps]);
}

function _adm_providers(): void {
    if (is_post()) {
        csrf_require();
        $action = input_post('action');
        if ($action === 'toggle')  db_query('UPDATE providers SET enabled=1-enabled WHERE id=?', [(int) input_post('id')]);
        if ($action === 'save')    db_update('providers', ['api_key'=>input_post('api_key'),'priority'=>(int)input_post('priority'),'name'=>input_post('name')], ['id'=>(int)input_post('id')]);
        if ($action === 'sync')    {
            $code = (string) input_post('code');
            $a = provider_load($code);
            if ($a) { try { $r = $a->syncInventory(300); db_query('UPDATE providers SET last_sync_at=NOW() WHERE code=?', [$code]); flash_set('info', 'Synced ' . $code . ': rows=' . ($r['rows'] ?? 0)); }
                catch (Throwable $e) { flash_set('err', 'Sync failed: ' . $e->getMessage()); } }
        }
        if ($action === 'check_balance') {
            $code = (string) input_post('code');
            $a = provider_load($code);
            if ($a) { try { $bal = $a->getBalance(); db_query('UPDATE providers SET last_balance=?, last_balance_at=NOW() WHERE code=?', [$bal, $code]); flash_set('info', "Balance for $code: $" . number_format((float)$bal, 4)); }
                catch (Throwable $e) { flash_set('err', $e->getMessage()); } }
        }
        redirect('/admin/providers');
    }
    $rows = db_all('SELECT * FROM providers ORDER BY priority ASC, code ASC');
    _adm_layout('providers', ['rows'=>$rows, 'flash_info' => flash_get('info'), 'flash_err' => flash_get('err')]);
}

function _adm_logs(): void {
    $type = (string) ($_GET['type'] ?? '');
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $args = []; $where = '1=1';
    if ($type) { $where .= ' AND type LIKE ?'; $args[] = "$type%"; }
    $total = (int) db_value("SELECT COUNT(*) FROM audit_logs WHERE $where", $args);
    $args2 = $args; $args2[] = 50; $args2[] = ($page-1)*50;
    $rows = db_all("SELECT * FROM audit_logs WHERE $where ORDER BY id DESC LIMIT ? OFFSET ?", $args2);
    $webhooks = db_all('SELECT * FROM webhook_logs ORDER BY id DESC LIMIT 20');
    _adm_layout('logs', ['rows'=>$rows, 'webhooks'=>$webhooks, 'page'=>$page, 'pages'=>max(1,(int)ceil($total/50)), 'type'=>$type]);
}

function _adm_seo(): void {
    if (is_post()) {
        csrf_require();
        foreach (['site_name','site_tagline','site_description','site_keywords','site_og_image','site_twitter','google_indexing_key','google_indexing_email'] as $k) {
            setting_set($k, (string) input_post($k));
        }
        flash_set('info', 'SEO settings saved');
        redirect('/admin/seo');
    }
    _adm_layout('seo', ['flash_info' => flash_get('info')]);
}

function _adm_pricing(): void {
    if (is_post()) {
        csrf_require();
        setting_set('markup_percent', (string) (float) input_post('markup_percent', 20));
        flash_set('info', 'Saved.');
        redirect('/admin/pricing');
    }
    _adm_layout('pricing', ['flash_info' => flash_get('info')]);
}

function _adm_kurs(): void {
    if (is_post()) {
        csrf_require();
        setting_set('idr_to_usd_divisor', (string) (float) input_post('rate', 17000));
        flash_set('info', 'Rate updated.');
        redirect('/admin/kurs');
    }
    _adm_layout('kurs', ['flash_info' => flash_get('info')]);
}

function _adm_balances(): void {
    $rows = db_all('SELECT * FROM providers ORDER BY priority ASC');
    _adm_layout('balances', ['rows'=>$rows]);
}

function _adm_telegram(): void {
    if (is_post()) {
        csrf_require();
        setting_setMany([
            'tg_bot_token' => input_post('tg_bot_token',''),
            'tg_chat_id'   => input_post('tg_chat_id',''),
            'tg_admin_username' => input_post('tg_admin_username',''),
            'tg_alerts'    => json_encode($_POST['alerts'] ?? []),
            'balance_alert_threshold_usd' => (string) (float) input_post('balance_alert_threshold_usd', 10),
        ]);
        // also custom messages per alert
        foreach (['user_register','user_deposit','user_order','low_balance','order_failed'] as $a) {
            setting_set("tg_msg_$a", (string) input_post("tg_msg_$a", ''));
        }
        flash_set('info', 'Telegram settings saved.');
        redirect('/admin/telegram');
    }
    _adm_layout('telegram', ['flash_info' => flash_get('info')]);
}

function _adm_smtp(): void {
    if (is_post()) {
        csrf_require();
        foreach (['smtp_host','smtp_port','smtp_user','smtp_pass','smtp_from','smtp_from_name','smtp_secure'] as $k) {
            setting_set($k, (string) input_post($k));
        }
        flash_set('info', 'SMTP saved.');
        redirect('/admin/smtp');
    }
    _adm_layout('smtp', ['flash_info' => flash_get('info')]);
}

function _adm_footer(): void {
    if (is_post()) {
        csrf_require();
        for ($i=1;$i<=4;$i++) {
            setting_set("footer_col{$i}_title", (string) input_post("footer_col{$i}_title", ''));
            if ($i === 1) setting_set("footer_col1_text", (string) input_post('footer_col1_text', ''));
            else setting_set("footer_col{$i}_links", (string) input_post("footer_col{$i}_links", '[]'));
        }
        flash_set('info', 'Footer saved');
        redirect('/admin/footer');
    }
    _adm_layout('footer', ['flash_info' => flash_get('info')]);
}

function _adm_popup(): void {
    if (is_post()) {
        csrf_require();
        $exists = db_one('SELECT id FROM popup WHERE id=1');
        $data = [
            'id' => 1,
            'enabled'      => (int) !!input_post('enabled'),
            'image_url'    => (string) input_post('image_url'),
            'link_url'     => (string) input_post('link_url'),
            'close_button' => (int) !!input_post('close_button'),
            'dismiss_days' => (int) input_post('dismiss_days', 7),
        ];
        if ($exists) db_update('popup', $data, ['id' => 1]);
        else db_insert('popup', $data);
        flash_set('info', 'Popup saved');
        redirect('/admin/popup');
    }
    $popup = db_one('SELECT * FROM popup WHERE id=1') ?: ['enabled'=>0,'image_url'=>'','link_url'=>'','close_button'=>1,'dismiss_days'=>7];
    _adm_layout('popup', ['popup'=>$popup, 'flash_info' => flash_get('info')]);
}

function _adm_tickets(): void {
    $tickets = db_all('SELECT t.*, u.email FROM tickets t JOIN users u ON u.id=t.user_id ORDER BY t.updated_at DESC LIMIT 100');
    _adm_layout('tickets', ['tickets'=>$tickets]);
}

function _adm_ticket_view(int $tid): void {
    $t = db_one('SELECT t.*, u.email FROM tickets t JOIN users u ON u.id=t.user_id WHERE t.id=?', [$tid]);
    if (!$t) abort(404);
    if (is_post()) {
        csrf_require();
        $body = trim((string) input_post('body',''));
        if ($body !== '') {
            db_insert('ticket_messages', ['ticket_id' => $tid, 'sender' => 'admin', 'body' => $body]);
            db_query("UPDATE tickets SET status='answered', updated_at=NOW() WHERE id=?", [$tid]);
        }
        if (input_post('close')) db_query("UPDATE tickets SET status='closed' WHERE id=?", [$tid]);
        redirect('/admin/tickets/' . $tid);
    }
    $msgs = db_all('SELECT * FROM ticket_messages WHERE ticket_id=? ORDER BY id ASC', [$tid]);
    _adm_layout('ticket_view', ['t'=>$t, 'msgs'=>$msgs]);
}

function _adm_blog(): void {
    if (is_post() && input_post('action') === 'delete') {
        csrf_require();
        db_query('DELETE FROM blog_posts WHERE id=?', [(int) input_post('id')]);
        redirect('/admin/blog');
    }
    $posts = db_all('SELECT * FROM blog_posts ORDER BY id DESC LIMIT 200');
    _adm_layout('blog', ['posts'=>$posts]);
}

function _adm_blog_edit(int $id): void {
    $post = $id ? db_one('SELECT * FROM blog_posts WHERE id=?', [$id]) : ['id'=>0,'slug'=>'','title'=>'','excerpt'=>'','content'=>'','meta_title'=>'','meta_description'=>'','og_image'=>'','status'=>'draft'];
    if (!$post) abort(404);
    if (is_post()) {
        csrf_require();
        $data = [
            'slug' => slugify(input_post('slug') ?: input_post('title')),
            'title' => mb_substr((string) input_post('title'), 0, 180),
            'excerpt' => mb_substr((string) input_post('excerpt'), 0, 480),
            'content' => (string) input_post('content'),
            'meta_title' => mb_substr((string) input_post('meta_title'), 0, 180),
            'meta_description' => mb_substr((string) input_post('meta_description'), 0, 480),
            'og_image' => (string) input_post('og_image'),
            'status' => in_array(input_post('status'), ['draft','published']) ? input_post('status') : 'draft',
        ];
        if ($data['status'] === 'published' && !$post['id']) $data['published_at'] = date('Y-m-d H:i:s');
        if ($id) db_update('blog_posts', $data, ['id' => $id]);
        else { $id = db_insert('blog_posts', $data); }
        redirect('/admin/blog/' . $id);
    }
    _adm_layout('blog_edit', ['post'=>$post]);
}

function _adm_blog_export(): void {
    header('Content-Type: text/plain');
    foreach (db_all("SELECT slug FROM blog_posts WHERE status='published' ORDER BY published_at DESC") as $p) {
        echo url('/blog/' . $p['slug'] . '.html') . "\n";
    }
    exit;
}
