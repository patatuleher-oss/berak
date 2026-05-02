<?php

$error = null; $success = null;
if (is_post()) {
    csrf_require();
    rate_limit_or_die('forgot', 5, 600);
    $email = trim((string) input_post('email', ''));
    [$ok, $emailOrErr] = validate_email_no_dot($email);
    if (!$ok) $error = $emailOrErr;
    else {
        $u = db_one('SELECT id FROM users WHERE email=?', [$emailOrErr]);
        if ($u) {
            $token = random_token(24);
            db_insert('password_resets', [
                'email' => $emailOrErr, 'token' => $token,
                'expires_at' => date('Y-m-d H:i:s', time()+3600),
            ]);
            $resetUrl = url('/reset-password') . '?token=' . $token;
            mail_send($emailOrErr, 'Reset your PIN',
                '<p>Click below to reset your PIN. The link expires in 1 hour.</p>'
              . '<p><a href="' . e($resetUrl) . '">' . e($resetUrl) . '</a></p>');
        }
        $success = 'If that email exists, we sent a reset link.';
    }
}
layout('auth/forgot', ['seo' => ['title' => 'Forgot PIN', 'robots' => 'noindex'], 'error' => $error, 'success' => $success]);
