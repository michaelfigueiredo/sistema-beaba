<?php
// if (strpos(url(), "ocalhost") && CONF_MINIFY_ACTIVE) {


//     /**
//      * CSS
//      */
//     $minCSS = new MatthiasMullie\Minify\CSS();
//     $minCSS->add(__DIR__ . "/../../../shared/plugins/bootstrap/css/bootstrap.min.css");
//     // $minCSS->add(__DIR__ . "/../../../shared/styles/boot.css");
    
//     //shared css
//     $cssDir = scandir(__DIR__ . "/../../../shared/css");
//     foreach ($cssDir as $css) {
//         $cssFile = __DIR__ . "/../../../shared/css/{$css}";
//         if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
//             $minCSS->add($cssFile);
//         }
//     }

//     //theme CSS
//     $cssDir = scandir(__DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/assets/css");
//     foreach ($cssDir as $css) {
//         $cssFile = __DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/assets/css/{$css}";
//         if (is_file($cssFile) && pathinfo($cssFile)['extension'] == "css") {
//             $minCSS->add($cssFile);
//         }
//     }

//     //Minify CSS
//     $minCSS->minify(__DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/assets/style.css");

//     /**
//      * JS
//      */
//     $minJS = new MatthiasMullie\Minify\JS();
//     $minJS->add(__DIR__ . "/../../../shared/plugins/jquery/jquery.js");
//     $minJS->add(__DIR__ . "/../../../shared/plugins/jquery-form/jquery.form.js");
//     $minJS->add(__DIR__ . "/../../../shared/plugins/jquery-ui/jquery-ui.js");
//     $minJS->add(__DIR__ . "/../../../shared/plugins/jquery-mask/jquery.mask.js");
//     $minJS->add(__DIR__ . "/../../../shared/plugins/bootstrap/js/bootstrap.bundle.js");


//     // shared init js
//     $jsDir = scandir(__DIR__ . "/../../../shared/js/init");
//     foreach ($jsDir as $js) {
//         $jsFile = __DIR__ . "/../../../shared/js/init/{$js}";
//         if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
//             $minJS->add($jsFile);
//         }
//     }

//     // shared prototypes js
//     $jsDir = scandir(__DIR__ . "/../../../shared/js/prototypes");
//     foreach ($jsDir as $js) {
//         $jsFile = __DIR__ . "/../../../shared/js/prototypes/{$js}";
//         if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
//             $minJS->add($jsFile);
//         }
//     }

//     // shared plugins js
//     $jsDir = scandir(__DIR__ . "/../../../shared/js/plugins");
//     foreach ($jsDir as $js) {
//         $jsFile = __DIR__ . "/../../../shared/js/plugins/{$js}";
//         if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
//             $minJS->add($jsFile);
//         }
//     }

    
//     //theme js
//     $jsDir = scandir(__DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/assets/js");
//     foreach ($jsDir as $js) {
//         $jsFile = __DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/assets/js/{$js}";
//         if (is_file($jsFile) && pathinfo($jsFile)['extension'] == "js") {
//             $minJS->add($jsFile);
//         }
//     }

//     //Minify JS
//     $minJS->minify(__DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/assets/scripts.js");
// }
