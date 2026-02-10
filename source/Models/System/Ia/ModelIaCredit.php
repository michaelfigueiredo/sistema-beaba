<?php

namespace Source\Models\System\Ia;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelIaCredit
 * Gerencia registros da tabela `ia_credits`
 *
 * Tabela: ia_credits
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 * UNIQUE: student_id
 */
class ModelIaCredit extends Model
{
    public function __construct()
    {
        parent::__construct("ia_credits", ["id"], ["student_id"]);
    }

    /**
     * Preenche dados principais do saldo IA
     */
    public function bootstrap(int $student_id, int $balance = 0): ?self
    {
        if ($balance < 0) {
            $this->message()->warning("O saldo de créditos IA não pode ser negativo.");
            return null;
        }

        $this->student_id = $student_id;
        $this->balance    = $balance;

        return $this;
    }

    /**
     * Relacionamento: aluno
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }
        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Busca crédito IA pelo aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?self
    {
        $find = $this->find("student_id = :student_id", "student_id={$student_id}", $columns);
        return $find->fetch();
    }

    /**
     * Adiciona créditos
     */
    public function credit(int $amount): bool
    {
        if ($amount <= 0) {
            $this->message()->warning("A quantidade de créditos a adicionar deve ser maior que zero.");
            return false;
        }

        $this->balance = (int)$this->balance + $amount;
        return $this->save();
    }

    /**
     * Consome créditos
     */
    public function debit(int $amount): bool
    {
        if ($amount <= 0) {
            $this->message()->warning("A quantidade de créditos a debitar deve ser maior que zero.");
            return false;
        }

        if ($this->balance < $amount) {
            $this->message()->warning("Saldo de créditos IA insuficiente.");
            return false;
        }

        $this->balance = (int)$this->balance - $amount;
        return $this->save();
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if ($this->balance < 0) {
            $this->message()->warning("O saldo de créditos IA não pode ser negativo.");
            return false;
        }

        // garantir unicidade por aluno
        if (!empty($this->id)) {
            $exists = $this->find(
                "student_id = :student_id AND id != :id",
                "student_id={$this->student_id}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Já existe um registro de créditos IA para este aluno.");
                return false;
            }
        } else {
            if ($this->findByStudent($this->student_id, "id")) {
                $this->message()->warning("Já existe um registro de créditos IA para este aluno.");
                return false;
            }
        }

        return parent::save();
    }
}
