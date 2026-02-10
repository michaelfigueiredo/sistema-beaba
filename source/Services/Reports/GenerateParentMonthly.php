<?php

declare(strict_types=1);

namespace Source\Services\Reports;

use Exception;
use Source\Core\Connect;
use Source\Models\System\Report\ModelParentReport;
use Source\Models\System\Student\ModelStudent;
use Source\Integrations\Pdf\PdfGenerator;
use Source\Integrations\Storage\StorageClient;
use Source\Integrations\Mail\Mailer;
use Source\Integrations\WhatsApp\WhatsAppProvider;
use Source\Services\Reports\DTO\GenerateParentMonthlyCommand;
use Source\Services\Reports\DTO\GenerateParentMonthlyResult;
use Source\Services\Reports\Exceptions\GenerateParentMonthlyException;

/**
 * Gera relatórios mensais dos alunos e envia aos responsáveis
 */
final class GenerateParentMonthly
{
    public function __construct(
        private PdfGenerator $pdfGenerator,
        private StorageClient $storageClient,
        private Mailer $mailer,
        private WhatsAppProvider $whatsapp
    ) {
    }

    public function handle(GenerateParentMonthlyCommand $command): GenerateParentMonthlyResult
    {
        $generated = 0;
        $sent = 0;

        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            $studentModel = new ModelStudent();

            $students = $command->schoolId
                ? $studentModel->find("school_id = :sid", "sid={$command->schoolId}")->fetch(true)
                : $studentModel->find()->fetch(true);

            if (!$students) {
                throw new GenerateParentMonthlyException("Nenhum aluno encontrado para gerar relatórios.");
            }

            foreach ($students as $student) {
                // 1. Gera PDF fake
                $pdfContent = $this->pdfGenerator->generateBNCCReport(
                    (int)$student->school_id,
                    new \DateTimeImmutable("{$command->month}-01"),
                    new \DateTimeImmutable("{$command->month}-28"),
                    ["student" => $student->name]
                );

                // 2. Salva no storage
                $filePath = "reports/parent/{$student->id}-{$command->month}.pdf";
                $fileUrl = $this->storageClient->store($filePath, $pdfContent, "application/pdf");

                // 3. Registra em parent_reports
                $report = (new ModelParentReport())->bootstrap(
                    (int)$student->id,
                    $command->month,
                    $fileUrl
                );

                if ($report && $report->save()) {
                    $generated++;

                    // 4. Envia notificações aos responsáveis
                    if (method_exists($student, "guardians") && $student->guardians()) {
                        foreach ($student->guardians() as $guardian) {
                            $okMail = $this->mailer->send(
                                $guardian->email,
                                "Relatório mensal - {$student->name}",
                                "Segue o relatório: {$fileUrl}"
                            );
                            $okZap = $guardian->whatsapp
                                ? $this->whatsapp->send($guardian->whatsapp, "Relatório disponível: {$fileUrl}")
                                : true;

                            if ($okMail && $okZap) {
                                $sent++;
                            }
                        }
                    }
                }
            }

            $pdo->commit();
            return new GenerateParentMonthlyResult(true, $generated, $sent, "Relatórios processados com sucesso.");
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new GenerateParentMonthlyException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
