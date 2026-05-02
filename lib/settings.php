<?php

function setting_all(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [];
    try {
        foreach (db_all('SELECT `key`,`value` FROM settings') as $r) {
            $cache[$r['key']] = $r['value'];
        }
    } catch (Throwable $e) {}
    return $cache;
}

function setting(string $key, $default = null) {
    $all = setting_all();
    return $all[$key] ?? $default;
}

function setting_set(string $key, $value): void {
    db_query(
        'INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)',
        [$key, (string) $value]
    );
    static $cache = null;
}

function setting_setMany(array $kv): void {
    foreach ($kv as $k => $v) setting_set($k, $v);
}
