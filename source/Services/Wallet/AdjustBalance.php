<?php
declare(strict_types=1);

namespace Source\Services\Wallet;

use Source\Core\Connect;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Transaction\ModelTransaction;
use Source\Services\Wallet\DTO\AdjustBalanceCommand;
use Source\Services\Wallet\DTO\AdjustBalanceResult;
use Source\Services\Wallet\Exceptions\AdjustBalanceException;
use Throwable;

/**
 * Caso de uso: Ajuste administrativo de DinDins
 */
final class AdjustBalance
{
    public function handle(AdjustBalanceCommand $command): AdjustBalanceResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            // 1. Buscar carteira
            $wallet = (new ModelWallet())->find("student_id = :s", "s={$command->studentId}")->fetch();
            if (!$wallet) {
                throw new AdjustBalanceException("Carteira não encontrada.");
            }

            // 2. Atualizar saldo
            $wallet->balance_ds += $command->deltaDs;
            if ($wallet->balance_ds < 0) {
                return new AdjustBalanceResult(
                    success: false,
                    newBalance: (float) $wallet->balance_ds,
                    message: "O ajuste deixaria o saldo negativo."
                );
            }

            if (!$wallet->save()) {
                throw new AdjustBalanceException("Erro ao atualizar saldo da carteira.");
            }

            // 3. Registrar transação
            $type = $command->deltaDs >= 0
                ? ModelTransaction::TYPE_EARNED
                : ModelTransaction::TYPE_SPENT;

            (new ModelTransaction())->bootstrap(
                wallet_id: $wallet->id,
                type: $type,
                amount_ds: abs($command->deltaDs),
                reason: ModelTransaction::REASON_ADMIN_ADJUSTMENT,
                meta: json_encode(["reason" => $command->reason], JSON_UNESCAPED_UNICODE)
            )?->save();

            $pdo->commit();

            return new AdjustBalanceResult(
                success: true,
                newBalance: (float) $wallet->balance_ds,
                message: "Ajuste realizado com sucesso."
            );

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw new AdjustBalanceException("Falha no ajuste: " . $e->getMessage(), 0, $e);
        }
    }
}
