<?php

use Source\Core\Cookie;
// use Source\Models\System\Settings\ModelSettings;

/**
 * PROJECT URLs
 */
$url_site_base = $_SERVER['HTTP_HOST'];
$url_site = "https://" . $url_site_base;
define("CONF_URL_TEST", "https://localhost/beabadodindin/sistema-claude-v2");
define("CONF_URL_BASE", $url_site);
define("CONF_URL_ADMIN", "/admin");
define("CONF_URL_ERROR", "/404");

/**
 * DATABASE
 */

if ($_SERVER['HTTP_HOST'] == "localhost") {
    
    // Base de dados local
    define("CONF_DB_HOST", "localhost");
    define("CONF_DB_USER", "root");
    define("CONF_DB_PASS", "");
    define("CONF_DB_NAME", "db_beabadodindin_via");

    /** BREVO / SENDGRID SMTP */
    define("CONF_MAIL_HOST", getenv("CONF_MAIL_HOST") ?: "smtp-relay.brevo.com");
    define("CONF_MAIL_USER", getenv("CONF_MAIL_USER") ?: "your-email@example.com");
    define("CONF_MAIL_PASS", getenv("CONF_MAIL_PASS") ?: "your-password");
    define("CONF_MAIL_SENDER", ["name" => getenv("CONF_MAIL_NAME") ?: "Beabá Do Dindin", "address" => getenv("CONF_MAIL_ADDRESS") ?: "no-reply@example.com"]);
    define("CONF_MAIL_SUPPORT", getenv("CONF_MAIL_SUPPORT") ?: "support@example.com");
    define("CONF_MAIL_ADM", getenv("CONF_MAIL_ADM") ?: "admin@example.com");


    /**
     * PAGAR.ME
     */
    define("CONF_PAGARME_MODE", getenv("CONF_PAGARME_MODE") ?: "test");
    define("CONF_PAGARME_TEST", getenv("CONF_PAGARME_TEST") ?: "sk_test_your_key");
    define("CONF_PAGARME_BACK", CONF_URL_BASE . "/pay/callback");
    define("CONF_PAGARME_TIME_PIX", "680400");

    /**
     * CIELO
     */
    // define("CONF_CIELO_MODE", "test");
    // define("CONF_CIELO_TEST_MERCHANT_ID", "0132968b-02da-45d1-a7d1-e5612b6a184e");
    // define("CONF_CIELO_TEST_MERCHANT_KEY", "WGIVFOMLZKTDEELCXWWXIXCXIFUNYDAYWODNAQZP");
    // define("CONF_CIELO_BACK", CONF_URL_BASE . "/pay/callback");

    define("CONF_FACEBOOK_DOMAIN_VERIFICATION", "");

} else {

    // Base de dados online
    define("CONF_DB_HOST", getenv("CONF_DB_HOST") ?: "localhost");
    define("CONF_DB_USER", getenv("CONF_DB_USER") ?: "user");
    define("CONF_DB_PASS", getenv("CONF_DB_PASS") ?: "password");
    define("CONF_DB_NAME", getenv("CONF_DB_NAME") ?: "database");

    // Configurações do SMTP online
    define("CONF_MAIL_HOST", getenv("CONF_MAIL_HOST") ?: "smtp.example.com");
    define("CONF_MAIL_USER", getenv("CONF_MAIL_USER") ?: "no-reply@example.com");
    define("CONF_MAIL_PASS", getenv("CONF_MAIL_PASS") ?: "password");
    define("CONF_MAIL_SENDER", ["name" => getenv("CONF_MAIL_NAME") ?: "Beabá Do Dindin", "address" => getenv("CONF_MAIL_ADDRESS") ?: "no-reply@example.com"]);
    define("CONF_MAIL_SUPPORT", getenv("CONF_MAIL_SUPPORT") ?: "support@example.com");
    define("CONF_MAIL_ADM", getenv("CONF_MAIL_ADM") ?: "admin@example.com");

    /**
     * PAGAR.ME
     */
    define("CONF_PAGARME_MODE", getenv("CONF_PAGARME_MODE") ?: "live");
    define("CONF_PAGARME_LIVE", getenv("CONF_PAGARME_LIVE") ?: "sk_live_your_key");
    define("CONF_PAGARME_BACK", CONF_URL_BASE . "/pay/callback");
    define("CONF_PAGARME_TIME_PIX", "680400");

    /**
     * CIELO
     */
    // define("CONF_CIELO_MODE", "live");
    // define("CONF_CIELO_TEST_MERCHANT_ID", "");
    // define("CONF_CIELO_TEST_MERCHANT_KEY", "");
    // define("CONF_CIELO_LIVE", "");
    // define("CONF_CIELO_BACK", CONF_URL_BASE . "/pay/callback");

    define("CONF_FACEBOOK_DOMAIN_VERIFICATION", "");
  
}

// $settings = (new ModelSettings())->find()->fetch(true);
// if(!empty($settings)) {
//     foreach ($settings as $key => $value) {
//         define($value->conf_name, $value->status);
//     }
// }


/**
 * PROJECT DOMAIN
 */
