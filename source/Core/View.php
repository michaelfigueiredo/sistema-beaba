<?php

namespace Source\Core;

use League\Plates\Engine;

/**
 * INSHOCK | Class Connect [ Singleton Pattern ]
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Core
 */
class View
{

    /**
     * Undocumented variable
     *
     * @var [type]
     */
    private $view;

    /**
     * Undocumented function
     *
     * @param [type] $path
     * @param [type] $extension
     */
    public function __construct(string $path = CONF_VIEW_PATH, string $extension = CONF_VIEW_EXT)
    {

        $this->view = new Engine($path, $extension);
    }

    /**
     * Undocumented function
     *
     * @param string $name
     * @param string $path
     * @return View
     */
    public function path(string $name, string $path): View
    {

        $this->view->addFolder($name, $path);
        return $this;
    }

    /**
     * Undocumented function
     *
     * @param string $template_name
     * @param array $data
     * @return string
     */
    public function render(string $template_name, array $data): string
    {
        return $this->view->render($template_name, $data);
    }

    /**
     * Undocumented function
     *
     * @return Engine
     */
    public function view(): Engine
    {
        return $this->view;
    }
}
