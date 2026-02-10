<?php
declare(strict_types=1);

namespace Source\Services\Learning;

use DateTimeImmutable;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Engagement\ModelEngagement;
use Source\Services\Learning\DTO\RecordMaterialDownloadCommand;
use Source\Services\Learning\DTO\RecordMaterialDownloadResult;
use Source\Services\Learning\Exceptions\RecordMaterialDownloadException;
use Throwable;

/**
 * Caso de uso: Registrar download de material de uma aula
 */
final class RecordMaterialDownload
{
    public function handle(RecordMaterialDownloadCommand $command): RecordMaterialDownloadResult
    {
        try {
            // 1. Verifica se aula existe
            $lesson = (new ModelLesson())->findById($command->lessonId);
            if (!$lesson) {
                throw new RecordMaterialDownloadException("Aula não encontrada.");
            }

            // 2. Cria registro de engajamento
            $engagement = (new ModelEngagement())->bootstrap(
                $command->studentId,
                (new DateTimeImmutable())->format("Y-m-d"),
                30 // contabiliza como 30s de engajamento simbólico
            );

            if (!$engagement || !$engagement->save()) {
                throw new RecordMaterialDownloadException("Falha ao registrar download.");
            }

            return new RecordMaterialDownloadResult(true);

        } catch (Throwable $e) {
            throw new RecordMaterialDownloadException(
                "Erro ao registrar download: " . $e->getMessage(),
                0,
                $e
            );
        }
    }
}
