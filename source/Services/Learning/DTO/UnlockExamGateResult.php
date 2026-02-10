<?php
declare(strict_types=1);

namespace Source\Services\Learning\DTO;

/**
 * Result DTO do caso UnlockExamGate
 */
final class UnlockExamGateResult
{
    /**
     * @param bool $unlocked Se a prova está liberada
     * @param int[] $missingLessons IDs das aulas não concluídas
     */
    public function __construct(
        public readonly bool $unlocked,
        public readonly array $missingLessons
    ) {}
}
