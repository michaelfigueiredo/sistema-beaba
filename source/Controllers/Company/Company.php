<?php

namespace Source\Controllers\Company;

use Source\Core\Controller;
use Source\Models\System\Auth\ModelAuth;
use Source\Models\System\User\ModelUser;
use Source\Models\System\Report\ModelAccess;
use Source\Models\System\Report\ModelOnline;

/**
 * Client class
 */
class Company extends Controller
{

    public $school;

    /**
     * App Constructor
     */
    public function __construct()
    {
        parent::__construct(__DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/");

        // Define chave de sessão do Company antes de verificar autenticação
        new ModelAuth("auth_company");

        /** Verifica se o usuário esta logado */
        /** @var ModelUser $user */
        if (!$this->user = ModelAuth::user()) {
            redirect("/painel/login");
            exit();
        }

        if($this->user->role != 'admin' && $this->user->role != 'gestor_escola') {
            $this->message->error("Acesso negado.")->flash();
            redirect("painel/sair");
            exit();
        }

        $this->school = ModelAuth::school();

        // (new ModelAccess())->report();
        // (new ModelOnline())->report();

    }
}
