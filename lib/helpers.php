<?php

function e($s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string {
    $base = rtrim($GLOBALS['config']['app']['url'] ?? '', '/');
    if ($path === '' || $path === '/') return $base . '/';
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path, int $code = 302): void {
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)), true, $code);
    exit;
}

function json_response($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function input(string $key, $default = null) {
    if (isset($_POST[$key])) return $_POST[$key];
    if (isset($_GET[$key])) return $_GET[$key];
    return $default;
}

function input_post(string $key, $default = null) {
    return $_POST[$key] ?? $default;
}

function flash_set(string $key, string $msg): void {
    $_SESSION['_flash'][$key] = $msg;
}
function flash_get(string $key): ?string {
    $v = $_SESSION['_flash'][$key] ?? null;
    if ($v !== null) unset($_SESSION['_flash'][$key]);
    return $v;
}

function fmt_money($val, string $cur = 'USD'): string {
    return ($cur === 'USD' ? '$' : '') . number_format((float) $val, 2);
}

function nice_time(?string $dt): string {
    if (!$dt) return '-';
    $ts = strtotime($dt);
    if (!$ts) return '-';
    $diff = time() - $ts;
    if ($diff < 60) return $diff . 's ago';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    return date('Y-m-d', $ts);
}

function http_get(string $url, array $headers = [], int $timeout = 30): array {
    return http_request('GET', $url, null, $headers, $timeout);
}
function http_post(string $url, $body, array $headers = [], int $timeout = 30): array {
    return http_request('POST', $url, $body, $headers, $timeout);
}

function http_request(string $method, string $url, $body = null, array $headers = [], int $timeout = 30): array {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT      => 'OTPVerify/1.0',
    ]);
    if ($body !== null) {
        if (is_array($body)) {
            $hasJson = false;
            foreach ($headers as $h) {
                if (stripos($h, 'content-type:') === 0 && stripos($h, 'json') !== false) {
                    $hasJson = true; break;
                }
            }
            if ($hasJson) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            } else {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($body));
            }
        } else {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
    }
    if ($headers) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    $resp  = curl_exec($ch);
    $info  = curl_getinfo($ch);
    $err   = curl_error($ch);
    curl_close($ch);
    return [
        'ok'       => empty($err) && ($info['http_code'] ?? 0) < 500,
        'status'   => $info['http_code'] ?? 0,
        'body'     => $resp,
        'json'     => $resp ? json_decode((string) $resp, true) : null,
        'error'    => $err,
        'info'     => $info,
    ];
}

function random_token(int $bytes = 32): string {
    return bin2hex(random_bytes($bytes));
}

function slugify(string $str): string {
    $str = preg_replace('~[^\pL\d]+~u', '-', $str);
    $str = trim($str, '-');
    if (function_exists('iconv')) $str = iconv('utf-8', 'us-ascii//TRANSLIT', $str);
    $str = preg_replace('~[^-\w]+~', '', $str);
    return strtolower($str ?: bin2hex(random_bytes(4)));
}

function client_ip(): string {
    $k = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($k as $key) {
        if (!empty($_SERVER[$key])) {
            return explode(',', $_SERVER[$key])[0];
        }
    }
    return '0.0.0.0';
}

function view(string $name, array $data = []): void {
    extract($data, EXTR_SKIP);
    $file = VIEW_PATH . '/' . $name . '.php';
    if (!is_file($file)) { http_response_code(404); echo 'View not found.'; return; }
    require $file;
}

function layout(string $page, array $data = [], string $layoutFile = 'layout/public'): void {
    extract($data, EXTR_SKIP);
    $__page  = VIEW_PATH . '/' . $page . '.php';
    $__layout = VIEW_PATH . '/' . $layoutFile . '.php';
    ob_start();
    require $__page;
    $__content = ob_get_clean();
    require $__layout;
}

function abort(int $code, string $msg = ''): void {
    http_response_code($code);
    echo '<h1>' . $code . '</h1><p>' . e($msg) . '</p>';
    exit;
}

function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
