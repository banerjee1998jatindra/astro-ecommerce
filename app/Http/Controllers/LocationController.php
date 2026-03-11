<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\LocationService;

class LocationController extends Controller
{
   public function get_state_list(Request $r, LocationService $service){
        $data['country_id'] = $r->country_id;
        $response = $service->getStateList($data);
        // dd($response);
        if($response['status'] == true){
            $data = $response['data'];
            echo json_encode($data);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    public function get_city_list(Request $r, LocationService $service){
        $data['state_id'] = $r->state_id;
        $response = $service->getCityList($data);
        // dd($response);
        if($response['status'] == true){
            $data = $response['data'];
            echo json_encode($data);
        }else{
            return back()->with('error',$response['message']);
        }
        
    }
}
