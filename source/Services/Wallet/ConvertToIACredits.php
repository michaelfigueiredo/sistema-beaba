<?php
declare(strict_types=1);

namespace Source\Services\Wallet;

use Source\Core\Connect;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Transaction\ModelTransaction;
use Source\Models\System\Ia\ModelIaCredit;
use Source\Services\Wallet\DTO\ConvertToIACreditsCommand;
use Source\Services\Wallet\DTO\ConvertToIACreditsResult;
use Source\Services\Wallet\Exceptions\ConvertToIACreditsException;
use Throwable;

/**
 * Caso de uso: Converter DinDins em Créditos IA
 */
final class ConvertToIACredits
{
    private const DEFAULT_CONVERSION_RATE = 10; // Exemplo: 1 D$ = 10 créditos IA

    public function handle(ConvertToIACreditsCommand $command): ConvertToIACreditsResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            // 1. Carrega carteira
            $wallet = (new ModelWallet())->find("student_id = :s", "s={$command->studentId}")->fetch();
            if (!$wallet) {
                throw new ConvertToIACreditsException("Carteira não encontrada.");
            }

            if ($wallet->balance_ds < $command->amountDs) {
                return new ConvertToIACreditsResult(
                    success: false,
                    creditsAdded: 0,
                    walletBalance: (float) $wallet->balance_ds,
                    iaBalance: 0,
                    message: "Saldo insuficiente para conversão."
                );
            }

            // 2. Taxa de conversão
            $rate = self::DEFAULT_CONVERSION_RATE;
            $creditsToAdd = $command->amountDs * $rate;

            // 3. Débito na carteira
            $wallet->balance_ds -= $command->amountDs;
            if (!$wallet->save()) {
                throw new ConvertToIACreditsException("Erro ao debitar DinDins.");
            }

            (new ModelTransaction())->bootstrap(
                wallet_id: $wallet->id,
                type: ModelTransaction::TYPE_SPENT,
                amount_ds: $command->amountDs,
                reason: ModelTransaction::REASON_IA_CONVERSION,
                meta: json_encode(["rate" => $rate, "credits" => $creditsToAdd], JSON_UNESCAPED_UNICODE)
            )?->save();

            // 4. Creditar IA
            $iaCredit = (new ModelIaCredit())->find("student_id = :s", "s={$command->studentId}")->fetch();

            if (!$iaCredit) {
                $iaCredit = (new ModelIaCredit())->bootstrap(
                    student_id: $command->studentId,
                    balance: 0
                );
            }

            $iaCredit->balance += $creditsToAdd;
            if (!$iaCredit->save()) {
                throw new ConvertToIACreditsException("Erro ao creditar créditos IA.");
            }

            $pdo->commit();

            return new ConvertToIACreditsResult(
                success: true,
                creditsAdded: $creditsToAdd,
                walletBalance: (float) $wallet->balance_ds,
                iaBalance: (int) $iaCredit->balance,
                message: "Conversão realizada com sucesso."
            );

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw new ConvertToIACreditsException("Falha na conversão: " . $e->getMessage(), 0, $e);
        }
    }
}
