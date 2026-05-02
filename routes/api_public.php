<?php

require_once LIB_PATH . '/inventory.php';

$endpoint = preg_replace('~^/api/public/~', '', $path);

if ($endpoint === 'inventory') {
    rate_limit_or_die('pub_inv', 60, 60);
    $q = trim((string) ($_GET['q'] ?? ''));
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $limit = min(50, max(1, (int) ($_GET['limit'] ?? 20)));
    $res = inventory_search_services($q, $page, $limit);
    json_response($res);
}

http_response_code(404);
json_response(['error' => 'not found'], 404);
