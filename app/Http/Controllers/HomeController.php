<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\ProductService;

class HomeController extends Controller
{
    public function index(Request $request,ProductService $service)
    {
        $queryParams = $request->query();
        $products = $service->products($queryParams);
        $categories = $service->categories();
        $specialProducts = $service->specialProducts();
        $bestSellingProducts = $service->bestSellingProducts();
        return view('pages.home', compact('products','categories','specialProducts','bestSellingProducts'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function consultation()
    {
        return view('pages.consultation');
    }

    public function onlineClasses()
    {
        return view('pages.courses');
    }

    public function blog(ProductService $service)
    {
        return view('pages.blog');
    }

    public function contact(ProductService $service)
    {
        return view('pages.contact');
    }
}
