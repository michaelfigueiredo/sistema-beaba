<?php

declare(strict_types=1);

namespace Source\Services\Reports;

use DateTimeInterface;
use Exception;
use Source\Services\Reports\DTO\GenerateEngagementCommand;
use Source\Services\Reports\DTO\GenerateEngagementResult;
use Source\Services\Reports\Exceptions\GenerateEngagementException;
use Source\Models\System\Engagement\ModelEngagement;

/**
 * Service GenerateEngagement
 * Gera agregados de engajamento (diário/semanal/mensal)
 */
final class GenerateEngagement
{
    public function handle(GenerateEngagementCommand $command): GenerateEngagementResult
    {
        try {
            // monta filtro de datas
            $terms = "date BETWEEN :date_from AND :date_to";
            $params = [
                "date_from" => $command->dateFrom->format("Y-m-d"),
                "date_to"   => $command->dateTo->format("Y-m-d"),
            ];

            // filtra por escola se informado
            if (!empty($command->schoolId)) {
                $terms .= " AND student_id IN (SELECT id FROM students WHERE school_id = :school_id)";
                $params["school_id"] = $command->schoolId;
            }

            $engagements = (new ModelEngagement())
                ->find($terms, http_build_query($params))
                ->fetch(true);

            $rows = $engagements ? count($engagements) : 0;

            return new GenerateEngagementResult(
                rows: $rows,
                message: "Engajamento gerado para {$command->period}, total de {$rows} alunos processados."
            );
        } catch (Exception $e) {
            throw new GenerateEngagementException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
