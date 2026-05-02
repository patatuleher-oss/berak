<?php

require_once __DIR__ . '/Adapter.php';

function provider_load(string $code): ?Adapter {
    $row = db_one('SELECT * FROM providers WHERE code=?', [$code]);
    if (!$row) return null;
    $apiKey = (string) ($row['api_key'] ?? '');
    $cls = 'Provider_' . preg_replace('/[^a-z0-9]+/i', '', $code);
    $file = __DIR__ . '/' . $code . '.php';
    if (!is_file($file)) return null;
    require_once $file;
    if (!class_exists($cls)) return null;
    return new $cls($code, $row['name'], $apiKey);
}

function provider_all_enabled(): array {
    return db_all('SELECT * FROM providers WHERE enabled=1 ORDER BY priority ASC, code ASC');
}
