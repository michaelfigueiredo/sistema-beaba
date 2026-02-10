<?php

namespace Source\Core;

use Source\Support\Message;

/**
 * INSHOCK | Class Connect [ Singleton Pattern ]
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Core
 */
class Cookie
{

    private $message;

    public function __construct()
    {
        $this->message = new Message();
    }

    public function __get($name)
    {
        $cookie = filter_input(INPUT_COOKIE, $name, FILTER_SANITIZE_SPECIAL_CHARS);
        if ($cookie) {
            parse_str($cookie, $data);
            return $data;
        }
        return false;
    }

    public function __isset($name)
    {
        return $this->has($name);
    }

    public function all(): ?object
    {
        return (object)$_COOKIE;
    }

    /**
     * Undocumented set
     *
     * @param string $key
     * @param string $value
     * @param integer $time
     * @return Cookie|null
     */
    public function set(string $key, string $value, $time = 680400): ?Cookie
    {

        $time = time() + $time;
        $cookie_data = [
            "value" => $value,
            "expires" => $time,
        ];

        if (setcookie($key, http_build_query($cookie_data), $time, "/", domain(), true)) {
            $this->message->success("Cookie criado com sucesso.");
            return $this;
        } else {
            $this->message->warning("Verifique se os seus cookies estão habilitados.");
            return null;
        }
    }

    public function unset(string $key): bool
    {
        $time = time() - 3600;
        if (setcookie($key, "", $time)) {
            return true;
        }

        return false;
    }

    /**
     * get
     *
     * @param [type] $name
     * @return string|null
     */
    public static function get($name): ?string
    {
        $cookie = filter_input(INPUT_COOKIE, $name, FILTER_SANITIZE_SPECIAL_CHARS);
        if ($cookie) {
            parse_str($cookie, $data);
        }

        if (!empty($data)) {
            return $data["value"];
        } else {
            return null;
        }
    }

    public function regenerate(string $key, $value): ?Cookie
    {
        return $this->set($key, $value);
    }

    public static function has(string $key): bool
    {
        $cookie = filter_input(INPUT_COOKIE, $key, FILTER_SANITIZE_SPECIAL_CHARS);
        if ($cookie) {
            return true;
        }
        return false;
    }


    public function destroy(): Cookie
    {
        return $this;
    }


    public function message()
    {
        return $this->message;
    }
}
