<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\CartService;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function cart(CartService $service)
    {
        generate_user_id();
        $guestUserId = Cookie::get('guest_user_id');
        if (!$guestUserId) {
            $guestUserId = uniqid('guest_', true);
            Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30);
        }
        $data['guest_user_id'] = $guestUserId;
        $token = session('api_token') ?? '';
        $response = $service->cartItems($data, $token);
        if($response['status'] == true){
            $data = $response['data'];
            return view('pages.cart',['data'=>$data]);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function add_to_cart(Request $request, CartService $service)
    {
        generate_user_id();
        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $data['product_id'] = $request->product_id;
        $data['quantity'] = 1;
        $data['variation_id'] = $request->variation_id;
        $data['carat'] = $request->carat;
        $token = session('api_token') ?? '';

        $response = $service->addToCart($data, $token); 
        // dd($response);
        $count = cart_items_count();
        $cartItems = cart_items();

        if($response['status'] == true){
            return response()->json(['status'=>true,'message'=>$response['message'],'dataCount'=>$count,'cartItems'=>$cartItems]);
        }else{
            return response()->json(['status'=>false,'message'=>$response['message']]);
        }
    }

    public function updateCartQuantity(Request $request, $id, $type, $quantity, CartService $service)
    {
        generate_user_id();
        $guestUserId = Cookie::get('guest_user_id');
        if (!$guestUserId) {
            $guestUserId = uniqid('guest_', true);
            Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30);
        }
        $data['guest_user_id'] = $guestUserId;
        $data['cart_id'] = $id;
        if ($type == 'plus') {
            $data['quantity'] = $quantity + 1;
        } else if($type == 'minus') {
           $data['quantity'] = $quantity - 1;
        }
        $token = session('api_token') ?? '';
        $response = $service->updateQuantity($data, $token);
        if($response['status'] == true){
            return back()->with('success',$response['message']);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function deleteCartItem(Request $request, $id, CartService $service)
    {
        generate_user_id();
        $guestUserId = Cookie::get('guest_user_id');
        if (!$guestUserId) {
            $guestUserId = uniqid('guest_', true);
            Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30);
        }
        $data['guest_user_id'] = $guestUserId;
        $data['id'] = $id;
        $token = session('api_token') ?? '';
        $response = $service->removeItem($data, $token);
        if($response['status'] == true){
            return back()->with('success',$response['message']);
        }else{
            return back()->with('error',$response['message']);
        }
    }
}
