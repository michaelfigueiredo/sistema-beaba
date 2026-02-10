<?php

namespace Source\Integrations\Pagarme;

use DateTime;
use Source\Models\User\ModelUser;
use Source\Models\Cards\ModelCreditCard;
use Source\Models\Order\ModelOrder;
use Source\Models\Transactions\Pagarme\ModelTransactionsClient;

/**
 * Class PagarmeOrders
 * @package Source\Integrations\Pagarme
 */
class PagarmeOrders extends Pagarme
{
    /**
     * PagarmeOrders constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * createOrder function
     *
     * @param ModelUser $user
     * @param ModelCreditCard $card
     * @param array $items
     * @return PagarmeOrders|null
     */
    public function createOrder(ModelUser $user, ModelCreditCard $card, array $items): ?PagarmeOrders
    {

        $customer_id = $user->customer_id;
        if (empty($customer_id)) {

            $create_client = (new ModelTransactionsClient())->create($user);
            var_dump($create_client->callback());

            return null;
        }

        $card_id = $card->card_id;
        if (empty($card_id)) {
            $this->message->warning("O cartão não está cadastrado");
            return null;
        }

        $this->build = [
            "customer_id" => $customer_id,
            "items" => [
                (object) $items
            ],
            "payments" => [
                (object)[
                    "payment_method" => "credit_card",
                    "credit_card" => [
                        "operation_type" => "auth_and_capture",
                        "installments" => "1",
                        "statement_descriptor" => "Pagto ElloHub", // 13 characters letters and spaces
                        "card_id" => $card->card_id,
                        "recurrence" => false,
                        "antifraud_enabled" => false
                    ]
                ]
            ]
        ];

        $this->endpoint = "/orders";
        $this->post();

        return $this;
    }


    /**
     * cancelOrder function
     *
     * @param ModelOrder $order
     * @return PagarmeOrders|null
     */
    public function cancelOrder(ModelOrder $order): ?PagarmeOrders
    {

        if (empty($order->charge_id)) {
            return null;
        }

        $this->endpoint = "/charges/{$order->charge_id}";
        $this->post("DELETE");

        return $this;
    }

    /**
     * deleteCard function
     *
     * @param ModelUser $user
     * @param ModelCreditCard $card
     * @return PagarmeOrders|null
     */
    public function deleteCard(ModelUser $user, ModelCreditCard $card): ?PagarmeOrders
    {
        $customer_id = $user->customer_id;
        $card_id = $card->card_id;

        $this->endpoint = "/customers/{$customer_id}/cards/{$card_id}";
        $this->post("DELETE");
        return $this;
    }

    /**
     * createPix function
     *
     * @param ModelUser $user
     * @param array $items
     * @return PagarmeOrders|null
     */
    public function createPix(ModelUser $user, array $items): ?PagarmeOrders
    {

        if (empty($user->customer_id)) {
              $create_client = (new ModelTransactionsClient())->create($user);
              if(empty($create_client)) {
                  return null;
              }
        }
        
        $customer_id = $user->customer_id;

        $expiration_date = date("Y-m-d H:i:s", strtotime("+1 day"));

        $this->build = [
            "items" => [
                $items
            ],
            "customer_id" => $customer_id,
            "payments" => [
                (object)[
                    "payment_method" => "pix",
                    "pix" => [
                        "expires_in" => CONF_PAGARME_TIME_PIX,
                        "additional_information" => [
                            (object)[
                                "name" => "Quantidade",
                                "value" => 1
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $this->endpoint = "/orders";
        $this->post();

        return $this;
    }


    /**
     * createBoleto function
     *
     * @param ModelUser $user
     * @param array $items
     * @return PagarmeOrders|null
     */
    public function createBoleto(ModelUser $user, array $items): ?PagarmeOrders
    {
        if (empty($user->customer_id)) {
            $create_client = (new ModelTransactionsClient())->create($user);
                if(empty($create_client)) {
                    return null;
                }
        }
        
        $customer_id = $user->customer_id;

        $document_number = $items["document_number"];
        unset($items["document_number"]);

        $due_at = date("Y-m-d H:i:s", strtotime("+1 day"));

        $this->build = [
            "customer_id" => $customer_id,
            "items" => [
                (object) $items
            ],
            "payments" => [
                (object)[
                    "payment_method" => "boleto",
                    "boleto" => [
                        "instructions" => "Pagar até o vencimento",
                        "due_at" => $due_at,
                        "document_number" => $document_number
                    ]
                ]
            ]
        ];

        $this->endpoint = "/orders";
        $this->post();

        return $this;
    }
}
