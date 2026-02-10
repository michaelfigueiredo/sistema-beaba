<?php

namespace Source\Controllers\Api;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use DateTimeImmutable;
use Source\Core\Controller;
use Source\Models\System\Auth\ModelAuth;
use Source\Models\System\User\ModelUser;


class Api extends Controller
{

    protected $user;

    /** @var array|false */
    protected $headers;


    /** @var array|null */
    protected $response;


    /**
     * Api constructor
     * @throws \Exception
     */
    public function __construct($restrict = true)
    {
        if (strpos($_SERVER['HTTP_HOST'], "ocalhost")) {
            chdir("../../");
        } else {
            if (!strpos(getcwd(), "public_html")) {
                chdir("../../public_html");
            }
        }

        parent::__construct(__DIR__ . "/../../../themes/" . CONF_VIEW_APP . "/");

        header('Content-Type: application/json; charset=UTF-8');
        $this->headers = getallheaders();

        $request = $this->requestLimit("api", 1, 1);
        if (!$request) {
            exit;
        }

        // Valida se a autorização deve ser feita através do email e senha ou um token
        if (empty($this->headers["Authorization"])) {
            
            $this->auth();

            if (!empty($this->user)) {
                // Usuário logado
            }
        } else {
            $user = $this->authToken();
        }
    }


    /**
     * call function
     *
     * @param integer $code
     * @param string $type
     * @param string $message
     * @param string $rule
     * @return Api
     */
    protected function call(int $code, string $type, string $message, string $rule = "errors"): Api
    {
        http_response_code($code);

        if (!empty($type)) {
            $this->response = [
                $rule => [
                    "type" => $type,
                    "message" => (!empty($message) ? $message : null)
                ]
            ];
        }

        return $this;
    }


    /**
     * back function
     *
     * @param array|null $response
     * @return Api
     */
    protected function back(array $response = null): Api
    {
        if (!empty($response)) {
            $this->response = (!empty($this->response) ? array_merge($this->response, $response) : $response);
        }

        echo json_encode($this->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return $this;
    }

    /**
     * auth function
     *
     * @return boolean
     */
    private function auth(): bool
    {

        $endpoint = ["apiAuth", 3, 60];
        $request = $this->requestLimit($endpoint[0], $endpoint[1], $endpoint[2], true);
        if (!$request) {
            return false;
        }

        if (empty($this->headers["email"]) || empty($this->headers["password"])) {
            $this->call(
                400,
                "auth_empty",
                "Por favor, informe seu e-mail e senha"
            )->back();
            return false;
        }

        $auth = new ModelAuth();
        $user = $auth->attempt($this->headers["email"], $this->headers["password"], 1);
        if (!$user) {
            $this->requestLimit($endpoint[0], $endpoint[1], $endpoint[2]);
            $this->call(
                401,
                "invalid_auth",
                $auth->message()->getText()
            )->back();
            return false;
        }

        $expire_date = (new DateTimeImmutable())->modify("+1 month")->getTimestamp();
        $payload = [
            "email" => $user->email,
            "exp" => $expire_date
        ];

        $user->token = JWT::encode($payload, CONF_TOKEN_SECRETKEY, CONF_TOKEN_ENCODE);

        $this->user = $user;
        return true;
    }



    /**
     * authToken function
     *
     * @return boolean
     */
    private function authToken(): bool
    {
        $endpoint = ["apiAuth", 3, 60];
        $token = $this->headers["Authorization"] ? str_replace("Bearer ", "", $this->headers["Authorization"]) : "";
        if (empty($token)) {
            $this->call(
                400,
                "invalid_token",
                "Token inválido"
            )->back();
            return false;
        }

        try {
            $jwt = JWT::decode($token, new Key(CONF_TOKEN_SECRETKEY, CONF_TOKEN_ENCODE));
        } catch (\Exception $e) {
            $this->call(
                400,
                "invalid_token",
                $e->getMessage()
            )->back();
            return false;
        }

        $auth = new ModelAuth();
        $user = (new ModelUser())->findByEmail($jwt->email);
        if (!$user) {
            $this->requestLimit($endpoint[0], $endpoint[1], $endpoint[2]);
            $this->call(
                401,
                "invalid_auth",
                $auth->message()->getText()
            )->back();
            return false;
        }

        $user->token = $token;
        $this->user = $user;
        return true;
    }

    /**
     * requestLimit function
     * Limita o número de requisições do usuário
     *
     * @param string $endpoint
     * @param integer $limit
     * @param integer $seconds
     * @param boolean $attempt
     * @return boolean
     */
    protected function requestLimit(string $endpoint, int $limit, int $seconds, bool $attempt = false): bool
    {
        $user_token = (!empty($this->headers["email"]) ? base64_encode($this->headers["email"]) : null);
        if (!$user_token && !empty($this->headers["Authorization"])) {
            $token = $this->headers["Authorization"] ? str_replace("Bearer ", "", $this->headers["Authorization"]) : "";

            if ($token) {
                try {
                    $jwt = JWT::decode($token, new Key(CONF_TOKEN_SECRETKEY, CONF_TOKEN_ENCODE));
                    $user_token = base64_encode($jwt->email);
                } catch (\Exception $e) {
                    $this->call(
                        400,
                        "invalid_token",
                        "Token inválido"
                    )->back();
                    return false;
                }
            }
        }

        $cache_dir = __DIR__ . "/../../../" . CONF_UPLOAD_DIR . "/requests";
        if (!file_exists($cache_dir) || !is_dir($cache_dir)) {
            mkdir($cache_dir, 0755);
        }

        $cache_file = "{$cache_dir}/{$user_token}.json";
        if (!file_exists($cache_file) || !is_file($cache_file)) {
            fopen($cache_file, "w");
        }

        $user_cache = json_decode(file_get_contents($cache_file));
        $cache = (array)$user_cache;

        $save = function ($cache_file, $cache) {
            $save_cache = fopen($cache_file, "w");
            fwrite($save_cache, json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            fclose($save_cache);
        };


        if (empty($cache[$endpoint]) || $cache[$endpoint]->time <= time()) {
            if (!$attempt) {
                $cache[$endpoint] = [
                    "limit" => $limit,
                    "requests" => 1,
                    "time" => time() + $seconds
                ];

                $save($cache_file, $cache);
            }

            return true;
        }

        if ($cache[$endpoint]->requests >= $limit) {
            $this->call(
                400,
                "request_limit",
                "Você excedeu o limite de requisições para essa ação"
            )->back();

            return false;
        }

        if (!$attempt) {
            $cache[$endpoint] = [
                "limit" => $limit,
                "requests" => $cache[$endpoint]->requests + 1,
                "time" => $cache[$endpoint]->time
            ];

            $save($cache_file, $cache);
        }

        return true;
    }
}
