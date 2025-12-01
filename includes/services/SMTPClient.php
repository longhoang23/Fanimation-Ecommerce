<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class SMTPClient
{
    private string $host;
    private int $port;
    private string $username;
    private string $password;
    private bool $tls;
    private $socket = null;

    public function __construct(string $host, int $port, string $username, string $password, bool $tls = true)
    {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
        $this->tls = $tls;
    }

    public function send(string $to, string $subject, string $body, string $fromEmail, string $fromName = ''): bool
    {
        try {
            $this->connect();
            $this->authenticate();
            $this->sendMail($to, $subject, $body, $fromEmail, $fromName);
            $this->disconnect();
            return true;
        } catch (\Throwable $e) {
            error_log("SMTP Error: " . $e->getMessage());
            if ($this->socket) {
                $this->disconnect();
            }
            return false;
        }
    }

    private function connect(): void
    {
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);

        $this->socket = @stream_socket_client(
            "{$this->host}:{$this->port}",
            $errno,
            $errstr,
            30,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$this->socket) {
            throw new RuntimeException("Failed to connect to SMTP server: {$errstr} ({$errno})");
        }

        $this->readResponse();
    }

    private function authenticate(): void
    {
        $this->sendCommand("EHLO " . $this->host);
        
        if ($this->tls) {
            $this->sendCommand("STARTTLS");
            stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $this->sendCommand("EHLO " . $this->host);
        }

        $this->sendCommand("AUTH LOGIN");
        $this->sendCommand(base64_encode($this->username));
        $this->sendCommand(base64_encode($this->password));
    }

    private function sendMail(string $to, string $subject, string $body, string $fromEmail, string $fromName): void
    {
        $from = $fromName ? "{$fromName} <{$fromEmail}>" : $fromEmail;

        $this->sendCommand("MAIL FROM: <{$fromEmail}>");
        $this->sendCommand("RCPT TO: <{$to}>");
        $this->sendCommand("DATA");

        $message = "From: {$from}\r\n";
        $message .= "To: <{$to}>\r\n";
        $message .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
        $message .= "MIME-Version: 1.0\r\n";
        $message .= "Content-Type: text/html; charset=UTF-8\r\n";
        $message .= "\r\n";
        $message .= $body;
        $message .= "\r\n.\r\n";

        fwrite($this->socket, $message);
        $this->readResponse();
    }

    private function sendCommand(string $command): void
    {
        fwrite($this->socket, $command . "\r\n");
        $this->readResponse();
    }

    private function readResponse(): void
    {
        $response = '';
        while ($line = fgets($this->socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') {
                break;
            }
        }

        $code = (int) substr($response, 0, 3);
        if ($code >= 400) {
            throw new RuntimeException("SMTP Error: {$response}");
        }
    }

    private function disconnect(): void
    {
        if ($this->socket) {
            $this->sendCommand("QUIT");
            fclose($this->socket);
            $this->socket = null;
        }
    }
}

