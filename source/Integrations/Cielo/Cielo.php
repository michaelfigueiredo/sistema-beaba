<?php

namespace Source\Integrations\Cielo;

use Source\Support\Message;

/**
 * Class Cielo
 * @package Source\Integrations\Cielo
 */


class Cielo
{
    /** @var string */
    private $apiurl;

    /** @var string */
    private $apikey;

    /** @var string */
    public $endpoint;

    /** @var array */
    public $build;

    /** @var string */
    private $callback;

    /** @var Message|null */
    public $message;

    /**
     * Cielo constructor.
     */
    public function __construct()
    {
        // Produção
        // $this->apiurl = "https://api.cieloecommerce.cielo.com.br/";

        // SandBox
        $this->apiurl = "https://apisandbox.cieloecommerce.cielo.com.br";

        if (CONF_CIELO_MODE == "live") {
            // $this->apikey = CONF_CIELO_LIVE;
        } else {
            $this->apikey = CONF_CIELO_TEST_MERCHANT_ID . ":" . CONF_CIELO_TEST_MERCHANT_KEY;
        }

        $this->message = new Message();
    }

    /**
     * @return mixed
     */
    public function callback()
    {
        return $this->callback;
    }


    /**
     * message function
     *
     * @return mixed
     */
    public function message()
    {
        return $this->message;
    }

    /**
     *
     */
    public function post(string $request = "POST")
    {
        $curl = curl_init();
        $uri = $this->apiurl . $this->endpoint;

        curl_setopt_array($curl, [
            CURLOPT_URL => $uri,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $request,
            CURLOPT_POSTFIELDS => json_encode($this->build),
            CURLOPT_HTTPHEADER => [
                "accept: application/json",
                "MerchantId: " . CONF_CIELO_TEST_MERCHANT_ID,
                "MerchantKey: " . CONF_CIELO_TEST_MERCHANT_KEY,
                "content-type: application/json"
            ],
        ]);

        $this->callback = json_decode(curl_exec($curl));

        curl_close($curl);
    }
}
