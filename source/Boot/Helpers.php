<?php

/**
 * ####################
 * ###   VALIDATE   ###
 * ####################
 */

/**
 * @param string $email
 * @return bool
 */
function is_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * @param string $password
 * @return bool
 */
function is_passwd(string $password): bool
{
    if (password_get_info($password)['algo'] || (mb_strlen($password) >= CONF_PASSWD_MIN_LEN && mb_strlen($password) <= CONF_PASSWD_MAX_LEN)) {
        return true;
    }

    return false;
}

/**
 * Verifica se uma string é um JSON válido
 *
 * @param string|null $string
 * @return bool
 */
function is_json(?string $string): bool
{
    if (empty($string) || !is_string($string)) {
        return false;
    }

    json_decode($string);
    return (json_last_error() === JSON_ERROR_NONE);
}


/**
 * ##################
 * ###   STRING   ###
 * ##################
 */

/**
 * Converte string em slug URL-friendly (lowercase, sem acentos, hífens)
 * Remove caracteres especiais e normaliza espaços/hífens múltiplos
 *
 * @param string $string Texto a ser convertido
 * @return string Slug normalizado (ex: "meu-titulo-123")
 */
function str_slug(string $string): string
{
    // Normaliza para minúsculas
    $string = mb_strtolower(trim($string), 'UTF-8');

    // Remove tags HTML e caracteres especiais perigosos
    $string = strip_tags($string);

    // Mapa de acentuação completo (UTF-8 para ASCII)
    $transliteration = [
        // Minúsculas acentuadas
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
        'æ' => 'ae', 'ç' => 'c',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ð' => 'd', 'ñ' => 'n',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ø' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ý' => 'y', 'ÿ' => 'y',
        'þ' => 'th', 'ß' => 'ss',
        
        // Maiúsculas (caso mb_strtolower falhe)
        'À' => 'a', 'Á' => 'a', 'Â' => 'a', 'Ã' => 'a', 'Ä' => 'a', 'Å' => 'a',
        'Æ' => 'ae', 'Ç' => 'c',
        'È' => 'e', 'É' => 'e', 'Ê' => 'e', 'Ë' => 'e',
        'Ì' => 'i', 'Í' => 'i', 'Î' => 'i', 'Ï' => 'i',
        'Ð' => 'd', 'Ñ' => 'n',
        'Ò' => 'o', 'Ó' => 'o', 'Ô' => 'o', 'Õ' => 'o', 'Ö' => 'o', 'Ø' => 'o',
        'Ù' => 'u', 'Ú' => 'u', 'Û' => 'u', 'Ü' => 'u',
        'Ý' => 'y', 'Ÿ' => 'y',
        'Þ' => 'th',
    ];

    // Aplica transliteração
    $string = strtr($string, $transliteration);

    // Remove caracteres não alfanuméricos (mantém espaços e hífens temporariamente)
    $string = preg_replace('/[^a-z0-9\s\-]/', '', $string);

    // Substitui múltiplos espaços/hífens por um único hífen
    $string = preg_replace('/[\s\-]+/', '-', $string);

    // Remove hífens do início e fim
    $slug = trim($string, '-');

    // Fallback: se slug ficar vazio, retorna "untitled"
    return $slug !== '' ? $slug : 'untitled';
}
/**
 * @param string $string
 * @return string
 */
function str_studly_case(string $string): string
{
    $string = str_slug($string);
    $studlyCase = str_replace(
        " ",
        "",
        mb_convert_case(str_replace("-", " ", $string), MB_CASE_TITLE)
    );

    return $studlyCase;
}

/**
 * @param string $string
 * @return string
 */
function str_camel_case(string $string): string
{
    return lcfirst(str_studly_case($string));
}

/**
 * @param string $string
 * @return string
 */
function str_title(string $string): string
{
    return mb_convert_case(filter_var($string, FILTER_SANITIZE_SPECIAL_CHARS), MB_CASE_TITLE);
}

