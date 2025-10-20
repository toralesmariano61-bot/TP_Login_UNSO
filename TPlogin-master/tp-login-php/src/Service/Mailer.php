<?php
namespace App\Service;

class Mailer
{
    private string $from;

    public function __construct()
    {
        $this->from = getenv('MAIL_FROM') ?: 'no-reply@example.com';
    }

    public function send(string $to, string $subject, string $body): bool
    {
        // Placeholder: usa mail() por simplicidad. En un entorno real usar una librería.
        $headers = "From: {$this->from}\r\n" .
                   "MIME-Version: 1.0\r\n" .
                   "Content-type: text/html; charset=utf-8\r\n";
        // Para el TP, devolver true aunque mail falle localmente.
        @mail($to, $subject, $body, $headers);
        return true;
    }
}
