<?php

namespace Source\Integrations\Cielo;

use DateTime;
use Source\Models\User\ModelUser;
use Source\Models\Cards\ModelCreditCard;
use Source\Models\Order\ModelOrder;

/**
 * Class CieloOrders
 * @package Source\Integrations\Cielo
 */
class CieloOrders extends Cielo
{
    /**
     * CieloOrders constructor.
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
     * @return CieloOrders|null
     */
    public function createOrder(array $items): ?CieloOrders
    {
        $this->build = $items;

        $this->endpoint = "/1/sales/";
        $this->post();

        return $this;
    }


    /**
     * cancelOrder function
     *
     * @param ModelOrder $order
     * @return CieloOrders|null
     */
    public function cancelOrder(ModelOrder $order): ?CieloOrders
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
     * @return CieloOrders|null
     */
    public function deleteCard(ModelUser $user, ModelCreditCard $card): ?CieloOrders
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
     * @return CieloOrders|null
     */
    public function createPix(array $items): ?CieloOrders
    {

        $this->build = $items;

        $this->endpoint = "/1/sales/";
        $this->post();

        return $this;
    }


    /**
     * createBoleto function
     *
     * @param array $items
     * @return CieloOrders|null
     */
    public function createBoleto(array $items): ?CieloOrders
    {
        $this->build = $items;

        $this->endpoint = "/1/sales/";
        $this->post();

        return $this;
    }
}
