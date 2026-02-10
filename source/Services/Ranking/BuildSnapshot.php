<?php

declare(strict_types=1);

namespace Source\Services\Ranking;

use Source\Core\Connect;
use Source\Models\System\Ranking\ModelRankingSnapshot;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Attempt\ModelAttempt;
use Source\Services\Ranking\DTO\BuildSnapshotCommand;
use Source\Services\Ranking\DTO\BuildSnapshotResult;
use Source\Services\Ranking\Exceptions\BuildSnapshotException;

/**
 * Service BuildSnapshot
 * Gera snapshot de ranking (classe, escola ou municipal).
 */
final class BuildSnapshot
{
    /**
     * Executa a geração do snapshot
     *
     * @throws BuildSnapshotException
     */
    public function handle(BuildSnapshotCommand $command): BuildSnapshotResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            $scope     = $command->scope;
            $schoolId  = $command->schoolId;
            $classroomId = $command->classroomId;
            $period    = is_string($command->period)
                ? $command->period
                : $command->period->format("Y-m-d");

            // --- montar base dos alunos ---
            $students = [];

            if ($scope === ModelRankingSnapshot::SCOPE_CLASS) {
                if (empty($classroomId)) {
                    throw new BuildSnapshotException("O escopo de turma exige classroomId.");
                }
                $students = $pdo->query(
                    "SELECT s.id 
                     FROM students s
                     INNER JOIN enrollments e ON e.student_id = s.id
                     WHERE e.classroom_id = {$classroomId}"
                )->fetchAll(\PDO::FETCH_COLUMN);
            } elseif ($scope === ModelRankingSnapshot::SCOPE_SCHOOL) {
                $students = $pdo->query(
                    "SELECT id FROM students WHERE school_id = {$schoolId}"
                )->fetchAll(\PDO::FETCH_COLUMN);
            } elseif ($scope === ModelRankingSnapshot::SCOPE_MUNICIPAL) {
                // municipal = todos alunos do município (ou todas escolas)
                $students = $pdo->query("SELECT id FROM students")->fetchAll(\PDO::FETCH_COLUMN);
            } else {
                throw new BuildSnapshotException("Escopo inválido.");
            }

            if (empty($students)) {
                throw new BuildSnapshotException("Nenhum aluno encontrado para o escopo informado.");
            }

            // --- calcular métricas por aluno ---
            $ranking = [];
            foreach ($students as $sid) {
                // saldo da carteira
                $wallet = (new ModelWallet())->find("student_id = :sid", "sid={$sid}")->fetch();
                $balance = $wallet?->balance_ds ?? 0;

                // qtd provas aprovadas
                $attempts = (new ModelAttempt())->find(
                    "student_id = :sid AND passed = 1",
                    "sid={$sid}"
                )->count();

                $ranking[] = [
                    "student_id" => (int)$sid,
                    "balance_ds" => (float)$balance,
                    "exams_passed" => (int)$attempts,
                ];
            }

            // ordenar por balance_ds desc + exams_passed desc
            usort($ranking, function ($a, $b) {
                if ($a["balance_ds"] === $b["balance_ds"]) {
                    return $b["exams_passed"] <=> $a["exams_passed"];
                }
                return $b["balance_ds"] <=> $a["balance_ds"];
            });

            // --- persistir snapshot ---
            $snapshot = (new ModelRankingSnapshot())->bootstrap(
                $schoolId ?? 0,
                $scope,
                $period,
                json_encode($ranking, JSON_UNESCAPED_UNICODE)
            );

            if (!$snapshot || !$snapshot->save()) {
                throw new BuildSnapshotException("Erro ao salvar snapshot de ranking.");
            }

            $pdo->commit();

            return new BuildSnapshotResult(
                snapshotId: (int)$snapshot->id,
                count: count($ranking),
                message: "Snapshot de ranking gerado com sucesso."
            );
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw new BuildSnapshotException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