/**
 * str_textarea
 *
 * @param string $text
 * @return string
 */
function str_textarea(string $text): string
{
    $text = filter_var($text, FILTER_SANITIZE_SPECIAL_CHARS);
    $array_replace = ["$#10;", "$#10;$#10;", "$#10;$#10;$#10;", "$#10;$#10;$#10;$#10;", "$#10;$#10;$#10;$#10;$#10;"];
    return "<p>" . str_replace($array_replace, "<p></p>", $text) . "</p>";
}


/**
 * @param string $string
 * @param int $limit
 * @param string $pointer
 * @return string
 */
function str_limit_words(string $string, int $limit, string $pointer = "..."): string
{
    $string = trim(filter_var($string, FILTER_SANITIZE_SPECIAL_CHARS));
    $arrWords = explode(" ", $string);
    $numWords = count($arrWords);

    if ($numWords < $limit) {
        return $string;
    }

    $words = implode(" ", array_slice($arrWords, 0, $limit));
    return "{$words}{$pointer}";
}

/**
 * @param string $string
 * @param int $limit
 * @param string $pointer
 * @return string
 */
function str_limit_chars(string $string, int $limit, string $pointer = "..."): string
{
    $string = trim(filter_var($string, FILTER_SANITIZE_SPECIAL_CHARS));
    if (mb_strlen($string) <= $limit) {
        return $string;
    }

    $chars = mb_substr($string, 0, mb_strrpos(mb_substr($string, 0, $limit), " "));
    return "{$chars}{$pointer}";
}


/**
 * @param string $price
 * @return string
 */
function str_price(string $price): string
{
    return number_format($price, 2, ",", ".");
}

/**
 * str_url_format function
 *
 * @param string $string
 * @return string
 */
function str_url_format(string $string): string
{
    $string = filter_var(mb_strtolower($string), FILTER_SANITIZE_SPECIAL_CHARS);
    $formats = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜüÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr"!@#$%*()_-+={[}];:.,\\\'<>°ºª';
    $replace = 'aaaaaaaceeeeiiiidnoooooouuuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr                              ';

    $slug = str_replace(
        ["-----", "----", "---", "--"],
        "-",
        str_replace(
            " ",
            "-",
            trim(strtr(utf8_decode($string), utf8_decode($formats), $replace))
        )
    );
    return $slug;
}


/**
 * @param string $price
 * @return string
 */
function clear_price(string $price): string
{
    $price = str_replace(".", "", $price);
    return str_replace(",", ".", $price);
}


/**
 * @param string|null $search
 * @return string
 */
function str_search(?string $search): string
{
    if (!$search) {
        return "all";
    }

    $string = filter_var($search, FILTER_SANITIZE_SPECIAL_CHARS);
    $formats = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜüÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr"!@#$%&*()_-+={[}]/?;:.,\\\'<>°ºª';
    $replace = 'aaaaaaaceeeeiiiidnoooooouuuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr                                 ';

    $search = trim(strtr(utf8_decode($string), utf8_decode($formats), $replace));
    $search = preg_replace("/[^a-z0-9A-Z\@\ ]/", "", $search);
    return (!empty($search) ? $search : "all");
}


/**
 * @param string|null $search
 * @return string
 */
function str_clear(?string $search): string
{
    if (!$search) {
        return "all";
    }

    $string = filter_var($search, FILTER_SANITIZE_SPECIAL_CHARS);
    $formats = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜüÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr"!@#$%&*()_-+={[}]/?;:.,\\\'<>°ºª';
    $replace = 'aaaaaaaceeeeiiiidnoooooouuuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr                                 ';

    $search = trim(strtr(utf8_decode($string), utf8_decode($formats), $replace));
    $search = preg_replace("/[^a-z0-9A-Z\@\ ]/", "", $search);
    return (!empty($search) ? $search : "all");
}

