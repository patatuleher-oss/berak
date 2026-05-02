<?php
require __DIR__ . '/lib/bootstrap.php';

$token = $_GET['token'] ?? '';
if ($token !== ($GLOBALS['config']['install_token'] ?? '')) {
    http_response_code(403);
    echo "<h1>Forbidden</h1><p>Invalid install token.</p>";
    exit;
}

$action = $_GET['action'] ?? 'check';
echo "<!doctype html><meta charset=utf-8><title>Installer</title><style>body{font:14px/1.5 system-ui;padding:24px;max-width:900px;margin:auto;}pre{background:#f5f5f7;padding:12px;border-radius:8px;}h1,h2{margin:.4em 0}.ok{color:#16a34a}.bad{color:#dc2626}</style>";
echo "<h1>OTPVerify Installer</h1>";

if ($action === 'check') {
    echo "<p>Available actions:</p><ul>
        <li><a href='?token=" . e($token) . "&action=migrate'>Run migrations (create tables)</a></li>
        <li><a href='?token=" . e($token) . "&action=seed'>Seed default settings + providers</a></li>
        <li><a href='?token=" . e($token) . "&action=createadmin'>Create admin user</a></li>
    </ul>";
    echo "<h2>DB connection</h2>";
    try { db()->query('SELECT 1'); echo "<p class=ok>DB OK</p>"; }
    catch (Throwable $e) { echo "<p class=bad>" . e($e->getMessage()) . "</p>"; }
    exit;
}

if ($action === 'migrate') {
    $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
    $stmts = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($stmts as $s) {
        if ($s === '') continue;
        try { db()->exec($s); echo "<pre class=ok>OK: " . e(substr($s, 0, 80)) . "...</pre>"; }
        catch (Throwable $e) { echo "<pre class=bad>FAIL: " . e($e->getMessage()) . "</pre>"; }
    }
    exit;
}

if ($action === 'seed') {
    $defaults = [
        'site_name' => 'OTPVerify',
        'site_tagline' => 'Instant Virtual Numbers for OTP Verification',
        'site_description' => 'Bypass SMS verification instantly with our reliable, disposable virtual numbers.',
        'site_keywords' => 'virtual number, OTP, sms verification, disposable phone, temporary number',
        'markup_percent' => 20,
        'idr_to_usd_divisor' => 17000,
        'footer_col1_title' => 'OTPVerify',
        'footer_col1_text'  => 'The most reliable platform for SMS verification bypass and disposable virtual numbers worldwide.',
        'footer_col2_title' => 'Product',
        'footer_col2_links' => json_encode([['Telegram Numbers','/'], ['WhatsApp','/'], ['Pricing','/pricing']]),
        'footer_col3_title' => 'Resources',
        'footer_col3_links' => json_encode([['Blog','/blog'], ['API','/'], ['FAQ','/']]),
        'footer_col4_title' => 'Company',
        'footer_col4_links' => json_encode([['Terms','/'], ['Privacy','/'], ['Contact','/']]),
        'why_us' => json_encode([
            ['Privacy First','Protect your real phone number from spam, marketing lists and potential data leaks.'],
            ['Global Reach','Access real OTP numbers from 100+ countries. Bypass regional restrictions.'],
            ['Low Cost','Pay only for successful verifications. Instant top-up with crypto or card.'],
            ['24/7 Support','Around-the-clock human support, our help team is always one ticket away.'],
        ]),
        'testimonials' => json_encode([
            ['Michael R.', 'Most reliable virtual number provider I\'ve used. SMS arrives in seconds.','5'],
            ['Sarah J.','Saved me from a SIM swap incident. Privacy is now non-negotiable.','5'],
            ['Daniel K.','Especially useful for crypto KYC. Cheap, fast, and the dashboard is clean.','5'],
        ]),
        'faq' => json_encode([
            ['How long does an OTP take to arrive?','Typically within 10-30 seconds. Some services may take longer depending on the carrier.'],
            ['Are these numbers VoIP or real SIM cards?','We work with multiple providers; most are real-SIM physical numbers.'],
            ['What happens if I don\'t receive the SMS?','You are not charged unless an SMS is received. Cancel anytime after 5 minutes.'],
            ['Can I use the same number again?','Numbers are single-use disposable, but you can reorder another number for the same service instantly.'],
        ]),
    ];
    foreach ($defaults as $k => $v) setting_set($k, is_string($v) ? $v : (string) $v);

    $cfg = $GLOBALS['config']['providers_default_keys'];
    $providers = [
        ['otpcepat',  'OTPCepat',  $cfg['otpcepat'],  'IDR', 10],
        ['ditznesia', 'Ditznesia', $cfg['ditznesia'], 'IDR', 20],
        ['otpku',     'OTPKu',     $cfg['otpku'],     'IDR', 30],
        ['herosms',   'HeroSMS',   $cfg['herosms'],   'USD', 40],
        ['fivesim',   '5SIM',      $cfg['fivesim'],   'USD', 50],
    ];
    foreach ($providers as [$code, $name, $key, $cur, $prio]) {
        db_query(
            "INSERT INTO providers (code,name,enabled,priority,api_key,currency)
             VALUES (?,?,1,?,?,?)
             ON DUPLICATE KEY UPDATE name=VALUES(name), api_key=VALUES(api_key), priority=VALUES(priority), currency=VALUES(currency)",
            [$code, $name, $prio, $key, $cur]
        );
    }
    echo "<p class=ok>Seeded settings + providers.</p>";
    exit;
}

if ($action === 'createadmin') {
    if (is_post()) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pin   = trim($_POST['pin'] ?? '');
        [$ok1, $emailOrErr] = validate_email_no_dot($email);
        [$ok2, $pinOrErr]   = validate_pin($pin);
        if (!$ok1 || !$ok2 || $name === '') {
            echo "<p class=bad>" . e($emailOrErr ?: $pinOrErr ?: 'name required') . "</p>";
        } else {
            $exists = db_one('SELECT id FROM users WHERE email=?', [$emailOrErr]);
            if ($exists) {
                db_query('UPDATE users SET pin_hash=?, is_admin=1 WHERE id=?', [pin_hash($pin), $exists['id']]);
                echo "<p class=ok>Admin user updated.</p>";
            } else {
                db_insert('users', [
                    'name' => $name, 'email' => $emailOrErr, 'pin_hash' => pin_hash($pin),
                    'is_admin' => 1, 'status' => 1,
                    'referral_code' => strtoupper(bin2hex(random_bytes(4))),
                ]);
                echo "<p class=ok>Admin created. <a href='" . url('/login') . "'>Login</a></p>";
            }
            exit;
        }
    }
    echo '<form method=post>'
       . '<p>Name: <input name=name></p>'
       . '<p>Email (no dot in local-part): <input name=email></p>'
       . '<p>PIN (6-12 digits): <input name=pin></p>'
       . '<button>Create</button></form>';
    exit;
}
