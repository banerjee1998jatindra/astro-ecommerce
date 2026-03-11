<?php

namespace App\Integrations;

class WishlistService extends ApiClient
{
    public function wishlist(array $data, string $token = '')
    {
        return $this->get('wishlist', $data, $token);
    }

    public function addToWishlist(array $data, string $token)
    {
        return $this->post('wishlist/add-to-wishlist', $data, $token);
    }

    public function deleteFromWishlist(array $data, string $token)
    {
        return $this->post('delete-wishlist', $data, $token);
    }
}
