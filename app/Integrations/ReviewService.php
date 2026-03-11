<?php

namespace App\Integrations;

class ReviewService extends ApiClient
{
    public function products_review(array $data, string $token)
    {
        return $this->post("products/reviews", $data, $token);
    }
}
