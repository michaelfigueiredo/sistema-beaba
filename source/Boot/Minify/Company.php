<?php
if (strpos(url(), "ocalhost") && CONF_MINIFY_ACTIVE) {

    /**
     * CSS
     */
    $minCSS = new MatthiasMullie\Minify\CSS();

    $minCSS->add(__DIR__ . "/../../../shared/admlite/adminlte.css");
    // $minCSS->add(__DIR__ . "/../../../shared/plugins/summernote/summernote-bs4.min.css");
    $minCSS->add(__DIR__ . "/../../../shared/plugins/bootstrap/css/bootstrap.min.css");
    $minCSS->add(__DIR__ . "/../../../shared/plugins/datatables-bs4/datatables.min.css");
    $minCSS->add(__DIR__ . "/../../../shared/plugins/toastr/toastr.min.css");
    $minCSS->add(__DIR__ . "/../../../shared/plugins/chart.js/Chart.min.css");

    //shared css
    $cssDir = scandir(__DIR__ . "/../../../shared/admlite");
    foreach ($cssDir as $css) {
        $cssFile = __DIR__ . "/../../../shared/admlite/{$css}";
        if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
            $minCSS->add($cssFile);
        }
    }

    //shared css
    $cssDir = scandir(__DIR__ . "/../../../shared/css");
    foreach ($cssDir as $css) {
        $cssFile = __DIR__ . "/../../../shared/css/{$css}";
        if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
            $minCSS->add($cssFile);
        }
    }

    //theme CSS
    $cssDir = scandir(__DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/assets/css");
    foreach ($cssDir as $css) {
        $cssFile = __DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/assets/css/{$css}";
        if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
            $minCSS->add($cssFile);
        }
    }

    //Minify CSS
    $minCSS->minify(__DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/assets/style.css");

    // /**
    //  * JS
    //  */
    $minJS = new MatthiasMullie\Minify\JS();
    $minJS->add(__DIR__ . "/../../../shared/plugins/jquery/jquery.min.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/jquery-form/jquery.form.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/jquery-ui/jquery-ui.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/jquery-mask/jquery.mask.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/bootstrap/js/bootstrap.bundle.min.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/datatables-bs4/datatables.min.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/toastr/toastr.min.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/chart.js/Chart.min.js");
    $minJS->add(__DIR__ . "/../../../shared/admlite/adminlte.js");
    
    // $minJS->add(__DIR__ . "/../../../shared/plugins/summernote/summernote-bs4.min.js");
    $minJS->add(__DIR__ . "/../../../shared/plugins/highcharts/highcharts.js");

    // shared init js
    $jsDir = scandir(__DIR__ . "/../../../shared/js/init");
    foreach ($jsDir as $js) {
        $jsFile = __DIR__ . "/../../../shared/js/init/{$js}";
        if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
            $minJS->add($jsFile);
        }
    }

    // shared prototypes js
    $jsDir = scandir(__DIR__ . "/../../../shared/js/prototypes");
    foreach ($jsDir as $js) {
        $jsFile = __DIR__ . "/../../../shared/js/prototypes/{$js}";
        if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
            $minJS->add($jsFile);
        }
    }

    // shared plugins js
    $jsDir = scandir(__DIR__ . "/../../../shared/js/plugins");
    foreach ($jsDir as $js) {
        $jsFile = __DIR__ . "/../../../shared/js/plugins/{$js}";
        if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
            $minJS->add($jsFile);
        }
    }

    //theme main JS
    $jsDir = scandir(__DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/assets/js");
    foreach ($jsDir as $js) {
        $jsFile = __DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/assets/js/{$js}";
        if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
            $minJS->add($jsFile);
        }
    }

    //Minify JS
    $minJS->minify(__DIR__ . "/../../../themes/" . CONF_VIEW_COMPANY . "/assets/scripts.js");
}
