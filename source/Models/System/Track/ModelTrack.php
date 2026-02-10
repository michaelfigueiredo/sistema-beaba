<?php

namespace Source\Models\System\Track;

use Source\Core\Model;

/**
 * Class ModelTrack
 * Gerencia registros da tabela `tracks`
 *
 * Tabela: tracks
 * PK: id (BIGINT UNSIGNED AI)
 * UNIQUE: name
 */
class ModelTrack extends Model
{
    public function __construct()
    {
        parent::__construct("tracks", ["id"], ["name"]);
    }

    /**
     * Preenche dados principais da trilha
     */
    public function bootstrap(string $name): ?self
    {
        $name = trim($name);

        if ($name === "") {
            $this->message()->warning("O nome da trilha é obrigatório.");
            return null;
        }

        $this->name = $name;
        return $this;
    }

    /**
     * Busca por nome exato
     */
    public function findByName(string $name, string $columns = "*"): ?self
    {
        $name = trim($name);
        if ($name === "") {
            return null;
        }

        $find = $this->find("name = :name", "name={$name}", $columns);
        return $find->fetch();
    }

    /**
     * Listagem simples (ordem: mais recentes primeiro)
     */
    public function listAll(): ?array
    {
        return $this->find()->order("created_at DESC")->fetch(true);
    }

    /**
     * Persistência com validação mínima
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Informe o nome da trilha para continuar.");
            return false;
        }

        // garantir unicidade do nome
        if (!empty($this->id)) {
            $exists = $this->find("name = :name AND id != :id", "name={$this->name}&id={$this->id}", "id")->fetch();
            if ($exists) {
                $this->message()->warning("Já existe uma trilha com este nome.");
                return false;
            }
        } else {
            if ($this->findByName($this->name, "id")) {
                $this->message()->warning("Já existe uma trilha com este nome.");
                return false;
            }
        }

        return parent::save();
    }
}
