<?php
declare(strict_types=1);

namespace Source\Services\Exams\DTO;

/**
 * Command DTO para submissão de exame
 */
final class SubmitExamCommand
{
    /**
     * @param int $attemptId ID da tentativa
     * @param array $answers Respostas submetidas pelo aluno
     */
    public function __construct(
        public readonly int $attemptId,
        public readonly array $answers
    ) {}
}
