<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\WishlistService;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;

class WithlistController extends Controller
{
    public function index(WishlistService $service)
    {
        generate_user_id();
        $guestUserId = Cookie::get('guest_user_id');
        if (!$guestUserId) {
            $guestUserId = uniqid('guest_', true);
            Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30);
        }
        $data['guest_user_id'] = $guestUserId;
        $token = session('api_token') ?? '';
        $response = $service->wishlist($data, $token);
        if($response['status'] == true){
            $data = $response['data'];
            return view('pages.wishlist',['data'=>$data]);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function add_to_wishlist(Request $request, WishlistService $service)
    {
        generate_user_id();
        $guestUserId = Cookie::get('guest_user_id');
        if (!$guestUserId) {
            $guestUserId = uniqid('guest_', true);
            Cookie::queue('guest_user_id', $guestUserId, 60 * 24 * 30);
        }
        $data['guest_user_id'] = $guestUserId;
        $data['product_id'] = $request->product_id;
        $data['variation_id'] = $request->variation_id;
        $data['carat'] = $request->carat;
        $token = session('api_token') ?? '';
        $response = $service->addToWishlist($data, $token);
        $wishlistCount = wishlist_items_count();

        if($response['status'] == true){
            return response()->json(['status'=>true,'message'=>$response['message'],'dataCount'=>$wishlistCount]);
        }else{
            return response()->json(['status'=>false,'message'=>$response['message']]);
        }
    }

    public function delete_from_wishlist($id, WishlistService $service)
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
        $response = $service->deleteFromWishlist($data, $token);
        if($response['status'] == true){
            return back()->with('success',$response['message']);
        }else{
            return back()->with('error',$response['message']);
        }
    }
}
