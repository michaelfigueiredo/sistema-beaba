<?php
if (strpos(url(), "localhost") && CONF_MINIFY_ACTIVE) {

    /**
     * CSS
     */
    $minCSS = new MatthiasMullie\Minify\CSS();

    //design system CSS
    $cssDir = scandir(__DIR__ . "/../../../shared/designsystem");
    foreach ($cssDir as $css) {
        $cssFile = __DIR__ . "/../../../shared/designsystem/{$css}";
        if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
            $minCSS->add($cssFile);
        }
    }

    //theme CSS
    $cssDir = scandir(__DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/assets/css");
    foreach ($cssDir as $css) {
        $cssFile = __DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/assets/css/{$css}";
        if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
            $minCSS->add($cssFile);
        }
    }

    //Minify CSS
    $minCSS->minify(__DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/assets/style.css");

    // /**
    //  * JS
    //  */
    $minJS = new MatthiasMullie\Minify\JS();

    //design system JS
    $jsDir = scandir(__DIR__ . "/../../../shared/designsystem");
    foreach ($jsDir as $js) {
        $jsFile = __DIR__ . "/../../../shared/designsystem/{$js}";
        if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
            $minJS->add($jsFile);
        }
    }

    //theme JS
    $jsDir = scandir(__DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/assets/js");
    foreach ($jsDir as $js) {
        $jsFile = __DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/assets/js/{$js}";
        if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
            $minJS->add($jsFile);
        }
    }

    //Minify JS
    $minJS->minify(__DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/assets/scripts.js");
}
