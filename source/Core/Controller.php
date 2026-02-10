<?php

namespace Source\Core;

use Source\Support\Log;
use Source\Support\Seo;
use Source\Support\Message;
use Source\Models\ModelPermissions;
use Source\Models\System\User\ModelUser;

/**
 * INSHOCK | Class Connect [ Singleton Pattern ]
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Core
 */
class Controller
{
    /** @var View */
    protected $view;

    /** @var Message */
    protected $message;

    /** @var Message */
    protected $notice;

    /** @var Seo */
    protected $seo;

    /** @var ModelPermissions */
    protected $permission;

    /** @var string */
    protected $lgpd_key;

    /** @var ModelUser */
    protected $user;

    /** @var ModelAccount */
    protected $account;

    /** @var string */
    protected $template;

    /** @var Log */
    protected $logger;

    /** Templates */
    public static $TEMPLATE_FULL = "full";
    public static $TEMPLATE_BASIC = "basic";
    public static $TEMPLATE_DEDAULT = "default";

    /**
     * __construct function
     *
     * @param string $path
     */
    public function __construct(string $path)
    {

        date_default_timezone_set(CONF_TIMEZONE);

        $this->view = new View($path);
        $this->lgpd_key = CONF_LGPD_KEY;
        $this->logger = new Log(CONF_LOG_KEY);
        $this->message = new Message();
        $this->seo = new Seo();

    }

    
    /**
     * csrfValidate function
     *
     * @param array $data
     * @return void
     */
    protected function csrfValidate(array $data): bool
    {

        $error_message = "Erro ao enviar, favor usar o formulário, recarregue a página e tente novamente";

        if(empty($data)) {
            $this->message->error($error_message);
            return false;
        }

        if(empty($data["csrf"])) {
            $this->message->error($error_message);
            return false;
        }

        if(!csrf_verify($data)) {
            $this->message->error($error_message);
            return false;
        }

        return true;
    }
}
