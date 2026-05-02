<?php

function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool {
    if (!is_post()) return true;
    $supplied = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($supplied) && hash_equals(csrf_token(), $supplied);
}

function csrf_require(): void {
    if (!csrf_check()) {
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            json_response(['error' => 'Invalid CSRF token'], 419);
        }
        abort(419, 'Invalid CSRF token. Refresh and try again.');
    }
}
