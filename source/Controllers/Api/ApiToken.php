<?php

namespace Source\Controllers\Api;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class ApiToken extends Api
{
    public function __construct()
    {
        parent::__construct();
    }


    /**
     * verify function
     *
     * @return void
     */
    public function verify(): bool
    {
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

        $this->call(
            200,
            "valid_token",
            "Token válido"
        )->back();

        return true;
    }
}
