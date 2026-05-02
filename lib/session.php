<?php

function session_start_secure(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $cfg = $GLOBALS['config'];
    session_save_path(ROOT_PATH . '/storage/sessions');
    ini_set('session.gc_maxlifetime', '7200');
    ini_set('session.use_strict_mode', '1');
    session_name($cfg['app']['session_key'] ?? 'otpv_sess');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($cfg['security']['cookie_secure']) && (!empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
        'httponly' => true,
        'samesite' => $cfg['security']['cookie_samesite'] ?? 'Lax',
    ]);
    session_start();
}
