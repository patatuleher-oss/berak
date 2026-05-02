<?php

function cache_redis(): ?Redis {
    static $r = null;
    static $checked = false;
    if ($checked) return $r;
    $checked = true;
    $cfg = $GLOBALS['config']['redis'] ?? [];
    if (empty($cfg['enabled']) || !class_exists('Redis')) return null;
    try {
        $r = new Redis();
        $r->connect($cfg['host'], (int) $cfg['port'], 1.0);
    } catch (Throwable $e) {
        $r = null;
    }
    return $r;
}

function cache_get(string $key) {
    $cfg = $GLOBALS['config']['redis'] ?? [];
    $prefix = $cfg['prefix'] ?? '';
    $r = cache_redis();
    if ($r) {
        $v = $r->get($prefix . $key);
        return $v === false ? null : json_decode($v, true);
    }
    $file = ROOT_PATH . '/storage/cache/' . md5($key) . '.cache';
    if (!is_file($file)) return null;
    $data = @file_get_contents($file);
    if (!$data) return null;
    $obj = json_decode($data, true);
    if (!$obj || ($obj['expires'] ?? 0) < time()) {
        @unlink($file);
        return null;
    }
    return $obj['value'];
}

function cache_set(string $key, $value, int $ttl = 300): void {
    $cfg = $GLOBALS['config']['redis'] ?? [];
    $prefix = $cfg['prefix'] ?? '';
    $r = cache_redis();
    if ($r) {
        $r->setex($prefix . $key, $ttl, json_encode($value));
        return;
    }
    $file = ROOT_PATH . '/storage/cache/' . md5($key) . '.cache';
    @file_put_contents($file, json_encode(['expires' => time() + $ttl, 'value' => $value]), LOCK_EX);
}

function cache_del(string $key): void {
    $cfg = $GLOBALS['config']['redis'] ?? [];
    $prefix = $cfg['prefix'] ?? '';
    $r = cache_redis();
    if ($r) {
        $r->del($prefix . $key);
        return;
    }
    @unlink(ROOT_PATH . '/storage/cache/' . md5($key) . '.cache');
}