/**
 * @param string $string
 * @return string
 */
function str_remove_special_chars(string $string): string
{
    $string = filter_var($string, FILTER_SANITIZE_SPECIAL_CHARS);
    $formats = '"!@#$%&*()_-+={[}]/?;:.,\\\'<>°ºª';
    $replace = '                                 ';

    $string_special_chars_removed = trim(strtr($string, $formats, $replace));
    return $string_special_chars_removed;
}


/**
 * str_holder_name function
 *
 * @param string|null $string
 * @return string
 */
function str_holder_name(?string $string): string
{
    $string = filter_var(mb_strtolower($string), FILTER_SANITIZE_SPECIAL_CHARS);
    $formats = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜüÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr"!@#$%&*()_-+={[}]/?;:.,\\\'<>°ºª';
    $replace = 'aaaaaaaceeeeiiiidnoooooouuuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr                                 ';

    $holder_name = str_replace(
        ["     ", "    ", "   ", "  "],
        " ",
        trim(strtr(utf8_decode($string), utf8_decode($formats), $replace))
    );

    return mb_strtoupper($holder_name);
}

/**
 * @param string|null $search
 * @return string
 */
function str_clear_accents(?string $search): string
{
    if (!$search) {
        return "all";
    }

    $string = filter_var($search, FILTER_SANITIZE_SPECIAL_CHARS);
    $formats = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜüÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr';
    $replace = 'aaaaaaaceeeeiiiidnoooooouuuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';

    $search = trim(strtr(utf8_decode($string), utf8_decode($formats), $replace));
    return $search;
}

/**
 * @param string $string
 * @return string
 */
function str_to_upper(string $string): string
{
    return mb_strtoupper($string);
}

/**
 * @param string $string
 * @return string
 */
function str_to_lower(string $string): string
{
    return mb_strtolower($string);
}


/**
 * @param string $cpf
 * @return boolean
 */
function is_cpf(string $cpf): bool
{
    // Extrai somente os números
    $cpf = preg_replace('/[^0-9]/is', '', $cpf);

    // Verifica se foi informado todos os digitos corretamente
    if (strlen($cpf) != 11) {
        return false;
    }

    // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    // Faz o calculo para validar o CPF
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}


/**
 * @param string $cnpj
 * @return boolean
 */
function is_cnpj(string $cnpj): bool
{
    $cnpj = preg_replace('/[^0-9]/', '', (string) $cnpj);

    // Valida tamanho
    if (strlen($cnpj) != 14)
        return false;

    // Verifica se todos os digitos são iguais
    if (preg_match('/(\d)\1{13}/', $cnpj))
        return false;

    // Valida primeiro dígito verificador
    for ($i = 0, $j = 5, $soma = 0; $i < 12; $i++) {
        $soma += $cnpj[$i] * $j;
        $j = ($j == 2) ? 9 : $j - 1;
    }

    $resto = $soma % 11;

    if ($cnpj[12] != ($resto < 2 ? 0 : 11 - $resto))
        return false;

    // Valida segundo dígito verificador
    for ($i = 0, $j = 6, $soma = 0; $i < 13; $i++) {
        $soma += $cnpj[$i] * $j;
        $j = ($j == 2) ? 9 : $j - 1;
    }

    $resto = $soma % 11;

    return $cnpj[13] == ($resto < 2 ? 0 : 11 - $resto);
}



/**
 * ###############
 * ###   URL   ###
 * ###############
 */

/**
 * @param string $path
 * @return string
 */
function url(string $path = null): string
{
    if (strpos($_SERVER['HTTP_HOST'], "localhost") !== false) {
        if ($path) {
            return CONF_URL_TEST . "/" . ($path[0] == "/" ? mb_substr($path, 1) : $path);
        }
        return CONF_URL_TEST;
    }

    if ($path) {
        return CONF_URL_BASE . "/" . ($path[0] == "/" ? mb_substr($path, 1) : $path);
    }

    return CONF_URL_BASE;
}

