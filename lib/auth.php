<?php

function auth_user(): ?array {
    if (!empty($_SESSION['__impersonate']['target_id'])) {
        $u = db_one('SELECT * FROM users WHERE id=?', [$_SESSION['__impersonate']['target_id']]);
        if ($u) { $u['__impersonating'] = true; return $u; }
    }
    if (empty($_SESSION['user_id'])) return null;
    $u = db_one('SELECT * FROM users WHERE id=? AND status=1', [$_SESSION['user_id']]);
    if (!$u) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $u;
}

function auth_required(): array {
    $u = auth_user();
    if (!$u) redirect('/login');
    return $u;
}

function admin_required(): array {
    $u = auth_required();
    if ((int) $u['is_admin'] !== 1) abort(403, 'Forbidden');
    return $u;
}

function pin_hash(string $pin): string {
    $pepper = $GLOBALS['config']['security']['pepper'] ?? '';
    return password_hash(hash_hmac('sha256', $pin, $pepper), PASSWORD_BCRYPT);
}
function pin_verify(string $pin, string $hash): bool {
    $pepper = $GLOBALS['config']['security']['pepper'] ?? '';
    return password_verify(hash_hmac('sha256', $pin, $pepper), $hash);
}

function validate_email_no_dot(string $email): array {
    $email = trim(strtolower($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return [false, 'Invalid email format'];
    [$local, $domain] = explode('@', $email, 2);
    if (str_contains($local, '.')) return [false, 'Email local-part cannot contain dot (e.g. ad.aw@gmail.com is not allowed)'];
    return [true, $email];
}

function validate_pin(string $pin): array {
    if (!preg_match('/^\d{6,12}$/', $pin)) return [false, 'PIN must be 6-12 digits'];
    return [true, $pin];
}

function login_user(int $userId): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $userId;
    $_SESSION['login_time'] = time();
    db_query('UPDATE users SET last_login_at=NOW(), last_login_ip=? WHERE id=?', [client_ip(), $userId]);
}
function logout_user(): void {
    if (!empty($_SESSION['__impersonate'])) {
        unset($_SESSION['__impersonate']);
        return;
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
