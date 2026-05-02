<?php

function audit_log(string $type, string $message, array $context = [], ?int $userId = null): void {
    try {
        db_insert('audit_logs', [
            'user_id' => $userId ?? ($_SESSION['user_id'] ?? null),
            'type'    => substr($type, 0, 64),
            'message' => mb_substr($message, 0, 1000),
            'context' => json_encode($context, JSON_UNESCAPED_SLASHES),
            'ip'      => client_ip(),
            'ua'      => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    } catch (Throwable $e) {
        error_log('audit_log failed: ' . $e->getMessage());
    }
}
