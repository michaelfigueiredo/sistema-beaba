<?php

namespace Source\Integrations\Pagarme;

use Source\Support\Message;

/**
 * Class Pagarme
 * @package Source\Integrations\Pagarme
 */


class Pagarme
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
     * Pagarme constructor.
     */
    public function __construct()
    {
        $this->apiurl = "https://api.pagar.me/core/v5";
        if (CONF_PAGARME_MODE == "live") {
            // $this->apikey = CONF_PAGARME_LIVE;
        } else {
            $this->apikey = CONF_PAGARME_TEST;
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
                "authorization: Basic " . base64_encode($this->apikey . ":" . $this->apikey),
                "content-type: application/json"
            ],
        ]);

        $this->callback = json_decode(curl_exec($curl));
        curl_close($curl);
    }
}
