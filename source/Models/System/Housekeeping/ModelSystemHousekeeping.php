<?php

namespace Source\Models\System\Housekeeping;

use Source\Core\Model;

/**
 * Class ModelSystemHousekeeping
 * Stub para limpeza de registros antigos (logs, sessões, arquivos temporários).
 *
 * ⚠️ Este modelo deve ser expandido futuramente com as tabelas/estruturas reais
 * que precisam de manutenção.
 */
class ModelSystemHousekeeping extends Model
{
    public function __construct()
    {
        // Não temos uma tabela específica de housekeeping, por isso deixamos genérico.
        parent::__construct("system_housekeeping", ["id"], []);
    }

    /**
     * Limpa registros/arquivos mais antigos que o limite de dias
     *
     * @param int $days Quantidade de dias a manter
     * @return int Quantidade de registros/arquivos removidos
     */
    public function pruneOlderThan(int $days): int
    {
        // ⚠️ Implementação real deve remover de:
        // - logs antigos
        // - sessões expiradas
        // - arquivos temporários
        // Por enquanto, apenas simulação:
        
        // Exemplo fake: quantidade de itens "removidos"
        $removed = random_int(1, 50);

        // Poderíamos logar aqui, se existir logger
        return $removed;
    }
}
