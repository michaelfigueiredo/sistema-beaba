<?php

declare(strict_types=1);

namespace Source\Services\Progress;

use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Support\Log;
use Source\Models\System\Progress\ModelProgressEvent;
use Source\Models\System\Wallet\ModelWallet;

/**
 * Servico responsavel por registrar o consumo da aula via player.
 */
class RecordLessonWatchService
{
    private const MIN_PERCENTAGE = 98.0;

    private LessonProgressService $lessonProgressService;

    public function __construct()
    {
        $this->lessonProgressService = new LessonProgressService();
    }

    /**
     * Trata o registro de progresso retornando payload padronizado.
     *
     * @param int   $studentId
     * @param int   $lessonId
     * @param float $progressPercent
     * @return array{http_code:int,payload:array}
     */
    /**
     * Trata o registro de progresso retornando payload padronizado.
     *
     * @param int   $studentId
     * @param int   $lessonId
     * @param float $progressPercent
     * @return array{http_code:int,payload:array}
     */
    public function handle(int $studentId, int $lessonId, float $progressPercent): array
    {


        if ($progressPercent < self::MIN_PERCENTAGE) {
            return [
                "http_code" => 200,
                "payload" => [
                    "success" => false,
                    "message" => "Progresso insuficiente para registro."
                ],
            ];
        }

        /** @var ModelLesson|null $lesson */
        $lesson = (new ModelLesson())->findById($lessonId);
        if (!$lesson) {
            return [
                "http_code" => 404,
                "payload" => [
                    "success" => false,
                    "message" => "Aula nao encontrada."
                ],
            ];
        }

        $completionExists = (new ModelLessonCompletion())
            ->find("student_id = :s AND lesson_id = :l", "s={$studentId}&l={$lessonId}")
            ->fetch() !== null;

        if ($completionExists) {
            return [
                "http_code" => 200,
                "payload" => [
                    "success" => true,
                    "already_completed" => true,
                    "message" => "Aula ja concluida anteriormente."
                ],
            ];
        }

        $completed = $this->lessonProgressService->markLessonCompleted($studentId, $lessonId);
        if (!$completed) {
            // log(string $message, array $data, string $type = "warning")
            (new Log(CONF_LOG_KEY))->log(
                "Nao foi possivel registrar a conclusao da aula.",
                [
                    "student_id" => $studentId,
                    "lesson_id" => $lessonId
                ]);

            return [
                "http_code" => 500,
                "payload" => [
                    "success" => false,
                    "message" => "Nao foi possivel registrar a conclusao da aula."
                ],
            ];
        }

        $rewardValue = $this->parseRewardValue($lesson->reward ?? null);

        $this->registerEvent(
            $studentId,
            (int)$lesson->module_id,
            $lessonId,
            $rewardValue
        );

        // Creditar DinDins na carteira do estudante
        $this->creditWallet($studentId, $rewardValue);

        return [
            "http_code" => 200,
            "payload" => [
                "success" => true,
                "already_completed" => false,
                "message" => "Progresso registrado com sucesso.",
                "reward" => $rewardValue
            ],
        ];
    }

    /**
     * Registra evento de progresso evitando duplicidade.
     */
    private function registerEvent(int $studentId, int $moduleId, int $lessonId, float $weight): void
    {
        $eventModel = new ModelProgressEvent();
        $existing = $eventModel
            ->find(
                "student_id = :s AND module_id = :m AND event_type = :t AND reference_id = :r",
                "s={$studentId}&m={$moduleId}&t=lesson_completed&r={$lessonId}"
            )
            ->fetch();

        if ($existing) {
            return;
        }

        $event = new ModelProgressEvent();
        $event->student_id = $studentId;
        $event->module_id = $moduleId;
        $event->event_type = "lesson_completed";
        $event->reference_id = $lessonId;
        $event->weight = $weight > 0 ? $weight : 1.0;
        $event->completed_at = date("Y-m-d H:i:s");
        $event->save();
    }

    /**
     * Converte recompensa textual em valor numerico.
     */
    private function parseRewardValue(?string $reward): float
    {
        $value = trim((string)$reward);
        if ($value === "") {
            return 0.0;
        }

        if (stripos($value, "D$") === 0) {
            $value = trim(substr($value, 2));
        }

        $value = str_replace([".", ","], ["", "."], $value);
        $numeric = preg_replace("/[^0-9\\.-]/", "", $value);

        return (float)$numeric;
    }

    /**
     * Credita DinDins na carteira do estudante.
     * Se a carteira não existir, cria uma nova.
     */
    private function creditWallet(int $studentId, float $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        $walletModel = new ModelWallet();
        $wallet = $walletModel->findByStudent($studentId);

        if (!$wallet) {
            // Criar nova carteira para o estudante
            $wallet = new ModelWallet();
            $wallet->bootstrap($studentId, $amount);
            $wallet->save();
        } else {
            // Creditar valor na carteira existente
            $wallet->credit($amount);
        }
    }
}


