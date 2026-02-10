<?php

namespace Source\Models\System\Report;

use Source\Core\Cookie;
use Source\Core\Model;
use Source\Core\Session;

/**
 * Responsável por controlar os acessos ao sistema
 * Quantidade de usuários por dia
 * Quantidade de páginas por dia
 * Quantidade de visualizações por dia
 * Access
 */
class ModelAccess extends Model
{

    public function __construct()
    {
        parent::__construct("sys_report_access", ["id"], ["users", "views", "pages"]);
    }

    /**
     * report
     * 
     * 
     * @return ModelAccess
     */
    public function report(): ModelAccess
    {

        // Retorna um relatório da data de hoje
        $find = $this->find("DATE(created_at) = DATE(now())")->fetch();

        // A sessão armazena a navegação
        // Caso o usuário feche o navegador e volte ao site, conseguimos ter controle sobre isso
        $session = new Session();

        // O cookie armazena o usuário
        // O usuário que acessou o sistema hoje recebe um cookie de 24h
        $cookie = new Cookie();

        $access = "access";

        // Ainda não tive visitas no site hoje
        if (!$find) {
            $this->users = 1;
            $this->views = 1;
            $this->pages = 1;

            $cookie->set($access, true, "86400");
            $session->set($access, true);
            $this->save();

            return $this;
        }

        // Verifica se o usuário já acessou o sistema hoje
        if (!$cookie->has($access)) {
            $find->users += 1;
            $cookie->set($access, true, "86400");
        }

        // Verifica o momento da navegação do usuário
        if (!$session->has($access)) {
            $find->views += 1;
            $session->set($access, true);
        }

        $find->pages += 1;
        $find->save();

        return $this;
    }
}
