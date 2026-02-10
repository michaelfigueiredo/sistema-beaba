<?php

namespace Source\Controllers\Admin;

use Source\Core\Controller;
use Source\Models\System\Report\ModelAccess;
use Source\Models\System\Report\ModelOnline;
use Source\Models\System\User\ModelUser;
use Source\Models\System\Auth\ModelAuth;

class Admin extends Controller
{
    /**
     * App Constructor
     */
    public function __construct()
    {

        parent::__construct(__DIR__ . "/../../../themes/" . CONF_VIEW_ADMIN . "/");

        // Define chave de sessão do Admin antes de verificar autenticação
        new ModelAuth("auth_admin");

        if (!$this->user = ModelAuth::user()) {
            redirect("/admin/login");
            exit();
        }

        if($this->user->role != ModelUser::$ROLE_ADMIN) {
            $this->message->error("Acesso negado.")->flash();
            redirect("admin/sair");
            exit();
        }

        // (new ModelAccess())->report();
        // (new ModelOnline())->report();
    }
}