define("CONF_DOMAIN_BASE", $url_site_base);
define("CONF_DOMAIN_TEST", "localhost");
define("CONF_DOMAIN_ADMIN_BASE", "{$url_site_base}/admin");
define("CONF_DOMAIN_ADMIN_TEST", "localhost/beabadodindin/sistema-claude-v2/admin");
define("CONF_DOMAIN_APP_BASE", "{$url_site_base}/app");
define("CONF_DOMAIN_APP_TEST", "localhost/beabadodindin/sistema-claude-v2/app");

/**
 * SITE
 */
define("CONF_SITE_NAME", "Beabá Do Dindin");
define("CONF_SITE_TITLE", "");
define("CONF_SITE_DESC", "");
define("CONF_SITE_LANG", "pt_BR");
define("CONF_SITE_DOMAIN", $url_site_base);

/**
 * RECOVERY
 */
define("CONF_RECOVERY_NAME", getenv("CONF_RECOVERY_NAME") ?: "Support Team");
define("CONF_RECOVERY_EMAIL", getenv("CONF_RECOVERY_EMAIL") ?: "support@example.com");


/**
 * LANGUAGE
 */
$language_cookie = new Cookie();
if(!$language_cookie->has("language")) {
    define("CONF_SITE_LANG_DEFAULT", "pt");
} else {
    define("CONF_SITE_LANG_DEFAULT", $language_cookie->get("language"));
}

/**
 * SOCIAL
 */
define("CONF_SOCIAL_TWITTER_CREATOR", "@");
define("CONF_SOCIAL_TWITTER_PUBLISHER", "@");
define("CONF_SOCIAL_FACEBOOK_APP", "");
define("CONF_SOCIAL_FACEBOOK_PAGE", "");
define("CONF_SOCIAL_FACEBOOK_AUTHOR", "");
define("CONF_SOCIAL_INSTAGRAM_PAGE", "");
define("CONF_SOCIAL_YOUTUBE_PAGE", "");

/**
 * LGPD
 */
define("CONF_LGPD_KEY", "lgpd");

/**
 * DATES
 */
define("CONF_DATE_BR", "d/m/Y H:i:s");
define("CONF_DATE_SHORT", "d/m/Y");
define("CONF_DATE_APP", "Y-m-d H:i:s");
define("CONF_TIMEZONE", "America/Sao_Paulo");

/**
 * PASSWORD
 */
define("CONF_PASSWD_MIN_LEN", 8);
define("CONF_PASSWD_MAX_LEN", 40);
define("CONF_PASSWD_ALGO", PASSWORD_DEFAULT);
define("CONF_PASSWD_OPTION", ["cost" => 10]);

/**
 * CRYPT KEY
 */
define("CONF_CRYPT_KEY", "Car@5#42KD66@DLA44lklskDS");

/**
 * VIEW
 */
define("CONF_VIEW_PATH", __DIR__ . "/../../shared/views");
define("CONF_VIEW_EXT", "php");
define("CONF_VIEW_ADMIN", "inshock-admin");
define("CONF_VIEW_APP", "inshock-app");
define("CONF_VIEW_AUTH", "inshock-auth");
define("CONF_VIEW_COMPANY", "inshock-company");
define("CONF_VIEW_ERROR", "inshock-error");
define("CONF_VIEW_WEB", "inshock-web");
define("CONF_VIEW_DEFAULT", "inshock-default");



/**
 * UPLOAD
 */
define("CONF_UPLOAD_DIR", "storage");
define("CONF_UPLOAD_IMAGE_DIR", "images");
define("CONF_UPLOAD_FILE_DIR", "files");
define("CONF_UPLOAD_MEDIA_DIR", "medias");

/**
 * IMAGES
 */
define("CONF_IMAGE_CACHE", CONF_UPLOAD_DIR . "/" . CONF_UPLOAD_IMAGE_DIR . "/cache");
define("CONF_IMAGE_SIZE", 2000);
define("CONF_IMAGE_QUALITY", ["jpg" => 75, "png" => 5]);

/**
 * MAIL
 */
define("CONF_MAIL_PORT", "587");
define("CONF_MAIL_OPTION_LANG", "br");
define("CONF_MAIL_OPTION_HTML", true);
define("CONF_MAIL_OPTION_AUTH", true);
define("CONF_MAIL_OPTION_SECURE", false);
// define("CONF_MAIL_OPTION_SECURE", "tls");
define("CONF_MAIL_OPTION_CHARSET", "utf-8");

/**
 * LOG
 */
define("CONF_LOG_DIR", "log");
define("CONF_LOG_KEY", "app");

/**
 * LOGIN
 */
define("CONF_AUTH_LOGIN", "authLogin");

/**
 * PERMISSIONS
 */
define("CONF_PERMISSION_KEY", "permission");
define("CONF_PERMISSION_LIST", ["home" => "Visualizar página principal",]);

/**
 * COUNTRY CODE
 */
define("CONF_COUNTRY_CODE", "55");

/**
 * MINIFY ACTIVE
 */
define("CONF_MINIFY_ACTIVE", true);

/**
 * DEFAUT TEXTS
 */
define("CONF_TEXT_ERROR", "Ocorreu um erro interno, favor tente novamente ou contate o administrador do sistema-claude-v2");

/**
 * TOKEN KEY
 * Firebase
 */

define("CONF_TOKEN_SECRETKEY", "Base@@k##TOKEN@k@EY2023");
define("CONF_TOKEN_ENCODE", "HS256");


/**
 * PROFILE
 */
define("CONF_SES_NAME", "profile");


define("CONF_DEBUG", true);