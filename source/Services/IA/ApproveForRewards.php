<?php

declare(strict_types=1);

namespace Source\Services\IA;

use Exception;
use Source\Services\IA\DTO\ApproveForRewardsCommand;
use Source\Services\IA\DTO\ApproveForRewardsResult;
use Source\Services\IA\Exceptions\ApproveForRewardsException;
use Source\Models\System\Ia\ModelIaInteraction;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Transaction\ModelTransaction;
use Source\Core\Connect;

/**
 * Service ApproveForRewards
 * Aprova uma interação de IA e concede recompensa em D$
 */
final class ApproveForRewards
{
    public function handle(ApproveForRewardsCommand $command): ApproveForRewardsResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            $interaction = (new ModelIaInteraction())->findById($command->interactionId);
            if (!$interaction) {
                throw new ApproveForRewardsException("Interação não encontrada.");
            }

            if ($interaction->isRewarded()) {
                throw new ApproveForRewardsException("Esta interação já foi recompensada.");
            }

            if ($interaction->status !== ModelIaInteraction::STATUS_COMPLETED) {
                throw new ApproveForRewardsException("A interação precisa estar concluída para recompensa.");
            }

            // Recupera carteira
            $wallet = (new ModelWallet())->findByStudent($interaction->student_id);
            if (!$wallet) {
                throw new ApproveForRewardsException("Carteira do aluno não encontrada.");
            }

            // Define valor fixo ou configurável (exemplo: 50 D$)
            $earnedDs = 50;

            // Cria transação
            $transaction = (new ModelTransaction())->bootstrap(
                $wallet->id,
                ModelTransaction::TYPE_EARNED,
                $earnedDs,
                ModelTransaction::REASON_MISSION_REWARD,
                json_encode([
                    "interaction_id" => $interaction->id,
                    "reviewer_id"    => $command->reviewerId
                ])
            );

            if (!$transaction || !$transaction->save()) {
                throw new ApproveForRewardsException("Falha ao registrar transação.");
            }

            // Atualiza saldo
            $wallet->balance_ds = (float)$wallet->balance_ds + $earnedDs;
            if (!$wallet->save()) {
                throw new ApproveForRewardsException("Falha ao atualizar saldo da carteira.");
            }

            // Marca interação como recompensada
            if (!$interaction->markAsRewarded()) {
                throw new ApproveForRewardsException("Falha ao marcar interação como recompensada.");
            }

            $pdo->commit();

            return new ApproveForRewardsResult(
                success: true,
                earnedDs: $earnedDs,
                walletBalance: (float)$wallet->balance_ds,
                message: "Recompensa concedida com sucesso."
            );
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new ApproveForRewardsException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
