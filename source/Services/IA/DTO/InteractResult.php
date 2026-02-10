<?php
declare(strict_types=1);

namespace Source\Services\IA\DTO;

/**
 * Resultado da interação com o Mentor IA
 */
final class InteractResult
{
    public function __construct(
        public bool $success,
        public int $interactionId,
        public int $creditsSpent,
        public string $status,
        public string $responsePreview,
        public string $message
    ) {}
}