/**
 * @return string
 */
function url_back(): string
{
    return ($_SERVER['HTTP_REFERER'] ?? url());
}

/**
 * @param string $url
 */
function redirect(string $url): void
{
    header("HTTP/1.1 302 Redirect");
    if (filter_var($url, FILTER_VALIDATE_URL)) {
        header("Location: {$url}");
        exit;
    }

    if (filter_input(INPUT_GET, "route", FILTER_DEFAULT) != $url) {
        $location = url($url);
        header("Location: {$location}");
        exit;
    }
}

/**
 * @return void
 */
function reload(): void
{
    header("Refresh:0");
}

/**
 * @param string $url
 */
function validate_url(string $url): bool
{

    // Verifica se foi passada a URL
    if (empty($url)) {
        return false;
    }

    // Remover https:// e http:// da URL
    $url_explode = explode(".", preg_replace('/^(http:\/\/|https:\/\/)/', '', $url));
    if ($url_explode[count($url_explode) - 1] == "") {
        return false;
    }

    $url_count_point = substr_count($url, ".");
    if ($url_explode[0] != "www") {
        if ($url_count_point > 3 || $url_count_point < 1) {
            return false;
        }
    } else {
        if ($url_count_point > 3 || $url_count_point < 2) {
            return false;
        }
    }


    return true;
}


/**
 * ###################
 * ###   DOMAINS   ###
 * ###################
 */

/**
 * @param string $path
 * @return string
 */
function domain(): string
{
    if (strpos($_SERVER['HTTP_HOST'], "localhost") !== false) {
        return CONF_DOMAIN_TEST;
    }

    return CONF_DOMAIN_BASE;
}


/**
 * ##################
 * ###   ASSETS   ###
 * ##################
 */

/**
 * @return \Source\Models\ModelUser|null
 */
function user(): ?\Source\Models\System\User\ModelUser
{
    return \Source\Models\System\Auth\ModelAuth::user();
}

/**
 * @return \Source\Models\ModelUser|null
 */
function schoolUser(): ?\Source\Models\System\School\ModelSchool
{
    return \Source\Models\System\Auth\ModelAuth::school();
}

/**
 * @return \Source\Models\ModelGuardian|null
 */
function guardianUser(): ?\Source\Models\System\Guardian\ModelGuardian
{
    return \Source\Models\System\Auth\ModelAuth::guardian();
}

/**
 * @return \Source\Models\ModelStudent|null
 */
function studentUser(): ?\Source\Models\System\Student\ModelStudent
{
    return \Source\Models\System\Auth\ModelAuth::student();
}



/**
 * theme
 *
 * @param string|null $path
 * @param [type] $theme
 * @return string
 */
function theme(string $path = null, string $theme = CONF_VIEW_APP): string
{
    if (strpos($_SERVER['HTTP_HOST'], "localhost") !== false) {
        if ($path) {
            return CONF_URL_TEST . "/themes/{$theme}/" . ($path[0] == "/" ? mb_substr($path, 1) : $path);
        }

        return CONF_URL_TEST . "/themes/{$theme}";
    }

    if ($path) {
        return CONF_URL_BASE . "/themes/{$theme}/" . ($path[0] == "/" ? mb_substr($path, 1) : $path);
    }

    return CONF_URL_BASE . "/themes/{$theme}";
}


/**
 * @param string $image
 * @param int $width
 * @param int|null $height
 * @return string
 */
function image(string $image, int $width, int $height = null): string
{
    return url() . "/" . (new \Source\Support\Thumb())->make($image, $width, $height);
}

/**
 * pdf function
 *
 * @param string $path
 * @return string
 */
function pdf(string $path): string
{
    return url() . "/" . CONF_UPLOAD_DIR . "/{$path}";
}


