<?php

function mail_send(string $to, string $subject, string $bodyHtml): bool {
    $host = setting('smtp_host');
    if (!$host) {
        return @mail($to, $subject, strip_tags($bodyHtml), "From: " . (setting('smtp_from') ?: 'no-reply@localhost'));
    }
    $port     = (int) (setting('smtp_port') ?: 587);
    $user     = setting('smtp_user');
    $pass     = setting('smtp_pass');
    $from     = setting('smtp_from') ?: $user;
    $fromName = setting('smtp_from_name') ?: 'OTPVerify';
    $secure   = setting('smtp_secure') ?: 'tls';

    $remote = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
    $sock = @stream_socket_client($remote, $eno, $estr, 15);
    if (!$sock) { error_log("SMTP connect failed: $estr"); return false; }
    $read = function() use ($sock) { return fgets($sock, 1024); };
    $write = function($d) use ($sock) { fwrite($sock, $d . "\r\n"); };
    $read();
    $write('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
    while (($l = $read()) && substr($l, 3, 1) === '-') {}
    if ($secure === 'tls') {
        $write('STARTTLS');
        $read();
        @stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        $write('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
        while (($l = $read()) && substr($l, 3, 1) === '-') {}
    }
    if ($user) {
        $write('AUTH LOGIN'); $read();
        $write(base64_encode($user)); $read();
        $write(base64_encode((string) $pass)); $read();
    }
    $write('MAIL FROM:<' . $from . '>'); $read();
    $write('RCPT TO:<' . $to . '>'); $read();
    $write('DATA'); $read();
    $headers = "From: $fromName <$from>\r\nTo: $to\r\nSubject: $subject\r\nMIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n";
    fwrite($sock, $headers . "\r\n" . $bodyHtml . "\r\n.\r\n");
    $read();
    $write('QUIT');
    fclose($sock);
    return true;
}
