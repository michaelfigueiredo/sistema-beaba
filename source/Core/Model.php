<?php

namespace Source\Core;

use PDOException;
use Source\Core\Connect;
use Source\Support\Log;
use Source\Support\Message;

/**
 * INSHOCK | Class Connect [ Singleton Pattern ]
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Core
 */

abstract class Model
{
    /**
     * @var object|null
     * Variável que vai guardar os valores manipulados
     * */
    protected $data;

    /** @var \PDOException|null */
    protected $fail;

    /** @var Message|null */
    protected $message;

    /** @var Log */
    protected $logger;

    /** @var string */
    protected $query;

    /** @var string */
    protected $union;

    /** @var string|array */
    protected $params;

    /** @var string */
    protected $joins;

    /** @var string */
    protected $order;

    /** @var int */
    protected $limit;

    /** @var int */
    protected $offset;

    /** @var string */
    protected $group_by;


    /**
     * entity: Nome da tabela no banco de dados
     * @var string
     * */
    protected $entity;

    /**
     * protected: Colunas protegidas da base, não devem ser alteradas
     * @var array
     * */
    protected $protected;

    /**
     * required: Colunas obrigatórias da base
     * @var array
     * */
    protected $required;


    /** ===== Domínio: Status ===== */
    public static $STATUS_ACTIVE   = "active";
    public static $STATUS_INACTIVE = "inactive";

    /** @var array Lista de status legíveis */
    private static array $status_list = [];

    /**
     * Inicializador estático
     */
    public static function init(): void
    {
        if (empty(self::$status_list)) {
            self::$status_list = [
                self::$STATUS_ACTIVE   => 'Ativo',
                self::$STATUS_INACTIVE => 'Inativo',
            ];
        }
    }


    /**
     * Constructor
     * @param string $entity
     * @param array $protected
     * @param array $required
     */
    public function __construct(string $entity, array $protected, array $required)
    {
        $this->entity = $entity;
        $this->protected = array_merge($protected, ['created_at', "updated_at"]);
        $this->required = $required;
        $this->message = new Message();
        $this->logger = new Log();

        self::init();
    }


    /**
     *  __set: Método mágico que alimenta o data
     * @param [type] $name
     * @param [type] $value
     */
    public function __set($name, $value)
    {
        // se não existir ainda, cria stdClass
        if (empty($this->data)) {
            $this->data = new \stdClass();
        }

        if(empty($value)) {
            $this->data->$name = null;
        } else {
            // if(is_object(json_decode($value))) {
            //     $this->data->$name = json_decode($value);
            // } else {
            //     // atribui normalmente
            // }
            $this->data->$name = $value;
        }

    }
    /**
     * @param [type] $name
     * @return boolean
     */
    public function __isset($name)
    {
        return isset($this->data->$name);
    }

    /**
     *
     * @param [type] $name
     */
    public function __unset($name)
    {
        $this->data->$name = null;
        unset($this->data->$name);
    }

    /**
     *  __get: Método mágico que retorna as propriedades atribuídas ao data
     * @param [type] $name
     * @return void
     */
    public function __get($name)
    {
        return (gettype($this->data->$name) === "string") ? html_entity_decode($this->data->$name, ENT_QUOTES) : ($this->data->$name ?? null);
        // return ($this->data->$name ?? null);
    }


    /**
     * data: Retorna as propriedades armazenadas
     * @return object|null
     */
    public function data(): ?object
    {
        $data = (array)$this->data;
        $data_return = [];
        foreach ($data as $key => $element) {
            $data_return[$key] = (!empty($element)) ? (gettype($element) === "string" ? html_entity_decode($element, ENT_QUOTES) : $element) : $element;
        }

        return (object)$data_return;
    }


    /**
     * fail function
     * retorna os erros de execução
     * @return PDOException|null|string
     */
    public function fail()
    {
        return $this->fail;
    }



    /**
     * message: Retorna as mensagens de erro
     * @var Message|null
     */
    public function message(): ?Message
    {
        return $this->message;
    }


    /**
     * join function [DEPRECATED]
     *
     * @param string $entity
     * @param string $join_id
     * @return Model
     */
    public function join(string $entity, string $join_id): Model
    {
        $this->joins .= "INNER JOIN {$entity} ON {$entity}.id = {$this->entity}.{$join_id} ";
        return $this;
    }


