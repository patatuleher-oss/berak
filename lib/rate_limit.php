<?php

function rate_limit_check(string $bucket, int $max, int $perSeconds): bool {
    $key = 'rl:' . $bucket . ':' . md5(client_ip());
    $now = time();
    $data = cache_get($key);
    if (!$data || ($data['reset'] ?? 0) < $now) {
        cache_set($key, ['count' => 1, 'reset' => $now + $perSeconds], $perSeconds);
        return true;
    }
    if ($data['count'] >= $max) return false;
    $data['count']++;
    cache_set($key, $data, max(1, $data['reset'] - $now));
    return true;
}

function rate_limit_or_die(string $bucket, int $max, int $perSeconds): void {
    if (!rate_limit_check($bucket, $max, $perSeconds)) {
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'json') || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            json_response(['error' => 'Too many requests'], 429);
        }
        abort(429, 'Too many requests. Slow down.');
    }
}
