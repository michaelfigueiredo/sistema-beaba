<?php

namespace Source\Integrations\Cielo;

use Source\Models\Cards\ModelCreditCard;
use Source\Models\User\ModelUser;
use stdClass;

/**
 * Class CieloCard
 * @package Source\Integrations\Cielo
 */
class CieloCard extends Cielo
{
    /**
     * CieloCard constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * createCard function
     *
     * @param ModelUser $user
     * @param ModelCreditCard $card
     * @param [type] $address_card
     * @return CieloCard|null
     */
    public function createCard(ModelUser $user, ModelCreditCard $card): ?CieloCard
    {

        $this->build = [
            "CustomerName" => $user->fullName(),
            "CardNumber" => clear_number($card->card_number),
            "Holder" => $card->holder_name,
            "ExpirationDate" => $card->expiration_date,
            "Brand" => ""
        ];

        $this->endpoint = "/1/card";
        $this->post();

        return $this;
    }

    /**
     * deleteCard function
     *
     * @param ModelUser $user
     * @param ModelCreditCard $card
     * @return CieloCard|null
     */
    public function deleteCard(ModelUser $user, ModelCreditCard $card): ?CieloCard
    {

        throw new \Exception("Funcionalidade ainda em desenvolvimento");
        exit();

        $customer_id = $user->customer_id;
        $card_id = $card->card_id;

        $this->endpoint = "/customers/{$customer_id}/cards/{$card_id}";
        $this->post("DELETE");
        return $this;
    }
}
