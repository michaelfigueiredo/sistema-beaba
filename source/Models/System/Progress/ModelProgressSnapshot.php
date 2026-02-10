<?php

namespace Source\Models\System\Progress;

use Source\Core\Connect;
use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Module\ModelModule;

/**
 * Class ModelProgressSnapshot
 * Gerencia registros da tabela `progress_snapshots`
 *
 * Tabela: progress_snapshots
 * PK: (student_id, module_id) composto
 * FK: student_id -> students.id (CASCADE)
 * FK: module_id -> modules.id (CASCADE)
 */
class ModelProgressSnapshot extends Model
{
    public function __construct()
    {
        parent::__construct(
            "progress_snapshots",
            [],
            ["student_id", "module_id"]
        );
    }

    /**
     * Preenche dados principais do progresso
     */
    public function bootstrap(
        int $studentId,
        int $moduleId,
        int $lessonsDone = 0,
        int $examsPassed = 0,
        int $totalPoints = 0,
        float $progressPercent = 0.0,
        ?string $forecastEndAt = null,
        ?string $lastEventAt = null
    ): ?self {
        if ($lessonsDone < 0 || $examsPassed < 0 || $totalPoints < 0) {
            $this->message()->warning("Valores de progresso nao podem ser negativos.");
            return null;
        }

        $this->student_id = $studentId;
        $this->module_id = $moduleId;
        $this->lessons_done = $lessonsDone;
        $this->exams_passed = $examsPassed;
        $this->total_points = $totalPoints;
        $this->progress_percent = $progressPercent;
        $this->forecast_end_at = $forecastEndAt;
        $this->last_event_at = $lastEventAt;

        return $this;
    }

    /**
     * Ajusta metricas principais em lote
     */
    public function applyMetrics(
        int $lessonsDone,
        int $examsPassed,
        int $totalPoints,
        float $progressPercent,
        ?string $lastEventAt = null
    ): self {
        $this->lessons_done = max(0, $lessonsDone);
        $this->exams_passed = max(0, $examsPassed);
        $this->total_points = max(0, $totalPoints);
        $this->progress_percent = $progressPercent;
        $this->last_event_at = $lastEventAt;

        return $this;
    }

    /**
     * Atualiza a data do ultimo evento
     */
    public function touchLastEvent(?string $dateTime = null): self
    {
        $this->last_event_at = $dateTime ?? date("Y-m-d H:i:s");
        return $this;
    }

    /**
     * Relacionamento: aluno
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }

        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Relacionamento: modulo
     */
    public function module(): ?ModelModule
    {
        if (empty($this->module_id)) {
            return null;
        }

        return (new ModelModule())->findById($this->module_id);
    }

    /**
     * Busca progresso por aluno e modulo
     */
    public function findByStudentAndModule(int $studentId, int $moduleId, string $columns = "*"): ?self
    {
        $find = $this->find(
            "student_id = :student_id AND module_id = :module_id",
            "student_id={$studentId}&module_id={$moduleId}",
            $columns
        );

        return $find->fetch();
    }

    /**
     * Lista progressos por aluno
     */
    public function findByStudent(int $studentId, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$studentId}", $columns)
            ->order("progress_percent DESC, updated_at DESC")
            ->fetch(true);
    }

    /**
     * Atualiza progresso (incrementando)
     */
    public function incrementLessons(int $count = 1): bool
    {
        $this->lessons_done = max(0, (int)$this->lessons_done) + max(0, $count);
        return $this->save();
    }

    public function incrementExams(int $count = 1): bool
    {
        $this->exams_passed = max(0, (int)$this->exams_passed) + max(0, $count);
        return $this->save();
    }

    /**
     * Persistencia customizada (upsert)
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Informe estudante e modulo para salvar o progresso.");
            return false;
        }

        $lessonsDone = max(0, (int)($this->lessons_done ?? 0));
        $examsPassed = max(0, (int)($this->exams_passed ?? 0));
        $totalPoints = max(0, (int)($this->total_points ?? 0));

        $progressPercent = $this->progress_percent ?? 0.0;
        $progressPercent = (float)round($progressPercent, 2);
        $progressPercent = max(0.0, min(100.0, $progressPercent));

        $forecastEndAt = $this->forecast_end_at ?? null;
        $lastEventAt = $this->last_event_at ?? null;

        $query = "
            INSERT INTO progress_snapshots (
                student_id,
                module_id,
                lessons_done,
                exams_passed,
                total_points,
                progress_percent,
                forecast_end_at,
                last_event_at
            ) VALUES (
                :student_id,
                :module_id,
                :lessons_done,
                :exams_passed,
                :total_points,
                :progress_percent,
                :forecast_end_at,
                :last_event_at
            )
            ON DUPLICATE KEY UPDATE
                lessons_done = VALUES(lessons_done),
                exams_passed = VALUES(exams_passed),
                total_points = VALUES(total_points),
                progress_percent = VALUES(progress_percent),
                forecast_end_at = VALUES(forecast_end_at),
                last_event_at = VALUES(last_event_at)
        ";

        try {
            $stmt = Connect::getInstance()->prepare($query);
            $stmt->bindValue(":student_id", (int)$this->student_id, \PDO::PARAM_INT);
            $stmt->bindValue(":module_id", (int)$this->module_id, \PDO::PARAM_INT);
            $stmt->bindValue(":lessons_done", $lessonsDone, \PDO::PARAM_INT);
            $stmt->bindValue(":exams_passed", $examsPassed, \PDO::PARAM_INT);
            $stmt->bindValue(":total_points", $totalPoints, \PDO::PARAM_INT);
            $stmt->bindValue(":progress_percent", $progressPercent);

            if ($forecastEndAt) {
                $stmt->bindValue(":forecast_end_at", $forecastEndAt, \PDO::PARAM_STR);
            } else {
                $stmt->bindValue(":forecast_end_at", null, \PDO::PARAM_NULL);
            }

            if ($lastEventAt) {
                $stmt->bindValue(":last_event_at", $lastEventAt, \PDO::PARAM_STR);
            } else {
                $stmt->bindValue(":last_event_at", null, \PDO::PARAM_NULL);
            }

            $stmt->execute();
        } catch (\PDOException $exception) {
            $this->fail = $exception;
            $this->message()->error("Erro ao salvar progresso do estudante.");
            return false;
        }

        $fresh = $this->findByStudentAndModule((int)$this->student_id, (int)$this->module_id);
        if ($fresh) {
            $this->data = $fresh->data();
        }

        return true;
    }
}
