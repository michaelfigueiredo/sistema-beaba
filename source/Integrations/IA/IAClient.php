<?php
declare(strict_types=1);

namespace Source\Integrations\IA;

/**
 * Stub simples para integração com IA
 * 
 * Futuramente podemos implementar com APIs reais (OpenAI, etc).
 */
final class IAClient
{
    /**
     * Simula a geração de resposta da IA.
     *
     * @param string $mode   duvida | revisao | mini_trilha
     * @param string $prompt Texto enviado pelo aluno
     * @return string Resposta simulada
     */
    public function generate(string $mode, string $prompt): string
    {
        // TODO: implementar chamada real para API externa
        return "[IA Simulation][$mode] Resposta para: " . mb_substr($prompt, 0, 100);
    }
}
