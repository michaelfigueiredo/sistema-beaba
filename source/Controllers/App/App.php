<?php

namespace Source\Controllers\App;

use Source\Core\Controller;
use Source\Models\System\Auth\ModelAuth;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\Report\ModelAccess;
use Source\Models\System\Report\ModelOnline;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\User\ModelUser;

class App extends Controller
{

    public $admin_access = null;
    public $student = null;
    public $school = null;
    public $guardian = null;
    
    /**
     * App Constructor
     */
    public function __construct()
    {

        parent::__construct(__DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/");

        /** @var ModelUser $this->user */
        if (!$this->user = ModelAuth::user()) {
            redirect("/app/login");
            exit();
        }

        $this->guardian = (new ModelGuardian())->findByEmail($this->user->email);
        if (empty($this->guardian)) {
            $this->guardian = new \stdClass();
            $this->guardian->id = $this->user->id;
            $this->guardian->name = $this->user->name;
            $this->guardian->student_id = $this->user->id; // Estudante usa seu próprio ID
        }

        // Carrega dados do estudante e responsável para qualquer usuário autenticado
        $this->student = (new ModelStudent())->find("id = :id", "id={$this->guardian->student_id}")->fetch();
        if (empty($this->student)) {
            $this->student = new \stdClass();
            $this->student->id = $this->user->id;
            $this->student->name = $this->user->name;
        }

        


        // (new ModelAccess())->report();
        // (new ModelOnline())->report();
    }
}
