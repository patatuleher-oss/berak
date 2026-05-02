<?php

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $cfg = $GLOBALS['config']['db'];
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $cfg['host'], $cfg['port'], $cfg['name'], $cfg['charset']
    );
    try {
        $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (Throwable $e) {
        if (!empty($GLOBALS['config']['app']['debug'])) {
            die('DB connection failed: ' . htmlspecialchars($e->getMessage()));
        }
        die('Database unavailable.');
    }
    return $pdo;
}

function db_query(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function db_one(string $sql, array $params = []): ?array {
    $row = db_query($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function db_all(string $sql, array $params = []): array {
    return db_query($sql, $params)->fetchAll();
}

function db_value(string $sql, array $params = []) {
    $st = db_query($sql, $params);
    $v = $st->fetchColumn();
    return $v === false ? null : $v;
}

function db_insert(string $table, array $data): int {
    $cols = array_keys($data);
    $placeholders = array_map(fn($c) => ':' . $c, $cols);
    $sql = sprintf(
        'INSERT INTO `%s` (`%s`) VALUES (%s)',
        $table,
        implode('`,`', $cols),
        implode(',', $placeholders)
    );
    db_query($sql, $data);
    return (int) db()->lastInsertId();
}

function db_update(string $table, array $data, array $where): int {
    $sets = [];
    $params = [];
    foreach ($data as $k => $v) {
        $sets[] = "`$k` = :s_$k";
        $params["s_$k"] = $v;
    }
    $conds = [];
    foreach ($where as $k => $v) {
        $conds[] = "`$k` = :w_$k";
        $params["w_$k"] = $v;
    }
    $sql = sprintf('UPDATE `%s` SET %s WHERE %s', $table, implode(',', $sets), implode(' AND ', $conds));
    return db_query($sql, $params)->rowCount();
}
