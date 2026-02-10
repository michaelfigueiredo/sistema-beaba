<?php

namespace Source\Support\Permissions;

class Permission
{

    /** @var mixed */
    private $data;

    /** @var array */
    private $levels = ["CLIENT", "BASIC", "FULL"];

    /** @var mixed */
    private $level;

    /**
     * __set function
     *
     * @param [type] $name
     * @param [type] $value
     * @return void
     */
    public function __set($name, $value): void
    {
        if (empty($this->data)) {
            $this->data = new \stdClass();
        }

        $this->data->$name = $value;
    }

    /**
     * __get function
     *
     * @param [type] $name
     * @return string
     */
    public function __get($name): string
    {
        return $this->data->$name;
    }

    /**
     * level function
     *
     * @param [type] $level
     * @return integer
     */
    public function level($level = null): int
    {
        if (!in_array($level, $this->levels)) {
            // url("/sair");
        }

        if (!empty($level)) {
            $this->level = $level;
        }

        return $this->level;
    }

    /**
     * itsAllowed function
     *
     * @param [type] $area
     * @param [type] $action
     * @return boolean|null
     */
    public function itsAllowed($area, $action): ?bool
    {
        return in_array($this->level, $this->$area->$action);
    }

    /**
     * data function
     *
     * @param [type] $data
     * @return string
     */
    public function data($data = null): string
    {
        if (!empty($data)) {
            $this->data = $data;
        }
        return $this->data;
    }
}
