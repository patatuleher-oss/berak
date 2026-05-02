<?php

require_once PROVIDERS_PATH . '/registry.php';

/**
 * Search the master inventory.
 * Used by member order page and homepage live search.
 *
 * Service rows are GROUPED so a search like "gojek" returns at most N rows
 * (one per provider) instead of one per (service x country x provider).
 * The user picks service first → then country → then provider (per spec).
 */
function inventory_search_services(string $q, int $page = 1, int $perPage = 20): array {
    $page = max(1, $page);
    $offset = ($page - 1) * $perPage;
    $args = [];
    $where = "stock > 0";
    if ($q !== '') {
        $where .= " AND service_name LIKE ?";
        $args[] = '%' . $q . '%';
    }
    $sql = "
        SELECT service_slug, MAX(service_name) AS service_name,
               COUNT(DISTINCT country_slug) AS countries,
               MIN(price_usd) AS min_price,
               MAX(price_usd) AS max_price,
               SUM(stock)     AS total_stock
        FROM inventory_cache_master
        WHERE $where
        GROUP BY service_slug
        ORDER BY service_name ASC
    ";
    $stTotalSql = "SELECT COUNT(DISTINCT service_slug) FROM inventory_cache_master WHERE $where";
    $total = (int) db_value($stTotalSql, $args);

    $stArgs = $args;
    $stArgs[] = $perPage;
    $stArgs[] = $offset;
    $rows = db_all($sql . ' LIMIT ? OFFSET ?', $stArgs);
    return ['total' => $total, 'rows' => $rows, 'page' => $page, 'per_page' => $perPage, 'pages' => max(1, (int) ceil($total / $perPage))];
}

function inventory_countries_for_service(string $serviceSlug): array {
    return db_all(
        "SELECT country_slug, MAX(country_name) AS country_name,
                MIN(price_usd) AS min_price, SUM(stock) AS total_stock
         FROM inventory_cache_master
         WHERE service_slug=? AND stock > 0
         GROUP BY country_slug ORDER BY country_name ASC",
        [$serviceSlug]
    );
}

function inventory_providers_for(string $serviceSlug, string $countrySlug): array {
    return db_all(
        "SELECT * FROM inventory_cache_master
         WHERE service_slug=? AND country_slug=? AND stock > 0
         ORDER BY price_usd ASC, stock DESC",
        [$serviceSlug, $countrySlug]
    );
}

/** For homepage hero pricing table */
function inventory_top_services(int $limit = 3): array {
    return db_all(
        "SELECT service_slug, MAX(service_name) AS service_name,
                COUNT(DISTINCT country_slug) AS countries,
                MIN(price_usd) AS min_price, SUM(stock) AS total_stock
         FROM inventory_cache_master
         WHERE stock > 0
         GROUP BY service_slug
         ORDER BY total_stock DESC LIMIT " . (int) $limit
    );
}
