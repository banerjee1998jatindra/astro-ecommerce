<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\OrderService;
use App\Integrations\WishlistService;
use App\Integrations\LocationService;
use App\Integrations\AuthService;
use App\Integrations\ReviewService;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;

class EcommerceDashboardController extends Controller
{
    public function index(OrderService $service)
    {
        $token = session('api_token') ?? '';
        $response = $service->orders($token);
        $wishlist_count = wishlist_items_count();
        
        if($response['status'] == true){
            return view('pages.ecommerce-dashboard.ecommerce-dashboard',['data'=>$response['data'],'wishlist_count'=>$wishlist_count]);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function orders(OrderService $service)
    {
        $token = session('api_token') ?? '';
        $response = $service->orders($token);
        
        if($response['status'] == true){
            return view('pages.ecommerce-dashboard.ecommerce-orders',['data'=>$response['data']]);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function wishlist(WishlistService $service)
    {
        $token = session('api_token') ?? '';
        $data['guest_user_id'] = Cookie::get('guest_user_id');
        $response = $service->wishlist($data, $token);

        if($response['status'] == true){
            $data = $response['data'];
            return view('pages.ecommerce-dashboard.ecommerce-wishlist',['data'=>$data]);
        }else{
            return back()->with('error',$response['message']);
        }
    }
    public function addresses(LocationService $service, AuthService $AuthService)
    {
        $token = session('api_token') ?? '';
        $response = $service->getCountryList();

        $address = $AuthService->addressGet($token);
        
        if($address['status'] == true){
          
            $address = $address['address'];
        }

        if($response['status'] == true){
            $countrys = $response['data'];
            return view('pages.ecommerce-dashboard.ecommerce-addresses',['countrys'=>$countrys,'address'=>$address]);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function profile()
    {
        return view('pages.ecommerce-dashboard.ecommerce-profile');
    }

    public function support()
    {
        return view('pages.ecommerce-dashboard.ecommerce-support');
    }

    public function track($orderNumber, OrderService $service)
    {
        $token = session('api_token') ?? '';

        $response = $service->orderDetails($orderNumber, $token);
        $statuses = [
            ['status' => 'pending'],
            ['status' => 'confirmed'],
            ['status' => 'processing'],
            ['status' => 'shipped'],
            ['status' => 'delivered'],
            ['status' => 'cancelled'],
            ['status' => 'return'],
            ['status' => 'refunded'],
        ];

        if ($response['status']) {
            return view('pages.ecommerce-dashboard.order-track', [
                'order' => $response['data']['order'],
                'status_history' => $response['data']['status_history'],
                'statuses' => $statuses
            ]);
        }

        return back()->with('error', $response['message']);
    }

   
    public function return_refund($orderNumber, $type, OrderService $service)
    {
        $token = session('api_token') ?? '';
        $response = $service->orderDetails($orderNumber, $token);
        if ($response['status']) {
            return view('pages.ecommerce-dashboard.return-refund', [
                'order' => $response['data']['order'],
                'status_history' => $response['data']['status_history'],
            ]);
        }

        return view('pages.orders.return-refund', compact('order'));
    }

    public function return_refund_store(Request $request, $orderNumber, $type, OrderService $service)
    {
        $request->validate([
            'products' => 'required',
            'request_type' => 'required|in:return,refund',
            'reason'       => 'required|string',
            'description'  => 'nullable|string',
            'images.*'     => 'image|max:2048',
        ]);
        
        $data['products'] = $request->products;
        $data['request_type'] = $request->request_type;
        $data['reason'] = $request->reason;
        $data['description'] = $request->description;
        $data['images'] = $request->file('images');
        $data['orderNumber'] = $orderNumber;

        $token = session('api_token') ?? '';
        $response = $service->orders_return_refund_submit($data, $token);
        if ($response['status'] == true) {
            return redirect()->route('customer.orders.track',$orderNumber)->with('success', $response['message']);
        }
         return back()->with('error', $response['message']);
    }

    public function store_review(Request $request, ReviewService $service)
    {
        $validator = Validator::make($request->all(), [
            'rating'     => 'required|integer|min:1|max:5',
            'review'     => 'required|string',
            // 'images.*'   => 'nullable|image|max:2048',
            'product_id' => 'required|integer',
            'order_id'   => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false,'message'=>'validation','errors' => $validator->errors()]);
        }

        $data['rating'] = $request->rating;
        $data['comment'] = $request->review;
        $data['images'] = $request->file('images');
        $data['product_id'] = $request->product_id;
        $data['order_id'] = $request->order_id;

        $token = session('api_token') ?? '';
        $response = $service->products_review($data, $token);
        // dd($response);
        if ($response['status'] == true) {
            return response()->json(['status' => true,'message' => $response['message']]);
        }
        return response()->json(['status' => false,'message' => $response['message']]);
    }

}
