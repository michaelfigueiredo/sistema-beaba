<?php

declare(strict_types=1);

namespace Source\Integrations\WhatsApp;

/**
 * Stub WhatsAppProvider
 * Simula envio de mensagens via WhatsApp.
 */
class WhatsAppProvider
{
    /**
     * Envia mensagem de WhatsApp
     *
     * @param string $phone Número do destinatário (ex: +5511999999999)
     * @param string $message Texto da mensagem
     * @return bool
     */
    public function send(string $phone, string $message): bool
    {
        // Apenas simula envio
        echo "[WhatsApp] Enviando mensagem para {$phone}: {$message}\n";
        return true;
    }
}