    /**
     * innerJoin function
     *
     * @param string $join_entity
     * @param string $join_id
     * @param string $entity_id
     * @return Model
     */
    public function innerJoin(string $join_entity, string $join_id, string $entity_id = "id"): Model
    {
        $this->joins .= "INNER JOIN {$join_entity} ON {$this->entity}.{$entity_id} = {$join_entity}.{$join_id} ";
        return $this;
    }

    /**
     * leftJoin function
     *
     * @param string $join_entity
     * @param string $join_id
     * @param string $entity_id
     * @return Model
     */
    public function leftJoin(string $join_entity, string $join_id, string $entity_id = "id"): Model
    {
        $this->joins .= "LEFT JOIN {$join_entity} ON {$this->entity}.{$entity_id} = {$join_entity}.{$join_id} ";
        return $this;
    }


    /**
     * @param null|string $terms
     * @param null|string $params
     * @param string $columns
     * @return Model|mixed
     */
    public function find(?string $terms = null, ?string $params = null, string $columns = "*")
    {
        if ($terms) {
            $this->query = "SELECT {$columns} FROM {$this->entity} {$this->joins} WHERE {$terms}";
            if (!empty($this->union)) {
                $this->query = "SELECT {$columns} FROM {$this->entity} {$this->joins} WHERE {$terms} {$this->union} WHERE {$terms}";
            }
            parse_str($params ?? "", $this->params);
            return $this;
        }

        $this->query = "SELECT {$columns} FROM {$this->entity} {$this->joins} {$this->union}";
        return $this;
    }


    /**
     * @param null|string $terms
     * @param null|string $params
     * @param string $columns
     * @return Model|mixed
     */
    public function union(string $entity, string $columns)
    {
        $this->union = "UNION SELECT {$columns} FROM {$entity} ";
        return $this;
    }

    /**
     * @param int $id
     * @param string $columns
     * @return null|mixed|Model
     */
    public function findById(int $id, string $columns = "*"): ?Model
    {
        $find = $this->find("id = :id", "id={$id}", $columns);
        return $find->fetch();
    }

    /**
     * @param string $slug
     * @return Model|null
     */
    public function findBySlug(string $slug): ?Model
    {
        $find = $this->find("slug = :slug", "slug={$slug}");
        return $find->fetch();
    }


    /**
     * @param string $columnOrder
     * @return Model
     */
    public function order(string $columnOrder): Model
    {
        $this->order = " ORDER BY {$columnOrder}";
        return $this;
    }

    /**
     * @param int $limit
     * @return Model
     */
    public function limit(int $limit): Model
    {
        $this->limit = " LIMIT {$limit}";
        return $this;
    }

    /**
     * @param int $offset
     * @return Model
     */
    public function offset(int $offset): Model
    {
        $this->offset = " OFFSET {$offset}";
        return $this;
    }

    /**
     * group function
     *
     * Define a cláusula GROUP BY da consulta
     *
     * @param string $field
     * @return Model
     */
    public function group(string $field): Model
    {
        $this->group_by = " GROUP BY {$field}";
        return $this;
    }

    /**
     * @param bool $all
     * @return null|array|mixed|Model
     */
    public function fetch(bool $all = false, bool $in_array = false)
    {

        try {
            $stmt = Connect::getInstance()->prepare($this->query . $this->group_by . $this->order . $this->limit . $this->offset);
            $stmt->execute($this->params);

            if (!$stmt->rowCount()) {
                return null;
            }

            if ($in_array) {
                if ($all) {
                    return $stmt->fetchAll(\PDO::PARAM_STR);
                }

                return $stmt->fetch();
            }

            if ($all) {
                return $stmt->fetchAll(\PDO::FETCH_CLASS, static::class);
            }

            return $stmt->fetchObject(static::class);
        } catch (\PDOException $exception) {
            $this->fail = $exception;
            return null;
        }
    }


    /**
     * count: Retorna o número de registros de uma tabela
     * @return int
     */
    public function count(): int
    {
        $stmt = Connect::getInstance()->prepare($this->query);
        $stmt->execute($this->params);
        return $stmt->rowCount();
    }



