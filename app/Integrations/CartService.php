<?php

namespace App\Integrations;

class CartService extends ApiClient
{
    public function cartItems(array $data, string $token)
    {
        return $this->get('cart/products', $data, $token);
    }

    public function cartCount(string $token)
    {
        return $this->get('cart/count', [], $token);
    }

    public function addToCart(array $data, string $token)
    {
        return $this->post('cart/add-to-cart', $data, $token);
    }

    public function updateQuantity(array $data, string $token)
    {
        return $this->post('update/cart/quantity', $data, $token);
    }

    public function removeItem(array $data, string $token)
    {
        return $this->post('delete/cart/item', $data, $token);
    }

    public function wishlist(string $token)
    {
        return $this->get('wishlist', [], $token);
    }

    public function addToWishlist(array $data, string $token)
    {
        return $this->post('wishlist/add-to-wishlist', $data, $token);
    }
}
