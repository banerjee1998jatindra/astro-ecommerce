<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Integrations\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function login(Request $request, AuthService $auth)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $response = $auth->login($credentials);
          
            if ($response['success'] == false) {
                return back()->withErrors(['email' => 'Invalid login response',]);
            }
            // dd($response);

            if (isset($response['data'])) {
                session([
                    'api_token' => $response['data']['token'],
                    'auth_user' => $response['data']['user'] ?? null,
                    'roles'     => $response['data']['roles']
                ]);
            }else{
                return back()->withErrors(['email' => 'Somthing Went wrong',]);
            }

            return redirect()->route('home');

        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => $e->getMessage(),
            ]);
        }
    }

    public function logout(AuthService $auth)
    {
        if ($token = session('api_token')) {
            try {
                $auth->logout($token);
            } catch (\Exception $e) {
                
            }
        }

        Session::flush();

        return redirect()->route('login');
    }

    public function addressSave(Request $request,  AuthService $service)
    {
        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'address' => $request->address,
        ];
        $token = session('api_token');
        $response = $service->addressSave($data, $token);
        if($response['status'] == true){
            $messsage = $response['message'];
            return back()->with('success',$messsage);
        }else{
            return back()->with('error',$response['message']);
        }
    }

    // Register function

    public function register()
    {
        return view('auth.registration');
    }

    public function user_store(Request $request, AuthService $auth)
    {
        $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);
        // dd('ok');

        try {

        $fullName = trim($request->full_name);
        $nameParts = preg_split('/\s+/', $fullName);
        $firstName = $nameParts[0];
        $lastName = count($nameParts) > 1
            ? implode(' ', array_slice($nameParts, 1))
            : null;

            $data = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $request->email,
                'mobile_no' => $request->phone,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
            ];
            $response = $auth->register($data);
          

            if ($response['success'] == false) {
                return back()->withErrors(['email' => 'Somthing Went Wrong',]);
            }

            if (isset($response['data'])) {
                session([
                    'api_token' => $response['data']['token'],
                    'auth_user' => $response['data']['user'] ?? null,
                    'roles'     => $response['data']['roles']
                ]);
            }else{
                return back()->withErrors(['email' => 'Somthing Went wrong',]);
            }

            return redirect()->route('home');

        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => $e->getMessage(),
            ]);
        }
    }
}
