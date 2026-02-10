<?php
declare(strict_types=1);

namespace Source\Services\IA\DTO;

/**
 * Command para interação com o Mentor IA
 */
final class InteractCommand
{
    public function __construct(
        public int $studentId,
        public string $mode,   // duvida | revisao | mini_trilha
        public string $prompt
    ) {}
}
