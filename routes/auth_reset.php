<?php

$token = (string) ($_GET['token'] ?? input_post('token', ''));
$row = db_one('SELECT * FROM password_resets WHERE token=? AND used=0 AND expires_at > NOW()', [$token]);
$error = null; $done = false;
if (!$row) $error = 'Invalid or expired link.';
elseif (is_post()) {
    csrf_require();
    $pin = trim((string) input_post('pin', ''));
    [$ok, $pinOrErr] = validate_pin($pin);
    if (!$ok) $error = $pinOrErr;
    else {
        db_query('UPDATE users SET pin_hash=? WHERE email=?', [pin_hash($pin), $row['email']]);
        db_query('UPDATE password_resets SET used=1 WHERE id=?', [$row['id']]);
        $done = true;
    }
}
layout('auth/reset', ['seo' => ['title' => 'Reset PIN', 'robots' => 'noindex'], 'error' => $error, 'token' => $token, 'done' => $done]);
