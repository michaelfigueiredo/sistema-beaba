<?php

declare(strict_types=1);

namespace Source\Services\School;

use Exception;
use Source\Core\Connect;
use Source\Services\School\DTO\GrantIACreditsCommand;
use Source\Services\School\DTO\GrantIACreditsResult;
use Source\Services\School\Exceptions\GrantIACreditsException;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Ia\ModelIaCredit;

/**
 * Service GrantIACredits
 * Concede créditos IA em lote para alunos de uma escola
 */
final class GrantIACredits
{
    public function handle(GrantIACreditsCommand $command): GrantIACreditsResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        $processed = 0;
        $failures = [];

        try {
            foreach ($command->items as $item) {
                try {
                    $student = (new ModelStudent())->findById($item['studentId']);
                    if (!$student) {
                        throw new GrantIACreditsException("Aluno não encontrado.");
                    }

                    if ($student->school_id !== $command->schoolId) {
                        throw new GrantIACreditsException("Aluno não pertence à escola informada.");
                    }

                    $iaCredit = (new ModelIaCredit())->findByStudent($student->id);
                    if (!$iaCredit) {
                        $iaCredit = (new ModelIaCredit())->bootstrap($student->id, 0);
                        if (!$iaCredit->save()) {
                            throw new GrantIACreditsException("Não foi possível criar conta de créditos IA.");
                        }
                    }

                    $iaCredit->balance = (int)$iaCredit->balance + (int)$item['credits'];
                    if (!$iaCredit->save()) {
                        throw new GrantIACreditsException("Falha ao atualizar saldo de créditos IA.");
                    }

                    $processed++;
                } catch (Exception $inner) {
                    $failures[] = [
                        "studentId" => $item['studentId'],
                        "reason"    => $inner->getMessage()
                    ];
                }
            }

            $pdo->commit();

            return new GrantIACreditsResult(
                processed: $processed,
                failures: $failures,
                message: "Créditos processados: {$processed}, falhas: " . count($failures)
            );
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new GrantIACreditsException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
