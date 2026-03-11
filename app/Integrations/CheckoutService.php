<?php

namespace App\Integrations;

class CheckoutService extends ApiClient
{
    public function checkout(array $data, string $token)
    {
        return $this->get('checkout', $data, $token);
    }

    public function process(array $data, string $token)
    {
        return $this->post('checkout/process', $data, $token);
    }

    public function callback(array $data, string $token)
    {
        return $this->post('razorpay/callback', $data, $token);
    }

    public function applyCoupon(array $data, string $token)
    {
        return $this->post('apply-coupon', $data, $token);
    }
}
