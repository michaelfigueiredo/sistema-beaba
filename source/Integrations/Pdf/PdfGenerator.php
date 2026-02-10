<?php

declare(strict_types=1);

namespace Source\Integrations\Pdf;

use DateTimeInterface;

/**
 * Stub PdfGenerator
 * Simula geração de relatórios em PDF.
 */
class PdfGenerator
{
    /**
     * Gera relatório BNCC em PDF
     *
     * @param int $schoolId
     * @param DateTimeInterface $dateFrom
     * @param DateTimeInterface $dateTo
     * @param array $data Dados consolidados
     * @return string Conteúdo binário simulado do PDF
     */
    public function generateBNCCReport(
        int $schoolId,
        DateTimeInterface $dateFrom,
        DateTimeInterface $dateTo,
        array $data
    ): string {
        // Apenas simula binário de PDF
        return "%PDF-FAKE-BNCC school={$schoolId} from={$dateFrom->format('Y-m-d')} to={$dateTo->format('Y-m-d')}";
    }
}
