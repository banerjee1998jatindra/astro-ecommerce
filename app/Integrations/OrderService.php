<?php

namespace App\Integrations;

class OrderService extends ApiClient
{
    public function orders(string $token)
    {
        return $this->get('orders', [], $token);
    }

    public function getCityList(array $data)
    {
        return $this->post('get-city-list', $data);
    }

    public function orderDetails(string $data, string $token)
    {
        return $this->get("orders/track/{$data}", [], $token);
    }

    public function orders_return_refund_submit(array $data, string $token)
    {
        return $this->post("orders/return-refund/submit", $data, $token);
    }
}