function shared(string $path = null): string
{
    if (strpos($_SERVER['HTTP_HOST'], "localhost") !== false) {
        if ($path) {
            return CONF_URL_TEST . "/shared/" . ($path[0] == "/" ? mb_substr($path, 1) : $path);
        }

        return CONF_URL_TEST . "/shared/" . CONF_VIEW_WEB;
    }

    if ($path) {
        return CONF_URL_BASE . "/shared/" . ($path[0] == "/" ? mb_substr($path, 1) : $path);
    }

    return CONF_URL_BASE . "/shared/" . CONF_VIEW_WEB;
}



function reArrayFiles(&$file_post)
{
    $file_array = array();
    $file_count = count($file_post['name']);
    $file_keys = array_keys($file_post);

    for ($i = 0; $i < $file_count; $i++) {
        foreach ($file_keys as $key) {
            $file_array[$i][$key] = $file_post[$key][$i];
        }
    }

    return $file_array;
}

/**
 * #####################
 * ###   TRANSLATE   ###
 * #####################
 */

 
/**
 * setLanguage function
 *
 * @param string $language
 * @return boolean
 */
function setLanguage(string $language): bool 
{
    $language_cookie = new \Source\Core\Cookie();
    if($language_cookie->has("language")) {
        if($language_cookie->get("language") != $language) {
            $language_cookie->set("language", $language);
            return true;
        }
    } else {
        $language_cookie->set("language", $language);
        return true;
    }

    return false;
}

 /**
  * translate function
  *
  * @param string $string
  * @return string
  */
function translate(string $string): string
{

    if(CONF_SITE_LANG_DEFAULT == "pt") {
        return $string;
    }

    // return $string;
    return \Source\Support\Translate::translate($string, CONF_SITE_LANG_DEFAULT) ?? "";
}

/**
 * ################
 * ###   DATE   ###
 * ################
 */

/**
 * @param string $date
 * @param string $format
 * @return string
 */
function date_fmt(string $date = "now", string $format = "d/m/Y H\hi"): string
{
    return (new DateTime($date))->format($format);
}

/**
 * @param string $date
 * @return string
 */
function date_fmt_br(string $date = "now"): string
{
    return (new DateTime($date))->format(CONF_DATE_BR);
}

/**
 * @param string $date
 * @return string
 */
function date_fmt_short(string $date = "now"): string
{
    return (new DateTime($date))->format(CONF_DATE_SHORT);
}


/**
 * @param string $date
 * @return string
 */
function date_fmt_app(string $date = "now"): string
{
    return (new DateTime($date))->format(CONF_DATE_APP);
}

/**
 * @param string|null $date
 * @return string|null
 */
function date_fmt_back(?string $date): ?string
{
    if (!$date) {
        return null;
    }

    if (strpos($date, " ")) {
        $date = explode(" ", $date);
        return implode("-", array_reverse(explode("/", $date[0]))) . " " . $date[1];
    }

    return implode("-", array_reverse(explode("/", $date)));
}


/**
 * ####################
 * ###   PASSWORD   ###
 * ####################
 */

/**
 * @param string $password
 * @return string
 */
function passwd(string $password): string
{
    if (!empty(password_get_info($password)['algo'])) {
        return $password;
    }

    return password_hash($password, CONF_PASSWD_ALGO, CONF_PASSWD_OPTION);
}

/**
 * @param string $password
 * @param string $hash
 * @return bool
 */
