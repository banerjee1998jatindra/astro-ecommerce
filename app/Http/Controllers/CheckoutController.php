<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\CheckoutService;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    public function index(Request $request, CheckoutService $service){

        $data['guest_user_id'] = Cookie::get('guest_user_id');

        $token = session('api_token');
        $response = $service->checkout($data, $token);
        // dd($response['cart_items']);

        if($response['status'] == true){
            $cart_items = $response['cart_items'];
            $address = $response['address'];
            $countrys = $response['countrys'];
            
            return view('pages.checkout',[
                'cart_items'=>$cart_items,
                'address'=>$address,
                'countrys'=>$countrys,
            ]);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function process_checkout(Request $request, CheckoutService $service)
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required',
            'address_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false,'message'=>$validator->errors()->all()]);
        } 

        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $data['addrradio'] = $request->address_id;
        $data['payment_method'] = $request->payment_method;
        $data['coupon_code'] = $request->coupon_code;

        $token = session('api_token');
        $response = $service->process($data, $token);

        if($response['status'] == true){
            return response()->json($response);
            
        }else{
            return response()->json($response['message']);
        }
        
    }

    public function razorpay_callback(Request $request, CheckoutService $service)
    {
        $validator = Validator::make($request->all(), [
            'razorpay_payment_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false,'message'=>$validator->errors()->all()]);
        } 

        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $data['razorpay_payment_id'] = $request->razorpay_payment_id;
        $data['coupon_code'] = $request->coupon_code;

        $token = session('api_token');
        $response = $service->callback($data, $token);
        // dd($response);

        if($response['status'] == true){
            return response()->json($response);
            
        }else{
            return back()->with('error',$response['message']);
        }
        
    }

     public function apply_coupon(Request $request, CheckoutService $service)
    {
        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false,'message'=>$validator->errors()->all()]);
        } 

        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $data['coupon_code'] = $request->coupon_code;

        $token = session('api_token');
        $response = $service->applyCoupon($data, $token);
        // dd($response);

        if($response['status'] == true){
            return response()->json($response);
            
        }else{
            return response()->json($response);
        }
        
    }
}
