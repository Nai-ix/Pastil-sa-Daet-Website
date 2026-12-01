<?php
// Sends email through SMTP using PHP's cURL extension. Settings: config/mail.php
// Keep the real app password only in config/mail.php (Git ignores it).

function mail_settings(): ?array {
    $file = __DIR__ . '/../config/mail.php';
    return is_file($file) ? require $file : null;
}

function send_mail(array $cfg, string $to, string $subject, string $body): bool {
    $message = "Date: " . date(DATE_RFC2822) . "\r\n"
             . "From: Pastil sa Daet <{$cfg['username']}>\r\n"
             . "To: <$to>\r\n"
             . "Subject: $subject\r\n"
             . "MIME-Version: 1.0\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n\r\n"
             . str_replace("\n", "\r\n", $body) . "\r\n";

    $stream = fopen('php://temp', 'r+');
    fwrite($stream, $message);
    rewind($stream);

    $curl = curl_init("smtps://{$cfg['host']}:{$cfg['port']}");
    curl_setopt_array($curl, [
        CURLOPT_USERNAME   => $cfg['username'],
        CURLOPT_PASSWORD   => $cfg['password'],
        CURLOPT_MAIL_FROM  => "<{$cfg['username']}>",
        CURLOPT_MAIL_RCPT  => ["<$to>"],
        CURLOPT_UPLOAD     => true,
        CURLOPT_INFILE     => $stream,
        CURLOPT_TIMEOUT    => 20,
    ]);
    $sent = curl_exec($curl) !== false;
    if (!$sent) error_log('Mail error: ' . curl_error($curl));
    fclose($stream);
    return $sent;
}