function passwd_verify(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

/**
 * @param string $hash
 * @return bool
 */
function passwd_rehash(string $hash): bool
{
    return password_needs_rehash($hash, CONF_PASSWD_ALGO, CONF_PASSWD_OPTION);
}

/**
 * Gera uma senha forte no mesmo estilo do exemplo (mix de A-Z, a-z, 0-9 e símbolos),
 * garantindo pelo menos um de cada categoria. Usa random_int (criptograficamente seguro).
 */
/**
 * generatePasswordModel function
 *
 * @param integer $tamanho
 * @return string
 */
function generatePasswordModel(int $tamanho = 19): string {
    if ($tamanho < 8) $tamanho = 8;

    $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';   // sem I e O para evitar confusão
    $lower   = 'abcdefghijkmnopqrstuvwxyz';  // sem l
    $digits  = '23456789';                   // sem 0 e 1
    $symbols = '!#?@_-';                     // símbolos no "estilo" do exemplo

    // Garante 1 de cada categoria
    $senha = [
        $upper[random_int(0, strlen($upper) - 1)],
        $lower[random_int(0, strlen($lower) - 1)],
        $digits[random_int(0, strlen($digits) - 1)],
        $symbols[random_int(0, strlen($symbols) - 1)],
    ];

    // Completa até o tamanho desejado
    $pool = $upper . $lower . $digits . $symbols;
    for ($i = count($senha); $i < $tamanho; $i++) {
        $senha[] = $pool[random_int(0, strlen($pool) - 1)];
    }

    // Embaralha (Fisher–Yates)
    for ($i = count($senha) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$senha[$i], $senha[$j]] = [$senha[$j], $senha[$i]];
    }

    return implode('', $senha);
}

// Exemplo de uso:
// echo gerarSenhaModelo();      // ex.: "Q5r!9m#V2p_7Lz?Bk4@" (estilo semelhante, valor aleatório)


/**
 * ###################
 * ###   REQUEST   ###
 * ###################
 */

/**
 * @return string
 */
function csrf_input(): string
{
    $session = new \Source\Core\Session();
    $session->csrf();
    return "<input type='hidden' name='csrf' id='csrf' value='" . ($session->csrf_token ?? "") . "'/>";
}

/**
 * @param $request
 * @return bool
 */
function csrf_verify($request): bool
{
    $session = new \Source\Core\Session();
    if (empty($session->csrf_token) || empty($request['csrf']) || $request['csrf'] != $session->csrf_token) {
        return false;
    }
    return true;
}

/**
 * @return null|string
 */
function flash(): ?string
{
    $session = new \Source\Core\Session();
    if ($flash = $session->flash()) {
        return $flash;
    }
    return null;
}

/**
 * @return null|string
 */
function notice(): ?string
{
    $session = new \Source\Core\Session();
    if ($notice = $session->notice()) {
        return $notice;
    }
    return null;
}


/**
 * ###################
 * ###   SESSION   ###
 * ###################
 */


/**
 * Retorna uma instância da classe Session
 *
 * @return \Source\Core\Session
 */
function session(): \Source\Core\Session
{
    return new \Source\Core\Session();
}


/**
 * ######################
 * ###   PERMISSION   ###
 * ######################
 */



function permission_verify(): bool
{
    return true;
}

/**
 * @param string $key
 * @param int $limit
 * @param int $seconds
 * @return bool
 */
function request_limit(string $key, int $limit = 5, int $seconds = 60): bool
{
    $session = new \Source\Core\Session();
    if ($session->has($key) && $session->$key->time >= time() && $session->$key->requests < $limit) {
        $session->set($key, [
            "time" => time() + $seconds,
            "requests" => $session->$key->requests + 1
        ]);
        return false;
    }

    if ($session->has($key) && $session->$key->time >= time() && $session->$key->requests >= $limit) {
        return true;
    }

    $session->set($key, [
        "time" => time() + $seconds,
        "requests" => 1
    ]);

    return false;
}

/**
 * @param string $field
 * @param string $value
 * @return bool
 */
function request_repeat(string $field, string $value): bool
{
    $session = new \Source\Core\Session();
    if ($session->has($field) && $session->$field == $value) {
        return true;
    }

    $session->set($field, $value);
    return false;
}


/**
 * ######################
 * ###    DOCUMENT    ###
 * ######################
 */


/**
 * cpf function
 *
 * @param string $cpf
 * @return string
 */
