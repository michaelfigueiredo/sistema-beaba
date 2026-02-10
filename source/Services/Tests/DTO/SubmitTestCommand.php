<?php

declare(strict_types=1);

namespace Source\Services\Tests\DTO;

/**
 * Comando para submeter um teste de absorção
 */
final readonly class SubmitTestCommand
{
    /**
     * @param int   $moduleId   ID do módulo
     * @param int   $studentId  ID do estudante
     * @param array $answers    Respostas do teste [question_id => answer_id]
     */
    public function __construct(
        public int $moduleId,
        public int $studentId,
        public array $answers
    ) {
    }
}
