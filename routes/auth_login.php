<?php

if (auth_user()) redirect('/member');
$error = null;
if (is_post()) {
    csrf_require();
    rate_limit_or_die('login', 10, 600);
    $email = trim((string) input_post('email', ''));
    $pin   = trim((string) input_post('pin', ''));
    [$ok, $emailOrErr] = validate_email_no_dot($email);
    if (!$ok) $error = $emailOrErr;
    else {
        $u = db_one('SELECT * FROM users WHERE email=?', [$emailOrErr]);
        if (!$u || !pin_verify($pin, $u['pin_hash'])) $error = 'Invalid email or PIN';
        elseif ((int) $u['status'] !== 1) $error = 'Account is suspended';
        else {
            login_user((int) $u['id']);
            audit_log('login', 'User login', [], (int) $u['id']);
            if ((float) $u['balance'] <= 0 && (int) $u['is_admin'] !== 1) redirect('/member/deposit');
            redirect('/member');
        }
    }
}
layout('auth/login', ['seo' => ['title' => 'Login - ' . setting('site_name'), 'robots' => 'noindex,nofollow'], 'error' => $error]);
