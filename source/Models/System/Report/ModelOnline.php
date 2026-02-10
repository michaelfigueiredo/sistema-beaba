<?php

namespace Source\Models\System\Report;

use Source\Core\Model;
use Source\Core\Session;
use Source\Models\System\Auth\ModelAuth;

/**
 * Responsável por controlar os acessos ao sistema
 * 
 * Class Online 
 * @package Source\Models\Report
 */

class ModelOnline extends Model
{

    /** @var int */
    private $session_time;

    /**
     * __construct
     *
     * @param integer $session_time
     */
    public function __construct(int $session_time = 20)
    {
        $this->session_time = $session_time;
        parent::__construct("sys_report_online", ["id"], ["ip", "url", "agent"]);
    }



    /**
     * findByActive
     *
     * @param boolean $count
     * @return array|int|null
     */
    public function findByActive(bool $count = false)
    {
        $find = $this->find("updated_at >= NOW() - INTERVAL {$this->session_time} MINUTE");
        if ($count) {
            return $find->count();
        }

        return $find->fetch(true);
    }

    /**
     * report
     *
     * @return ModelOnline
     */
    public function report(bool $clear = true): ModelOnline
    {

        $session = new Session();
        $online = "online";
        $auth_login = ModelAuth::$AUTH_LOGIN;

        if (!$session->has($online)) {
            $this->user_id = ($session->$auth_login ?? null);
            $this->url = (filter_input(INPUT_GET, "route", FILTER_SANITIZE_SPECIAL_CHARS) ?? "/");
            $this->ip = $_SERVER["REMOTE_ADDR"];
            $this->agent = $_SERVER["HTTP_USER_AGENT"];
            if(!$this->save()) {
                var_dump($this->fail());
                exit();
            }

            $session->set($online, $this->id);
            return $this;
        }
        
        $find = $this->findById($session->$online);

        if (!$find) {
            $session->unset($online);
            return $this;
        }

        $find->user = ($session->$auth_login ?? null);
        $find->url = (filter_input(INPUT_GET, "route", FILTER_SANITIZE_SPECIAL_CHARS) ?? "/");
        $find->pages += 1;
        $find->save();

        if ($clear) {
            $this->clear();
        }

        return $this;
    }

    /**
     * clear
     *
     * @return void
     */
    private function clear(): void
    {
        $this->delete("updated_at <= NOW() - INTERVAL {$this->session_time} MINUTE", null);
    }
}
