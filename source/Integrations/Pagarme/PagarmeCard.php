<?php

namespace Source\Integrations\Pagarme;

use Source\Models\Cards\ModelCreditCard;
use Source\Models\User\ModelUser;
use stdClass;

/**
 * Class PagarmeCard
 * @package Source\Integrations\Pagarme
 */
class PagarmeCard extends Pagarme
{
    /**
     * PagarmeCard constructor.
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
     * @return PagarmeCard|null
     */
    public function createCard(ModelUser $user, ModelCreditCard $card, $address_card = null, $document_card = null): ?PagarmeCard
    {

        $customer_id = $user->customer_id;
        if (empty($customer_id)) {
            $this->message->warning("Você não possui um usuário cadastrado na operadora");
            return null;
        }

        if (!empty($address_card)) {
            $address = $address_card;
        } else {
            $address = $user->address();
        }

        if (!empty($document_card)) {
            $document = $document_card;
        } else {
            $document = $user->document;
        }

        if (empty($address)) {
            $this->message->warning("Você não possui um endereço cadastrado");
            return null;
        }

        $exp_month = substr(clear_number($card->expiration_date), 0, 2);
        $exp_year = substr(clear_number($card->expiration_date), 2, 4);

        $this->build = [
            "customer_id" => $customer_id,
            "number" => clear_number($card->card_number),
            "holder_name" => $card->holder_name,
            "holder_document" => $document,
            "exp_month" => $exp_month,
            "exp_year" => $exp_year,
            "cvv" => $card->cvv,
            "billing_address" => [
                "country" => "BR",
                "zip_code" => $address->zip_code,
                "state" => $address->state,
                "city" => $address->city,
                "line_1" => $address->street,
                "line_2" => ($address->complement ?? ""),
            ],
            "options" => [
                "verify_card" => true,
            ]
        ];

        $this->endpoint = "/customers/{$customer_id}/cards";
        $this->post();

        if (!empty($this->callback()->errors)) {
            return null;
        }

        if (empty($this->callback()->id) || $this->callback()->status != "active") {
            return null;
        }
        return $this;
    }

    /**
     * deleteCard function
     *
     * @param ModelUser $user
     * @param ModelCreditCard $card
     * @return PagarmeCard|null
     */
    public function deleteCard(ModelUser $user, ModelCreditCard $card): ?PagarmeCard
    {
        $customer_id = $user->customer_id;
        $card_id = $card->card_id;
        // $customer_id = "cus_KrDMWGH4DcnaMP2o";
        // $card_id = "card_Gvj7PloFm9F37qLe";

        $this->endpoint = "/customers/{$customer_id}/cards/{$card_id}";
        $this->post("DELETE");
        return $this;
    }
}
