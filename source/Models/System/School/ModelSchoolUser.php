<?php
namespace Source\Models\System\School;

use Source\Core\Model;
use Source\Models\System\User\ModelUser;

/**
 * Classe ModelSchoolUser
 *
 * Modelo pivô da relação muitos-para-muitos entre usuários e escolas.
 * Permite vincular, desvincular e consultar vínculos entre as tabelas.
 */
class ModelSchoolUser extends Model
{
    /**
     * Construtor do ModelSchoolUser
     */
    public function __construct()
    {
        // Campos obrigatórios: user_id, school_id
        parent::__construct("school_user", ["id"], ["user_id", "school_id"]);
    }

    /**
     * Preenche os campos do vínculo
     *
     * @param int $userId
     * @param int $schoolId
     * @return self|null
     */
    public function bootstrap(int $userId, int $schoolId): ?self
    {
        $this->user_id = $userId;
        $this->school_id = $schoolId;
        return $this;
    }

    /**
     * Cria vínculo entre usuário e escola
     * Evita duplicidade devido à constraint UNIQUE
     *
     * @param int $userId
     * @param int $schoolId
     * @return bool
     */
    public function attach(int $userId, int $schoolId): bool
    {
        $exists = $this->find("user_id = :u AND school_id = :s", "u={$userId}&s={$schoolId}", "id")
            ->fetch();
        if ($exists) {
            return true;
        }

        $relation = (new self())->bootstrap($userId, $schoolId);
        return (bool)$relation->save();
    }

    /**
     * Remove vínculo entre usuário e escola
     *
     * @param int $userId
     * @param int $schoolId
     * @return bool
     */
    public function detach(int $userId, int $schoolId): bool
    {
        $relation = $this->find("user_id = :u AND school_id = :s", "u={$userId}&s={$schoolId}", "id")
            ->fetch();

        if (!$relation) {
            return true;
        }

        return (bool)$relation->destroy();
    }

    /**
     * Retorna usuários vinculados a uma escola
     *
     * @param int $schoolId
     * @param bool $asModels true retorna objetos ModelUser, false retorna apenas IDs
     * @param string $columns colunas a serem selecionadas
     * @return array
     */
    public function usersBySchoolId(int $schoolId, bool $asModels = false, string $columns = "*"): array
    {
        $links = $this->find("school_id = :s", "s={$schoolId}", "user_id")->fetch(true);

        if (!$links) {
            return [];
        }

        $userIds = array_map(static function ($rel) {
            return (int)$rel->user_id;
        }, $links);

        if (!$asModels) {
            return $userIds;
        }

        $placeholders = [];
        $params = [];
        foreach ($userIds as $i => $id) {
            $key = "id{$i}";
            $placeholders[] = ":{$key}";
            $params[$key] = $id;
        }
        $in = implode(",", $placeholders);

        $userModel = new ModelUser();
        $users = $userModel->find("id IN ({$in})", http_build_query($params), $columns)->fetch(true);

        return $users ?? [];
    }

    /**
     * Retorna escolas vinculadas a um usuário
     *
     * @param int $userId
     * @param bool $asModels true retorna objetos ModelSchool, false retorna apenas IDs
     * @param string $columns colunas a serem selecionadas
     * @return array
     */
    public function schoolsByUserId(int $userId, bool $asModels = false, string $columns = "*"): array
    {
        $links = $this->find("user_id = :u", "u={$userId}", "school_id")->fetch(true);

        if (!$links) {
            return [];
        }

        $schoolIds = array_map(static function ($rel) {
            return (int)$rel->school_id;
        }, $links);

        if (!$asModels) {
            return $schoolIds;
        }

        $placeholders = [];
        $params = [];
        foreach ($schoolIds as $i => $id) {
            $key = "id{$i}";
            $placeholders[] = ":{$key}";
            $params[$key] = $id;
        }
        $in = implode(",", $placeholders);

        $schoolModel = new ModelSchool();
        $schools = $schoolModel->find("id IN ({$in})", http_build_query($params), $columns)->fetch(true);

        return $schools ?? [];
    }
}