function document_fmt_number(string $cpf): string
{
    return preg_replace("/[^0-9]/", "", $cpf);
}


/**
 * clear_number function
 *
 * @param string $number
 * @return string
 */
function clear_number(string $number): string
{
    return preg_replace("/[^0-9]/", "", $number);
}


/**
 * ######################}#####
 * ###    KEY GENERATORS    ###
 * ############################
 */

/**
 * generateKey function
 *
 * @return string
 */
function generateKey(): string
{
    return md5(uniqid(rand(), true));
}

/**
 * generateCode function
 *
 * @return string
 */
function generateCode(): string
{
    return uniqid();
}


/**
 * generateNumericCode function
 *
 * @param integer $max_value
 * @return string
 */
function generateNumericCode(): string
{
    return rand(100000, 999999);
}





/**
 * ########################
 * ###    CURRENCIES    ###
 * ########################
 */

/**
 * fmt_currency function
 *
 * @param string $currency
 * @return string
 */
function fmt_currency(string $currency): string
{
    return str_replace(".", ",", $currency);
}


/**
 * fmt_currency_br function
 *
 * @param string $currency
 * @return string
 */
function fmt_currency_br(string $currency): string
{
    return number_format($currency, 2, ",", ".");
}


/**
 * ########################
 * ###     ICONS        ###
 * ########################
 */

/**
 * Retorna ícone para meta/objetivo
 *
 * @param string $type (lessons, reward, progress, difficulty)
 * @param string $size (sm, md, lg)
 * @param string $color (orange, cyan, purple, yellow, white)
 * @return string
 */
function icon_meta(string $type = 'lessons', string $size = 'md', string $color = 'orange'): string
{
    $icons = [
        'lessons'   => '📚',
        'reward'    => '⭐',
        'progress'  => '📊',
        'difficulty' => '⚡',
    ];

    return $icons[$type] ?? '📚';
}

/**
 * Retorna ícone para status
 *
 * @param string $status (completed, available, locked, in-progress)
 * @param string $size (sm, md, lg)
 * @return string
 */
function icon_status(string $status = 'available', string $size = 'md'): string
{
    $icons = [
        'completed'   => '✅',
        'available'   => '🎯',
        'locked'      => '🔒',
        'in-progress' => '⏳',
    ];

    return $icons[$status] ?? '🎯';
}

/**
 * Retorna ícone para módulo/componente
 *
 * @param string $module (trophy, book, goal, tag, etc)
 * @param string $size (sm, md, lg)
 * @param string $color (orange, cyan, purple, white, etc)
 * @return string
 */
function icon_module(string $module = 'book', string $size = 'md', string $color = 'orange'): string
{
    $icons = [
        'trophy'     => '🏆',
        'book'       => '📖',
        'goal'       => '🎯',
        'tag'        => '🏷️',
        'home'       => '🏠',
        'star'       => '⭐',
        'heart'      => '❤️',
        'fire'       => '🔥',
    ];

    return $icons[$module] ?? '📖';
}

/**
 * Formata telefone brasileiro com máscara
 * Converte 11987654321 em (11) 98765-4321
 *
 * @param string|null $phone Número de telefone
 * @return string Telefone formatado ou vazio
 */
function format_phone(?string $phone): string
{
    if (empty($phone)) {
        return '';
    }

    // Remove caracteres não numéricos
    $phone = preg_replace('/\D/', '', $phone);

    // Verifica se tem pelo menos 10 dígitos
    if (strlen($phone) < 10) {
        return $phone;
    }

    // Limita a 11 dígitos (padrão brasileiro)
    $phone = substr($phone, -11);

    // Aplica máscara: (XX) 9XXXX-XXXX ou (XX) XXXX-XXXX
    return '(' . substr($phone, 0, 2) . ') ' . substr($phone, 2, 5) . '-' . substr($phone, 7);
}
