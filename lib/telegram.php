<?php

function tg_send_alert(string $event, string $message): void {
    $tokens = json_decode((string) setting('tg_alerts'), true) ?: [];
    if (!in_array($event, $tokens, true) && !in_array('all', $tokens, true)) {
        return;
    }
    $bot   = setting('tg_bot_token');
    $chat  = setting('tg_chat_id');
    if (!$bot || !$chat) return;
    $url = "https://api.telegram.org/bot{$bot}/sendMessage";
    @http_post($url, [
        'chat_id'    => $chat,
        'text'       => "[$event] $message",
        'parse_mode' => 'HTML',
    ], [], 5);
}
