<?php

declare(strict_types=1);

namespace Source\Integrations\Mail;

/**
 * Stub Mailer
 * Simula envio de e-mails.
 */
class Mailer
{
    /**
     * Envia um e-mail simples
     *
     * @param string $to
     * @param string $subject
     * @param string $body
     * @param array $attachments Lista de anexos [ [ 'name' => 'file.pdf', 'content' => '...binário...' ] ]
     * @return bool
     */
    public function send(string $to, string $subject, string $body, array $attachments = []): bool
    {
        // Apenas loga/envia fake
        echo "[Mailer] Enviando e-mail para {$to} com assunto '{$subject}'\n";
        return true;
    }
}
