<?php

namespace Source\Controllers\Web;

use Source\Core\Controller;
use Source\Core\Cookie;
use Source\Models\System\Report\ModelAccess;
use Source\Models\System\Report\ModelOnline;

class Web extends Controller
{

    public function __construct()
    {
        $theme_path = __DIR__ . "/../../../themes/" . CONF_VIEW_WEB . "/";
        parent::__construct($theme_path);

        // (new ModelAccess())->report();
        // (new ModelOnline())->report();
    }

    /**
     * home function
     *
     * @return void
     */
    public function home(): void
    {

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Preparando a geração de hoje",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg"),
        );

        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["lgpd"] = Cookie::has(CONF_LGPD_KEY);
        $params["message"] = flash();

        echo $this->view->render("home", $params);
    }


    /**
     * construction function
     *
     * @return void
     */
    public function construction()
    {
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - " . CONF_SITE_TITLE,
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg"),
        );

        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["lgpd"] = Cookie::has(CONF_LGPD_KEY);
        $params["message"] = flash();

        echo $this->view->render("construction", $params);
    }

}
