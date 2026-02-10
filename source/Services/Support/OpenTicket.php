<?php

declare(strict_types=1);

namespace Source\Services\Support;

use Source\Core\Connect;
use Source\Models\System\Support\ModelSupportTicket;
use Source\Services\Support\DTO\OpenTicketCommand;
use Source\Services\Support\DTO\OpenTicketResult;
use Source\Services\Support\Exceptions\OpenTicketException;

/**
 * Service OpenTicket
 * Abre um chamado de suporte para a escola
 */
final class OpenTicket
{
    public function handle(OpenTicketCommand $command): OpenTicketResult
    {
        $pdo = Connect::getInstance();

        try {
            $pdo->beginTransaction();

            $ticket = (new ModelSupportTicket())->bootstrap(
                $command->schoolId,
                $command->requesterRole,
                $command->subject,
                $command->message
            );

            if (!$ticket || !$ticket->save()) {
                throw new OpenTicketException(
                    "Erro ao abrir chamado: " . ($ticket?->message()->getText() ?? "Desconhecido")
                );
            }

            $pdo->commit();

            return new OpenTicketResult(
                success: true,
                ticketId: (int) $ticket->id,
                message: "Chamado aberto com sucesso"
            );
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw new OpenTicketException("Falha ao abrir chamado: " . $e->getMessage(), 0, $e);
        }
    }
}
