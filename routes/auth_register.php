<?php

if (auth_user()) redirect('/member');

$error = null;
if (is_post()) {
    csrf_require();
    rate_limit_or_die('register', 8, 600);
    $name  = trim((string) input_post('name', ''));
    $email = trim((string) input_post('email', ''));
    $pin   = trim((string) input_post('pin', ''));
    $ref   = trim((string) input_post('ref', ''));
    [$ok1, $emailOrErr] = validate_email_no_dot($email);
    [$ok2, $pinOrErr]   = validate_pin($pin);
    if ($name === '') $error = 'Name is required';
    elseif (!$ok1) $error = $emailOrErr;
    elseif (!$ok2) $error = $pinOrErr;
    elseif (db_value('SELECT id FROM users WHERE email=?', [$emailOrErr])) $error = 'Email already registered';
    else {
        $referrer = $ref ? db_one('SELECT id FROM users WHERE referral_code=?', [$ref]) : null;
        $id = db_insert('users', [
            'name' => mb_substr($name, 0, 80),
            'email' => $emailOrErr,
            'pin_hash' => pin_hash($pin),
            'referrer_id' => $referrer ? (int) $referrer['id'] : null,
            'referral_code' => strtoupper(bin2hex(random_bytes(4))),
            'status' => 1,
        ]);
        if ($referrer) {
            db_insert('referrals', ['referrer_id' => (int) $referrer['id'], 'referred_id' => $id]);
        }
        login_user($id);
        audit_log('register', "User registered", ['email' => $emailOrErr], $id);
        tg_send_alert('user_register', "New user registered: {$emailOrErr}");
        redirect('/member/deposit');
    }
}

if (!empty($_GET['ref']) && empty($_COOKIE['ref'])) {
    setcookie('ref', preg_replace('/[^A-Z0-9]/', '', strtoupper($_GET['ref'])), time()+30*86400, '/');
}

layout('auth/register', ['seo' => ['title' => 'Sign up - ' . setting('site_name'), 'robots' => 'noindex,nofollow'], 'error' => $error]);
