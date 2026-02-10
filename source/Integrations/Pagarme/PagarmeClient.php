<?php

namespace Source\Integrations\Pagarme;

use DateTime;
use Source\Models\User\ModelUser;

/**
 * Class PagarmeClient
 * @package Source\Integrations\Pagarme
 */
class PagarmeClient extends Pagarme
{
    /**
     * PagarmeClient constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }


    /**
     * createClient function
     *
     * @param ModelUser $user
     * @return PagarmeClient|null
     */
    public function createClient(ModelUser $user): ?PagarmeClient
    {

        $address = $user->address();
        if (!$address) {
            $this->message->warning("Você precisa preencher o seu endereço");
            return null;
        }

        $contacts = $user->contacts();
        if (!$contacts) {
            $this->message->warning("Você precisa preencher o seus contatos");
            return null;
        }

        $mp_area_code = substr($contacts->mobile_phone, 0, 2);
        $mp_number = substr($contacts->mobile_phone, 2, strlen($contacts->mobile_phone));

        $this->build = [
            "name" => $user->first_name . " " . $user->last_name,
            "email" => $user->email,
            "code" => $user->id,
            "document" => clear_number($user->document),
            "document_type" => $user->document_type,
            "type" => "individual",
            "gender" => $user->gender,
            "address" => (object)[
                "country" => "br",
                "state" => $address->state,
                "city" => $address->city,
                "zip_code" => $address->zip_code,
                "line_1" => $address->number . "," . $address->street . "," . $address->district,
                "line_2" => $address->complement
            ],
            "phones" => (object) [
                "mobile_phone" => (object) [
                    "country_code" => CONF_COUNTRY_CODE,
                    "area_code" => $mp_area_code,
                    "number" => $mp_number
                ]
            ],
            "birthdate" => (new DateTime($user->datebirth))->format("m/d/Y")
        ];

        $this->endpoint = "/customers";
        $this->post();
        if (empty($this->callback()->id)) {
            return null;
        }

        return $this;
    }


    /**
     * updateClient function
     *
     * @param ModelUser $user
     * @return PagarmeClient|null
     */
    public function updateClient(ModelUser $user): ?PagarmeClient
    {
        $address = $user->address();
        if (!$address) {
            $this->message->warning("Você precisa preencher o seu endereço antes de efetuar uma compra");
            return null;
        }

        $contacts = $user->contacts();
        if (!$contacts) {
            $this->message->warning("Você precisa preencher o seus contatos antes de efetuar uma compra");
            return null;
        }

        $mp_area_code = substr($contacts->mobile_phone, 0, 2);
        $mp_number = substr($contacts->mobile_phone, 2, strlen($contacts->mobile_phone));
        $hp_area_code = substr($contacts->home_phone, 0, 2);
        $hp_number = substr($contacts->home_phone, 2, strlen($contacts->home_phone));


        $this->build = [
            "name" => $user->first_name . " " . $user->last_name,
            "email" => $user->email,
            "code" => $user->id,
            "document" => clear_number($user->document),
            "document_type" => $user->document_type,
            "type" => "individual",
            "gender" => $user->gender,
            "address" => (object)[
                "country" => "br",
                "state" => $address->state,
                "city" => $address->city,
                "zip_code" => $address->zip_code,
                "line_1" => $address->number . "," . $address->street . "," . $address->district,
                "line_2" => $address->complement
            ],
            "phones" => (object) [
                "home_phone" => (object) [
                    "country_code" => CONF_COUNTRY_CODE,
                    "area_code" => $hp_area_code,
                    "number" => $hp_number
                ],
                "mobile_phone" => (object) [
                    "country_code" => CONF_COUNTRY_CODE,
                    "area_code" => $mp_area_code,
                    "number" => $mp_number
                ]
            ],
            "birthdate" => (new DateTime($user->datebirth))->format("m/d/Y")
        ];

        $this->endpoint = "/customers/{$user->customer_id}";
        $this->post("PUT");
        if (empty($this->callback()->id)) {
            return null;
        }

        return $this;
    }
}
