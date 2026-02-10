<?php

declare(strict_types=1);

namespace Source\Services\Support;

use Source\Core\Connect;
use Source\Models\System\Support\ModelSupportTicket;
use Source\Services\Support\DTO\ReplyTicketCommand;
use Source\Services\Support\DTO\ReplyTicketResult;
use Source\Services\Support\Exceptions\ReplyTicketException;

/**
 * Service ReplyTicket
 * Adiciona resposta a um chamado de suporte existente
 */
final class ReplyTicket
{
    public function handle(ReplyTicketCommand $command): ReplyTicketResult
    {
        $pdo = Connect::getInstance();

        try {
            $pdo->beginTransaction();

            /** @var ModelSupportTicket|null $ticket */
            $ticket = (new ModelSupportTicket())->findById($command->ticketId);
            if (!$ticket) {
                throw new ReplyTicketException("Chamado não encontrado.");
            }

            // adicionar nova mensagem ao JSON existente
            $messages = [];
            if (!empty($ticket->messages) && is_json($ticket->messages)) {
                $messages = json_decode($ticket->messages, true);
            }

            $messages[] = [
                "author_id" => $command->authorId,
                "message"   => $command->message,
                "created_at"=> date("Y-m-d H:i:s"),
            ];

            $ticket->messages = json_encode($messages, JSON_UNESCAPED_UNICODE);

            // atualizar status se informado
            if (!empty($command->status)) {
                $ticket->status = $command->status;
            }

            if (!$ticket->save()) {
                throw new ReplyTicketException(
                    "Erro ao responder chamado: " . $ticket->message()->getText()
                );
            }

            $pdo->commit();

            return new ReplyTicketResult(
                success: true,
                status: $ticket->status,
                message: "Resposta adicionada com sucesso"
            );
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw new ReplyTicketException("Falha ao responder chamado: " . $e->getMessage(), 0, $e);
        }
    }
}
