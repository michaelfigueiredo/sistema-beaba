<?php
declare(strict_types=1);

namespace Source\Services\IA;

use Source\Core\Connect;
use Source\Models\System\Ia\ModelIaCredit;
use Source\Models\System\Ia\ModelIaInteraction;
use Source\Services\IA\DTO\InteractCommand;
use Source\Services\IA\DTO\InteractResult;
use Source\Services\IA\Exceptions\InteractException;
use Throwable;

/**
 * Caso de uso: Interagir com Mentor IA
 */
final class Interact
{
    private \Source\Integrations\IA\IAClient $iaClient;

    public function __construct(\Source\Integrations\IA\IAClient $iaClient)
    {
        $this->iaClient = $iaClient;
    }

    public function handle(InteractCommand $command): InteractResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            // Normalizar prompt
            $prompt = trim($command->prompt);
            if ($prompt === "") {
                throw new InteractException("O prompt não pode ser vazio.");
            }

            // Buscar créditos do aluno
            $credits = (new ModelIaCredit())->find("student_id = :s", "s={$command->studentId}")->fetch();
            if (!$credits || $credits->balance <= 0) {
                return new InteractResult(false, 0, 0, "failed", "", "Créditos insuficientes.");
            }

            // Consome 1 crédito por interação
            $credits->balance -= 1;
            if (!$credits->save()) {
                throw new InteractException("Falha ao debitar créditos.");
            }

            // Chama IA externa
            $response = $this->iaClient->generate($command->mode, $prompt);

            // Flags de segurança (simplificado)
            $flags = [];
            if (stripos($response, "dinheiro real") !== false) {
                $flags[] = "Conteúdo sensível detectado";
            }

            // Cria registro da interação
            $interaction = (new ModelIaInteraction())->bootstrap(
                student_id: $command->studentId,
                mode: $command->mode,
                credits_spent: 1,
                tokens: strlen($prompt),
                status: "completed",
                guardrail_flags: !empty($flags) ? json_encode($flags, JSON_UNESCAPED_UNICODE) : null
            );

            if (!$interaction || !$interaction->save()) {
                throw new InteractException("Falha ao registrar interação.");
            }

            $pdo->commit();

            return new InteractResult(
                success: true,
                interactionId: (int)$interaction->id,
                creditsSpent: 1,
                status: "completed",
                responsePreview: mb_substr($response, 0, 200) . "...",
                message: "Interação registrada com sucesso."
            );

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw new InteractException("Erro na interação: " . $e->getMessage(), 0, $e);
        }
    }
}
