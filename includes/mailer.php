<?php
/**
 * Lightweight SSL SMTP Mailer for Zoho Mail (Port 465).
 */
function sendSmtpMail(string $toEmail, string $subject, string $htmlBody, string $replyToEmail = '', string $replyToName = '', string $bccEmail = ''): array
{
    $host = 'smtp.zoho.in';
    $port = 465;
    $username = 'komal@punjabit.co.in';
    $password = 'Sachdeva123Punjab';
    $fromEmail = 'komal@punjabit.co.in';
    $fromName = 'Punjab IT CRM';

    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ],
    ]);

    $socket = @stream_socket_client(
        "ssl://{$host}:{$port}",
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT,
        $context
    );

    if (!$socket) {
        return ['success' => false, 'error' => "Connection failed: {$errstr} ({$errno})"];
    }

    $readResponse = static function ($sock): string {
        $data = '';
        while ($str = fgets($sock, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) === ' ') {
                break;
            }
        }
        return $data;
    };

    $sendCommand = static function ($sock, string $cmd, string $expectedCode) use ($readResponse): bool {
        fwrite($sock, $cmd . "\r\n");
        $resp = $readResponse($sock);
        return strpos($resp, $expectedCode) === 0;
    };

    $greeting = $readResponse($socket);
    if (strpos($greeting, '220') !== 0) {
        fclose($socket);
        return ['success' => false, 'error' => 'SMTP server did not greet properly.'];
    }

    if (!$sendCommand($socket, 'EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'), '250')) {
        fclose($socket);
        return ['success' => false, 'error' => 'EHLO failed.'];
    }

    if (!$sendCommand($socket, 'AUTH LOGIN', '334')) {
        fclose($socket);
        return ['success' => false, 'error' => 'AUTH LOGIN failed.'];
    }

    if (!$sendCommand($socket, base64_encode($username), '334')) {
        fclose($socket);
        return ['success' => false, 'error' => 'SMTP username rejected.'];
    }

    if (!$sendCommand($socket, base64_encode($password), '235')) {
        fclose($socket);
        return ['success' => false, 'error' => 'SMTP authentication failed.'];
    }

    if (!$sendCommand($socket, "MAIL FROM:<{$fromEmail}>", '250')) {
        fclose($socket);
        return ['success' => false, 'error' => 'MAIL FROM rejected.'];
    }

    if (!$sendCommand($socket, "RCPT TO:<{$toEmail}>", '250')) {
        fclose($socket);
        return ['success' => false, 'error' => 'RCPT TO rejected.'];
    }

    if ($bccEmail !== '' && !$sendCommand($socket, "RCPT TO:<{$bccEmail}>", '250')) {
        fclose($socket);
        return ['success' => false, 'error' => 'BCC RCPT TO rejected.'];
    }

    if (!$sendCommand($socket, 'DATA', '354')) {
        fclose($socket);
        return ['success' => false, 'error' => 'DATA command rejected.'];
    }

    $headers = [
        'Date: ' . date('r'),
        "From: \"{$fromName}\" <{$fromEmail}>",
        "To: <{$toEmail}>",
        'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];

    if ($replyToEmail !== '') {
        $safeReplyName = str_replace(["\r", "\n"], '', $replyToName);
        $headers[] = "Reply-To: \"{$safeReplyName}\" <{$replyToEmail}>";
    }

    $message = implode("\r\n", $headers) . "\r\n\r\n" . $htmlBody . "\r\n.";

    if (!$sendCommand($socket, $message, '250')) {
        fclose($socket);
        return ['success' => false, 'error' => 'Failed to send email body.'];
    }

    fwrite($socket, "QUIT\r\n");
    fclose($socket);

    return ['success' => true, 'error' => ''];
}