    /**
     * create: Cria um registro na base utilizando o insert
     * @param array $data
     * @return int|null
     */
    protected function create(array $data): ?int
    {
        try {
            $columns = implode(", ", array_keys($data));
            $values = ":" . implode(", :", array_keys($data));

            $query = "INSERT INTO {$this->entity} ({$columns}) VALUES ({$values})";
            $stmt = Connect::getInstance()->prepare($query);
            $stmt->execute($this->filter($data));

            return Connect::getInstance()->lastInsertId();
        } catch (\PDOException $exception) {
            $this->fail = $exception;
            return null;
        }
    }



    /**
     * update: Atualiza o registro na base
     * @param array $data
     * @param string $terms
     * @param string $params
     * @return int|null
     */
    protected function update(array $data, string $terms, string $params): ?int
    {
        try {
            $dateSet = [];
            foreach ($data as $bind => $value) {
                $dateSet[] = "{$bind} = :{$bind}";
            }
            $dateSet = implode(", ", $dateSet);
            parse_str($params ?? "", $params);

            $query = "UPDATE {$this->entity} SET {$dateSet} WHERE {$terms}";
            $stmt = Connect::getInstance()->prepare($query);
            $stmt->execute($this->filter(array_merge($data, $params)));
            return ($stmt->rowCount() ?? 1);
        } catch (\PDOException $exception) {
            $this->fail = $exception;
            return null;
        }
    }



    /**
     * save: Persiste os dados na base verificando se o registro existe ou não
     * @return bool
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->fail = "Preencha todos os campos";
            $this->message->warning("Preencha todos os campos para continuar");
            return false;
        }

        /** Update */
        if (!empty($this->id)) {
            $id = $this->id;
            $this->update($this->safe(), "id = :id", "id={$id}");
            if ($this->fail()) {
                $this->message->error("Erro ao atualizar, verifique os dados");
                return false;
            }
        }

        /** Create */
        if (empty($this->id)) {
            $id = $this->create($this->safe());
            if ($this->fail()) {
                $this->message->error("Erro ao cadastrar, verifique os dados");
                return false;
            }
        }

        $this->data = $this->findById($id)->data();
        return true;
    }



    /**
     * lastId: Retorna o próximo id da tabela
     * @return int
     */
    public function lastId(): int
    {
        $query = "SELECT MAX(id) as maxId FROM {$this->entity}";
        return Connect::getInstance()->query($query)->fetch()->maxId + 1;
    }



    /**
     * delete: Executa a instrução DELETE para apagar registros na base
     * @param string $terms
     * @param null|string $params
     * @return bool
     */
    public function delete(string $terms, ?string $params): bool
    {
        try {
            $query = "DELETE FROM {$this->entity} WHERE {$terms}";
            $stmt = Connect::getInstance()->prepare($query);
            if ($params) {

                /** @var array */
                parse_str($params ?? "", $params);
                $stmt->execute($params);
                return true;
            }

            $stmt->execute();
            return true;
        } catch (\PDOException $exception) {
            $this->fail = $exception;
            return false;
        }
    }


    /**
     * destroy: Remove um registro da base
     * @return bool
     */
    public function destroy(): bool
    {
        if (empty($this->id)) {
            return false;
        }

        $destroy = $this->delete("id = :id", "id={$this->id}");
        return $destroy;
    }



    /**
     * safe: Elimina os parametros que não devem persistir na base
     * @return array|null
     */
    protected function safe(): ?array
    {
        $safe = (array)$this->data;
        foreach ($this->protected as $unset) {
            unset($safe[$unset]);
        }
        return $safe;
    }


    /**
     * filter: Aplica os filtros nos paramentros para não deixar códigos maliciosos entrarem na base
     * @param array $data
     * @return array
     */
    private function filter(array $data): array
    {
        $data_filter = [];
        foreach ($data as $key => $value) {
            $data_filter[$key] = (is_null($value) ? null : filter_var($value, FILTER_DEFAULT));
        }
        return $data_filter;
    }



    /**
     * required: Valida as informações obrigatórias enviadas pelo modelo
     * @return bool
     */
    protected function required(): bool
    {
        $data = (array)$this->data();

        foreach ($this->required as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }
        return true;
    }

    /**
     * getStatusList function
     *
     * @return void
     */
    public static function getStatusList()
    {
        return self::$status_list;
    }
}
