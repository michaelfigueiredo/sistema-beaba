<?php

namespace Source\Models\System\Wallet;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelWallet
 * Gerencia registros da tabela `wallets`
 *
 * Tabela: wallets
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 * UNIQUE: student_id
 */
class ModelWallet extends Model
{
    public function __construct()
    {
        parent::__construct("wallets", ["id"], ["student_id"]);
    }

    /**
     * Preenche dados principais da carteira
     */
    public function bootstrap(int $student_id, float $balance_ds = 0.00): ?self
    {
        if ($balance_ds < 0) {
            $this->message()->warning("O saldo não pode ser negativo.");
            return null;
        }

        $this->student_id = $student_id;
        $this->balance_ds = number_format($balance_ds, 2, ".", "");

        return $this;
    }

    /**
     * Relacionamento: aluno dono da carteira
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }
        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Busca carteira pelo aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?self
    {
        $find = $this->find("student_id = :student_id", "student_id={$student_id}", $columns);
        return $find->fetch();
    }

    /**
     * Creditar valor em D$
     */
    public function credit(float $amount): bool
    {
        if ($amount <= 0) {
            $this->message()->warning("O valor a creditar deve ser maior que zero.");
            return false;
        }

        $this->balance_ds = (float)$this->balance_ds + $amount;
        return $this->save();
    }

    /**
     * Debitar valor em D$
     */
    public function debit(float $amount): bool
    {
        if ($amount <= 0) {
            $this->message()->warning("O valor a debitar deve ser maior que zero.");
            return false;
        }

        if ($this->balance_ds < $amount) {
            $this->message()->warning("Saldo insuficiente na carteira.");
            return false;
        }

        $this->balance_ds = (float)$this->balance_ds - $amount;
        return $this->save();
    }

    /**
     * Persistência com validação de saldo
     */
    public function save(): bool
    {
        if ($this->balance_ds < 0) {
            $this->message()->warning("O saldo não pode ser negativo.");
            return false;
        }

        // verificar unicidade por aluno
        if (!empty($this->id)) {
            $exists = $this->find(
                "student_id = :student_id AND id != :id",
                "student_id={$this->student_id}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Já existe uma carteira vinculada a este aluno.");
                return false;
            }
        } else {
            if ($this->findByStudent($this->student_id, "id")) {
                $this->message()->warning("Já existe uma carteira vinculada a este aluno.");
                return false;
            }
        }

        return parent::save();
    }
}
