<?php

use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use App\Integrations\CartService;
use App\Integrations\WishlistService;

if (!function_exists('generate_user_id')) {
    function generate_user_id()
    {
        if (!Auth::check()) {
            if (!Cookie::has('guest_user_id')) {
                $guestUserId = uniqid('guest_', true);
                Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30); // 30 days
            }
        }
    }
}



if (!function_exists('cart_items_count')) {
    function cart_items_count()
    {
        generate_user_id();
        $service = app(CartService::class);
        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $token = session('api_token') ?? '';
        $response = $service->cartItems($data, $token);
        if ($response['status'] == true) {
            $data = count($response['data']);
        } else {
            $data = 0;
        }
        return $data;
    }
}

if (!function_exists('wishlist_items_count')) {
    function wishlist_items_count()
    {
        generate_user_id();
        $service = app(WishlistService::class);

        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $token = session('api_token') ?? '';
        $response = $service->wishlist($data, $token);
        //  dd( $response);
        if ($response['status'] == true) {
            $data = count($response['data']);
        } else {
            $data = 0;
        }
        return $data;
    }
}


if (!function_exists('cart_items')) {
    function cart_items()
    {
        generate_user_id();
        $service = app(CartService::class);
        $guestUserId = Cookie::get('guest_user_id');
        if (!$guestUserId) {
            $guestUserId = uniqid('guest_', true);
            Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30);
        }
        $data['guest_user_id'] = $guestUserId;
        $token = session('api_token') ?? '';
        $response = $service->cartItems($data, $token);
        $cartData = [];
        if (!empty($response) && ($response['status'] ?? false)) {
            $cartData = $response['data'];
        }
        return $cartData;
    }
}



if (! function_exists('isActiveRoute')) {
    function isActiveRoute($routeName)
    {
        return request()->routeIs($routeName) ? 'active' : '';
    }
}
