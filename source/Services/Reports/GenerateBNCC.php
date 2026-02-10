<?php

declare(strict_types=1);

namespace Source\Services\Reports;

use Exception;
use DateTimeInterface;
use Source\Services\Reports\DTO\GenerateBNCCCommand;
use Source\Services\Reports\DTO\GenerateBNCCResult;
use Source\Services\Reports\Exceptions\GenerateBNCCException;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Progress\ModelProgressSnapshot;
use Source\Integrations\Storage\StorageClient;
use Source\Integrations\Pdf\PdfGenerator;

/**
 * Service GenerateBNCC
 * Consolida BNCC/ENEF por período e escola e exporta relatório
 */
final class GenerateBNCC
{
    public function __construct(
        private readonly StorageClient $storage,
        private readonly PdfGenerator $pdf
    ) {
    }

    public function handle(GenerateBNCCCommand $command): GenerateBNCCResult
    {
        try {
            // Buscar módulos da escola (com BNCC)
            $modules = (new ModelModule())
                ->find("bncc_objectives IS NOT NULL", null)
                ->fetch(true);

            if (!$modules) {
                return new GenerateBNCCResult(
                    fileUrl: '',
                    message: "Nenhum módulo BNCC encontrado no período informado."
                );
            }

            $rows = [];

            foreach ($modules as $module) {
                // progresso por módulo e aluno dentro da escola
                $progress = (new ModelProgressSnapshot())
                    ->find(
                        "module_id = :module_id AND student_id IN (
                            SELECT id FROM students WHERE school_id = :school_id
                        )",
                        "module_id={$module->id}&school_id={$command->schoolId}"
                    )
                    ->fetch(true);

                $rows[] = [
                    "module"     => $module->title,
                    "objectives" => $module->bncc_objectives,
                    "students"   => $progress ? count($progress) : 0,
                    "done"       => $progress ? array_sum(array_map(fn($p) => (int)$p->lessons_done, $progress)) : 0,
                    "exams"      => $progress ? array_sum(array_map(fn($p) => (int)$p->exams_passed, $progress)) : 0,
                ];
            }

            // Gera PDF consolidado
            $pdfContent = $this->pdf->generateBNCCReport(
                schoolId: $command->schoolId,
                dateFrom: $command->dateFrom,
                dateTo: $command->dateTo,
                data: $rows
            );

            $filePath = "reports/bncc/bncc_{$command->schoolId}_" . date("Ym") . ".pdf";
            $url = $this->storage->store($filePath, $pdfContent, 'application/pdf');

            return new GenerateBNCCResult(
                fileUrl: $url,
                message: "Relatório BNCC/ENEF gerado com sucesso."
            );
        } catch (Exception $e) {
            throw new GenerateBNCCException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
