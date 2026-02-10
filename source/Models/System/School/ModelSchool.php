<?php
namespace Source\Models\System\School;

use Source\Core\Model;

/**
 * Class ModelSchool
 * @package Source\Models\System\School
 *
 * Modelo de escolas cadastradas
 */
class ModelSchool extends Model
{
    /**
     * ModelSchool constructor.
     */
    public function __construct()
    {
        parent::__construct("schools", ["id"], ["name"]);
    }

    /**
     * Bootstrap da escola
     */
    public function bootstrap(string $name): ?self
    {
        $this->name = trim($name);
        return $this;
    }

    /**
     * Lista todas as escolas
     */
    public function listAll(): ?array
    {
        return $this->find()->order("created_at DESC")->fetch(true);
    }

    /**
     * Busca escola por nome
     */
    public function findByName(string $name, string $columns = "*"): ?self
    {
        $find = $this->find("name = :name", "name={$name}", $columns);
        return $find->fetch();
    }
}
